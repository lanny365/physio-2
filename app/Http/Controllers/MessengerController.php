<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\InternalMessage;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MessengerController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $contacts = $this->availableContactsFor($user);
        $branchChannels = $this->availableBranchChannelsFor($user);

        $thread = $this->resolveThread(
            $user,
            $contacts,
            $branchChannels,
            $request->query('type'),
            $request->integer('user'),
            $request->integer('branch')
        );

        $messages = $this->threadMessages($user, $thread)->get();
        $this->markThreadAsRead($user, $thread);

        return view('messenger.index', [
            'selectedThread' => $thread,
            'selectedMessages' => $messages,
            'localBranchContacts' => $contacts->filter(fn (User $contact) => $user->branch_id && (int) $contact->branch_id === (int) $user->branch_id)->values(),
            'otherBranchContacts' => $contacts->filter(fn (User $contact) => !$user->branch_id || (int) $contact->branch_id !== (int) $user->branch_id)->values(),
            'localBranchChannels' => $branchChannels->filter(fn (Branch $branch) => $user->branch_id && (int) $branch->id === (int) $user->branch_id)->values(),
            'otherBranchChannels' => $branchChannels->filter(fn (Branch $branch) => !$user->branch_id || (int) $branch->id !== (int) $user->branch_id)->values(),
            'contactGroups' => $this->groupContactsByBranch($user, $contacts),
        ]);
    }

    public function fetch(Request $request): JsonResponse
    {
        $user = $request->user();
        $contacts = $this->availableContactsFor($user);
        $branchChannels = $this->availableBranchChannelsFor($user);
        $thread = $this->resolveThread(
            $user,
            $contacts,
            $branchChannels,
            $request->query('type'),
            $request->integer('user'),
            $request->integer('branch')
        );

        $messages = $this->threadMessages($user, $thread)->get();
        $this->markThreadAsRead($user, $thread);

        return response()->json([
            'thread' => $thread,
            'messages' => $messages->map(fn (InternalMessage $message) => $this->serializeMessage($user, $message))->values(),
        ]);
    }

    public function alerts(Request $request): JsonResponse
    {
        $user = $request->user();
        $afterId = max(0, (int) $request->query('after_id', 0));
        $bootstrap = $request->boolean('bootstrap');
        $includeExisting = $request->boolean('include_existing');
        $allowedBranchIds = $this->availableBranchChannelsFor($user)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();

        $baseQuery = InternalMessage::with(['sender.role', 'sender.branch', 'recipientBranch'])
            ->where('sender_id', '!=', $user->id)
            ->where(function ($messageQuery) use ($user, $allowedBranchIds) {
                $messageQuery->where('recipient_user_id', $user->id);

                if (!empty($allowedBranchIds)) {
                    $messageQuery->orWhereIn('recipient_branch_id', $allowedBranchIds);
                }
            });

        $latestId = (int) ((clone $baseQuery)->max('id') ?? 0);

        $messagesQuery = (clone $baseQuery);

        if ($bootstrap && $includeExisting && $afterId === 0) {
            $messagesQuery->where(function ($messageQuery) use ($user, $allowedBranchIds) {
                $messageQuery->where(function ($directQuery) use ($user) {
                    $directQuery->where('recipient_user_id', $user->id)
                        ->whereNull('read_at');
                });

                if (!empty($allowedBranchIds)) {
                    $messageQuery->orWhere(function ($branchQuery) use ($allowedBranchIds) {
                        $branchQuery->whereIn('recipient_branch_id', $allowedBranchIds)
                            ->where('created_at', '>=', now()->subMinutes(15));
                    });
                }
            });
        } else {
            $messagesQuery->where('id', '>', $afterId);
        }

        $messages = $messagesQuery
            ->orderBy('id')
            ->limit(25)
            ->get();

        $latestMessageId = $messages->max('id');

        return response()->json([
            'alerts' => $messages->map(fn (InternalMessage $message) => $this->serializeAlert($user, $message))->values(),
            'latest_id' => (int) ($latestMessageId ?? $latestId ?? 0),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'type' => ['required', 'in:direct,branch'],
            'recipient_user_id' => ['nullable', 'integer'],
            'recipient_branch_id' => ['nullable', 'integer'],
            'body' => ['nullable', 'string', 'max:5000'],
            'attachment' => ['nullable', 'file', 'max:15360', 'mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,mp3,wav,ogg,m4a,webm,mp4'],
        ]);

        $body = trim((string) ($validated['body'] ?? ''));
        $attachment = $request->file('attachment');

        if ($body === '' && !$attachment) {
            return response()->json([
                'message' => 'Type a message, record a voice note, or upload a file before sending.',
            ], 422);
        }

        $payload = [
            'sender_id' => $user->id,
            'body' => $body,
            'message_type' => 'text',
        ];

        if ($validated['type'] === 'direct') {
            $recipient = $this->findAllowedDirectRecipient($user, (int) ($validated['recipient_user_id'] ?? 0));
            abort_unless($recipient !== null, 403);
            $payload['recipient_user_id'] = $recipient->id;
            $thread = $this->directThreadPayload($user, $recipient);
        } else {
            $branch = $this->findAllowedBranchChannel($user, (int) ($validated['recipient_branch_id'] ?? 0));
            abort_unless($branch !== null, 403);
            $payload['recipient_branch_id'] = $branch->id;
            $thread = $this->branchThreadPayload($user, $branch);
        }

        if ($attachment instanceof UploadedFile) {
            $attachmentMeta = $this->storeAttachment($attachment);
            $payload = array_merge($payload, $attachmentMeta);
            $payload['message_type'] = Str::startsWith((string) $attachmentMeta['attachment_mime'], 'audio/') ? 'voice' : 'file';
        }

        $message = InternalMessage::create($payload);
        $message->load(['sender.role', 'sender.branch']);

        return response()->json([
            'message' => $this->serializeMessage($user, $message),
            'thread' => $thread,
        ]);
    }

    protected function availableContactsFor(User $user)
    {
        $query = User::with(['role', 'branch'])
            ->where('is_active', true)
            ->whereKeyNot($user->id)
            ->orderBy('name');

        if ($user->isSuperAdmin() || $user->hasRole(Role::ADMIN)) {
            return $query->get();
        }

        $query->where(function ($contactQuery) use ($user) {
            $contactQuery->where('branch_id', $user->branch_id)
                ->orWhereHas('role', function ($roleQuery) {
                    $roleQuery->whereIn('name', [Role::SUPER_ADMIN, Role::ADMIN]);
                });
        });

        return $query->get();
    }

    protected function availableBranchChannelsFor(User $user)
    {
        $query = Branch::query()
            ->where('is_active', true)
            ->orderBy('branch_name');

        if ($user->isSuperAdmin() || $user->hasRole(Role::ADMIN) || $user->isSuperUser()) {
            return $query->get();
        }

        if (!$user->branch_id) {
            return collect();
        }

        return $query->whereKey($user->branch_id)->get();
    }

    protected function groupContactsByBranch(User $viewer, $contacts)
    {
        return $contacts
            ->groupBy(fn (User $contact) => (string) ($contact->branch->branch_name ?? 'Central Office'))
            ->map(function ($branchContacts, $branchName) use ($viewer) {
                $firstContact = $branchContacts->first();
                $isLocal = $viewer->branch_id && $firstContact && (int) $firstContact->branch_id === (int) $viewer->branch_id;

                return [
                    'branch_name' => $branchName,
                    'scope' => $isLocal ? 'local' : 'other',
                    'users' => $branchContacts->values(),
                ];
            })
            ->sortBy([
                fn (array $group) => $group['scope'] === 'local' ? 0 : 1,
                fn (array $group) => strtolower($group['branch_name']),
            ])
            ->values();
    }

    protected function resolveThread(User $user, $contacts, $branchChannels, ?string $type, ?int $selectedUserId, ?int $selectedBranchId): array
    {
        if ($type === 'branch') {
            $selectedBranch = $selectedBranchId
                ? $branchChannels->firstWhere('id', $selectedBranchId)
                : $branchChannels->first();

            if ($selectedBranch) {
                return $this->branchThreadPayload($user, $selectedBranch);
            }
        }

        if ($type === 'direct' || $selectedUserId) {
            $selectedContact = $selectedUserId ? $contacts->firstWhere('id', $selectedUserId) : $contacts->first();
            if ($selectedContact) {
                return $this->directThreadPayload($user, $selectedContact);
            }
        }

        if ($branchChannels->isNotEmpty()) {
            return $this->branchThreadPayload($user, $branchChannels->first());
        }

        $selectedContact = $contacts->first();
        if ($selectedContact) {
            return $this->directThreadPayload($user, $selectedContact);
        }

        return [
            'type' => 'empty',
            'label' => 'Messenger',
            'description' => 'No available conversations yet.',
        ];
    }

    protected function directThreadPayload(User $viewer, User $contact): array
    {
        $isLocal = $viewer->branch_id && (int) $viewer->branch_id === (int) $contact->branch_id;

        return [
            'type' => 'direct',
            'label' => $contact->name,
            'description' => ($isLocal ? 'Local branch contact' : 'Other branch / support contact') . ' • ' . ($contact->branch->branch_name ?? 'Central Office'),
            'recipient_user_id' => $contact->id,
            'scope' => $isLocal ? 'local' : 'other',
        ];
    }

    protected function branchThreadPayload(User $viewer, Branch $branch): array
    {
        $isLocal = $viewer->branch_id && (int) $viewer->branch_id === (int) $branch->id;

        return [
            'type' => 'branch',
            'label' => $branch->branch_name . ' Channel',
            'description' => $isLocal ? 'Local branch room for daily coordination.' : 'Other branch room for cross-branch coordination.',
            'recipient_branch_id' => $branch->id,
            'scope' => $isLocal ? 'local' : 'other',
        ];
    }

    protected function threadMessages(User $user, array $thread)
    {
        $query = InternalMessage::with(['sender.role', 'sender.branch'])
            ->orderBy('created_at');

        if (($thread['type'] ?? null) === 'direct' && !empty($thread['recipient_user_id'])) {
            $recipientId = (int) $thread['recipient_user_id'];

            return $query->where(function ($messageQuery) use ($user, $recipientId) {
                $messageQuery
                    ->where('sender_id', $user->id)
                    ->where('recipient_user_id', $recipientId)
                    ->orWhere(function ($replyQuery) use ($user, $recipientId) {
                        $replyQuery
                            ->where('sender_id', $recipientId)
                            ->where('recipient_user_id', $user->id);
                    });
            });
        }

        if (($thread['type'] ?? null) === 'branch' && !empty($thread['recipient_branch_id'])) {
            return $query->where('recipient_branch_id', (int) $thread['recipient_branch_id']);
        }

        return $query->whereRaw('1 = 0');
    }

    protected function markThreadAsRead(User $user, array $thread): void
    {
        if (($thread['type'] ?? null) === 'direct' && !empty($thread['recipient_user_id'])) {
            InternalMessage::where('sender_id', (int) $thread['recipient_user_id'])
                ->where('recipient_user_id', $user->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }
    }

    protected function findAllowedDirectRecipient(User $user, int $recipientId): ?User
    {
        return $this->availableContactsFor($user)->firstWhere('id', $recipientId);
    }

    protected function findAllowedBranchChannel(User $user, int $branchId): ?Branch
    {
        return $this->availableBranchChannelsFor($user)->firstWhere('id', $branchId);
    }

    protected function storeAttachment(UploadedFile $attachment): array
    {
        $directory = public_path('uploads/internal-messages');
        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        $originalName = $attachment->getClientOriginalName() ?: ('attachment.' . ($attachment->getClientOriginalExtension() ?: 'bin'));
        $safeName = Str::uuid()->toString() . '-' . Str::slug(pathinfo($originalName, PATHINFO_FILENAME));
        $extension = $attachment->getClientOriginalExtension();
        $fileName = $safeName . ($extension ? '.' . $extension : '');
        $attachment->move($directory, $fileName);

        return [
            'attachment_path' => 'uploads/internal-messages/' . $fileName,
            'attachment_name' => $originalName,
            'attachment_mime' => $attachment->getClientMimeType() ?: $attachment->getMimeType(),
            'attachment_size' => $attachment->getSize(),
        ];
    }

    protected function serializeMessage(User $viewer, InternalMessage $message): array
    {
        $mime = (string) ($message->attachment_mime ?? '');

        return [
            'id' => $message->id,
            'body' => $message->body,
            'created_at' => optional($message->created_at)->format('M d, Y h:i A'),
            'is_mine' => (int) $message->sender_id === (int) $viewer->id,
            'sender_name' => $message->sender->name ?? 'Unknown User',
            'sender_role' => ucwords(str_replace('_', ' ', $message->sender->role->name ?? 'user')),
            'sender_branch' => $message->sender->branch->branch_name ?? 'Central Office',
            'message_type' => $message->message_type,
            'has_attachment' => !empty($message->attachment_path),
            'attachment_url' => $message->attachment_path ? asset($message->attachment_path) : null,
            'attachment_name' => $message->attachment_name,
            'attachment_mime' => $mime,
            'attachment_size_label' => $message->attachment_size ? number_format($message->attachment_size / 1024, 1) . ' KB' : null,
            'is_voice' => $message->message_type === 'voice' || Str::startsWith($mime, 'audio/'),
            'is_image' => Str::startsWith($mime, 'image/'),
        ];
    }

    protected function serializeAlert(User $viewer, InternalMessage $message): array
    {
        $isBranchMessage = !empty($message->recipient_branch_id);
        $scope = 'other';

        if ($isBranchMessage && $viewer->branch_id && (int) $viewer->branch_id === (int) $message->recipient_branch_id) {
            $scope = 'local';
        }

        return [
            'id' => $message->id,
            'sender_name' => $message->sender->name ?? 'Unknown User',
            'sender_branch' => $message->sender->branch->branch_name ?? 'Central Office',
            'thread_type' => $isBranchMessage ? 'branch' : 'direct',
            'recipient_user_id' => $isBranchMessage ? null : (int) $message->sender_id,
            'recipient_branch_id' => $isBranchMessage ? (int) $message->recipient_branch_id : null,
            'scope' => $scope,
            'scope_label' => $scope === 'local' ? 'Local Branch' : 'Other Branch / Support',
            'thread_label' => $isBranchMessage
                ? (($message->recipientBranch->branch_name ?? 'Branch') . ' Channel')
                : ($message->sender->name ?? 'Direct chat'),
            'preview' => $this->messagePreview($message),
            'created_at' => optional($message->created_at)->format('M d, Y h:i A'),
            'open_url' => $isBranchMessage
                ? route('messenger.index', ['type' => 'branch', 'branch' => $message->recipient_branch_id])
                : route('messenger.index', ['type' => 'direct', 'user' => $message->sender_id]),
        ];
    }

    protected function messagePreview(InternalMessage $message): string
    {
        if ($message->message_type === 'voice') {
            return 'Sent a voice note.';
        }

        if (!empty($message->attachment_name) && $message->message_type === 'file') {
            return 'Sent a file: ' . $message->attachment_name;
        }

        $body = trim((string) $message->body);
        if ($body !== '') {
            return Str::limit($body, 110);
        }

        if (!empty($message->attachment_name)) {
            return 'Sent an attachment: ' . $message->attachment_name;
        }

        return 'Sent a new message.';
    }
}

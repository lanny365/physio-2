@extends('layouts.app')

@section('title', 'Messenger')

@push('styles')
<style>
    .messenger-shell {
        display: grid;
        grid-template-columns: 340px minmax(0, 1fr);
        gap: 1rem;
        min-height: 72vh;
    }

    .messenger-sidebar,
    .messenger-panel {
        background: #fff;
        border: 1px solid #dbe4ef;
        border-radius: 1rem;
        box-shadow: 0 0.8rem 1.8rem rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .messenger-sidebar-head,
    .messenger-panel-head {
        padding: 1rem 1.1rem;
        border-bottom: 1px solid #e6edf5;
        background: linear-gradient(180deg, #fcfdff 0%, #f7fbff 100%);
    }

    .messenger-sidebar-title,
    .messenger-panel-title {
        font-size: 1rem;
        font-weight: 700;
        color: #16324a;
    }

    .messenger-sidebar-copy,
    .messenger-panel-copy {
        font-size: 0.84rem;
        color: #66788c;
        margin-top: 0.25rem;
    }

    .messenger-list {
        padding: 0.9rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
        max-height: 72vh;
        overflow-y: auto;
    }

    .messenger-picker-shell {
        padding: 0.95rem 1rem 0;
    }

    .messenger-picker-label {
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #63788f;
        margin-bottom: 0.45rem;
    }

    .messenger-picker-help {
        font-size: 0.78rem;
        color: #6c7e92;
        margin-top: 0.45rem;
    }

    .messenger-section-title {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.28rem 0.6rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .messenger-section-title.is-local {
        background: #e8f8ec;
        color: #17663a;
    }

    .messenger-section-title.is-other {
        background: #eef3ff;
        color: #254c85;
    }

    .messenger-section-stack {
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
        margin-top: 0.75rem;
    }

    .messenger-thread-link {
        display: block;
        padding: 0.95rem 1rem;
        border: 1px solid #e3ebf4;
        border-radius: 0.95rem;
        background: #fbfdff;
        color: inherit;
        text-decoration: none;
        transition: 0.2s ease;
    }

    .messenger-thread-link:hover,
    .messenger-thread-link.is-active {
        border-color: #bcd4ff;
        background: #eef5ff;
        text-decoration: none;
        color: inherit;
    }

    .messenger-thread-link.is-local-thread {
        border-left: 4px solid #22a25a;
    }

    .messenger-thread-link.is-other-thread {
        border-left: 4px solid #4f7ce8;
    }

    .messenger-thread-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
    }

    .messenger-thread-title {
        font-weight: 700;
        color: #17324d;
    }

    .messenger-thread-meta {
        font-size: 0.76rem;
        color: #6c7e92;
        margin-top: 0.3rem;
    }

    .messenger-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.25rem 0.55rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        background: #e9f3ff;
        color: #21527e;
        white-space: nowrap;
    }

    .messenger-panel-head-main {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .messenger-thread-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.4rem 0.75rem;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 700;
    }

    .messenger-thread-pill.is-local {
        background: #e8f8ec;
        color: #17663a;
    }

    .messenger-thread-pill.is-other {
        background: #edf3ff;
        color: #244d88;
    }

    .messenger-panel-body {
        display: flex;
        flex-direction: column;
        min-height: 60vh;
    }

    .messenger-messages {
        flex: 1;
        padding: 1rem;
        background: linear-gradient(180deg, #f8fbff 0%, #fdfefe 100%);
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }

    .messenger-message {
        max-width: min(82%, 36rem);
        padding: 0.85rem 0.95rem;
        border-radius: 1rem;
        border: 1px solid #d7e3f0;
        background: #fff;
        box-shadow: 0 0.45rem 1rem rgba(15, 23, 42, 0.04);
    }

    .messenger-message.is-mine {
        align-self: flex-end;
        background: #eaf4ff;
        border-color: #bfd8ff;
    }

    .messenger-message-head {
        display: flex;
        justify-content: space-between;
        gap: 0.75rem;
        font-size: 0.74rem;
        color: #6a7b8d;
        margin-bottom: 0.4rem;
        flex-wrap: wrap;
    }

    .messenger-message-body {
        color: #16324a;
        white-space: pre-wrap;
        line-height: 1.5;
    }

    .messenger-attachment {
        margin-top: 0.75rem;
        padding: 0.75rem;
        border: 1px solid #dbe5f0;
        border-radius: 0.9rem;
        background: #f8fbff;
    }

    .messenger-attachment img {
        max-width: 100%;
        border-radius: 0.75rem;
        display: block;
        margin-top: 0.5rem;
    }

    .messenger-attachment audio {
        width: 100%;
        margin-top: 0.45rem;
    }

    .messenger-form {
        padding: 1rem;
        border-top: 1px solid #e6edf5;
        background: #fff;
    }

    .messenger-tools {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
        margin-top: 0.75rem;
        align-items: center;
    }

    .messenger-attachment-status {
        display: none;
        padding: 0.65rem 0.8rem;
        border-radius: 0.85rem;
        background: #eef5ff;
        color: #234c86;
        font-size: 0.82rem;
    }

    .messenger-attachment-status.is-visible {
        display: block;
    }

    .messenger-empty {
        margin: auto;
        max-width: 26rem;
        text-align: center;
        color: #6f8093;
    }

    .messenger-empty i {
        font-size: 2rem;
        color: #94a8c0;
        margin-bottom: 0.75rem;
    }

    @media (max-width: 991.98px) {
        .messenger-shell {
            grid-template-columns: 1fr;
        }

        .messenger-panel-body {
            min-height: auto;
        }

        .messenger-messages {
            min-height: 22rem;
        }
    }
</style>
@endpush

@section('content')
@php
    $selectedScope = $selectedThread['scope'] ?? 'local';
@endphp

<div class="page-header mb-4">
    <div>
        <h1><i class="fas fa-comments"></i> Messenger</h1>
        <p class="text-muted mb-0">Chat with local branch staff, connect to other branches, send files, and share voice notes.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('password.manager') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-key"></i> Password Manager
        </a>
    </div>
</div>

<div class="messenger-shell" data-fetch-url="{{ route('messenger.fetch') }}" data-store-url="{{ route('messenger.store') }}">
    <aside class="messenger-sidebar">
        <div class="messenger-sidebar-head">
            <div class="messenger-sidebar-title">Messenger Rooms</div>
            <div class="messenger-sidebar-copy">Local branch conversations are separated from other branch or support conversations so teams can find the right room faster.</div>
        </div>
        <div class="messenger-picker-shell">
            <label for="messengerUserPicker" class="messenger-picker-label">Chat With A User</label>
            <select id="messengerUserPicker" class="form-select">
                <option value="">Choose a branch and user</option>
                @foreach($contactGroups as $group)
                    <optgroup label="{{ $group['branch_name'] }}{{ $group['scope'] === 'local' ? ' - Local Branch' : ' - Other Branch / Support' }}">
                        @foreach($group['users'] as $groupUser)
                            <option value="{{ $groupUser->id }}" data-branch-name="{{ $group['branch_name'] }}" @selected(($selectedThread['type'] ?? null) === 'direct' && ($selectedThread['recipient_user_id'] ?? null) == $groupUser->id)>
                                {{ $groupUser->name }} - {{ ucwords(str_replace('_', ' ', $groupUser->role->name ?? 'user')) }}
                            </option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
            <div class="messenger-picker-help">Select a branch user here to open a direct conversation immediately.</div>
        </div>
        <div class="messenger-list">
            <div>
                <span class="messenger-section-title is-local"><i class="fas fa-location-dot"></i> Local Branch</span>
                <div class="messenger-section-stack">
                    @forelse($localBranchChannels as $branch)
                        <a href="{{ route('messenger.index', ['type' => 'branch', 'branch' => $branch->id]) }}" class="messenger-thread-link is-local-thread {{ ($selectedThread['type'] ?? null) === 'branch' && ($selectedThread['recipient_branch_id'] ?? null) == $branch->id ? 'is-active' : '' }}" data-thread-link data-type="branch" data-branch-id="{{ $branch->id }}">
                            <div class="messenger-thread-top">
                                <div class="messenger-thread-title">{{ $branch->branch_name }} Channel</div>
                                <span class="messenger-badge"><i class="fas fa-building"></i> Branch</span>
                            </div>
                            <div class="messenger-thread-meta">Shared room for your daily local branch communication.</div>
                        </a>
                    @empty
                    @endforelse

                    @forelse($localBranchContacts as $contact)
                        <a href="{{ route('messenger.index', ['type' => 'direct', 'user' => $contact->id]) }}" class="messenger-thread-link is-local-thread {{ ($selectedThread['type'] ?? null) === 'direct' && ($selectedThread['recipient_user_id'] ?? null) == $contact->id ? 'is-active' : '' }}" data-thread-link data-type="direct" data-user-id="{{ $contact->id }}">
                            <div class="messenger-thread-top">
                                <div class="messenger-thread-title">{{ $contact->name }}</div>
                                <span class="messenger-badge"><i class="fas fa-user"></i> Direct</span>
                            </div>
                            <div class="messenger-thread-meta">{{ ucwords(str_replace('_', ' ', $contact->role->name ?? 'user')) }} | {{ $contact->branch->branch_name ?? 'Local Branch' }}</div>
                        </a>
                    @empty
                        @if($localBranchChannels->isEmpty())
                            <div class="messenger-thread-link is-local-thread">
                                <div class="messenger-thread-title">No local branch contacts</div>
                                <div class="messenger-thread-meta">When users are attached to your branch, they will show here.</div>
                            </div>
                        @endif
                    @endforelse
                </div>
            </div>

            @if($otherBranchChannels->isNotEmpty() || $otherBranchContacts->isNotEmpty())
                <div>
                    <span class="messenger-section-title is-other"><i class="fas fa-globe"></i> Other Branch / Support</span>
                    <div class="messenger-section-stack">
                        @foreach($otherBranchChannels as $branch)
                            <a href="{{ route('messenger.index', ['type' => 'branch', 'branch' => $branch->id]) }}" class="messenger-thread-link is-other-thread {{ ($selectedThread['type'] ?? null) === 'branch' && ($selectedThread['recipient_branch_id'] ?? null) == $branch->id ? 'is-active' : '' }}" data-thread-link data-type="branch" data-branch-id="{{ $branch->id }}">
                                <div class="messenger-thread-top">
                                    <div class="messenger-thread-title">{{ $branch->branch_name }} Channel</div>
                                    <span class="messenger-badge"><i class="fas fa-building"></i> Other Branch</span>
                                </div>
                                <div class="messenger-thread-meta">Cross-branch room for supervision, coordination, or support.</div>
                            </a>
                        @endforeach

                        @foreach($otherBranchContacts as $contact)
                            <a href="{{ route('messenger.index', ['type' => 'direct', 'user' => $contact->id]) }}" class="messenger-thread-link is-other-thread {{ ($selectedThread['type'] ?? null) === 'direct' && ($selectedThread['recipient_user_id'] ?? null) == $contact->id ? 'is-active' : '' }}" data-thread-link data-type="direct" data-user-id="{{ $contact->id }}">
                                <div class="messenger-thread-top">
                                    <div class="messenger-thread-title">{{ $contact->name }}</div>
                                    <span class="messenger-badge"><i class="fas fa-headset"></i> Support</span>
                                </div>
                                <div class="messenger-thread-meta">{{ ucwords(str_replace('_', ' ', $contact->role->name ?? 'user')) }} | {{ $contact->branch->branch_name ?? 'Central Office' }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </aside>

    <section class="messenger-panel">
        <div class="messenger-panel-head">
            <div class="messenger-panel-head-main">
                <div>
                    <div class="messenger-panel-title" id="messengerThreadTitle">{{ $selectedThread['label'] ?? 'Messenger' }}</div>
                    <div class="messenger-panel-copy" id="messengerThreadCopy">{{ $selectedThread['description'] ?? 'Select a conversation to begin.' }}</div>
                </div>
                <span class="messenger-thread-pill {{ $selectedScope === 'other' ? 'is-other' : 'is-local' }}" id="messengerScopePill">
                    <i class="fas {{ $selectedScope === 'other' ? 'fa-globe' : 'fa-location-dot' }}"></i>
                    {{ $selectedScope === 'other' ? 'Other Branch / Support' : 'Local Branch' }}
                </span>
            </div>
        </div>
        <div class="messenger-panel-body">
            <div class="messenger-messages" id="messengerMessages">
                @forelse($selectedMessages as $message)
                    <div class="messenger-message {{ $message->sender_id === auth()->id() ? 'is-mine' : '' }}">
                        <div class="messenger-message-head">
                            <span>{{ $message->sender->name ?? 'Unknown User' }} • {{ ucwords(str_replace('_', ' ', $message->sender->role->name ?? 'user')) }} • {{ $message->sender->branch->branch_name ?? 'Central Office' }}</span>
                            <span>{{ optional($message->created_at)->format('M d, Y h:i A') }}</span>
                        </div>
                        @if(filled($message->body))
                            <div class="messenger-message-body">{{ $message->body }}</div>
                        @endif
                        @if($message->attachment_path)
                            <div class="messenger-attachment">
                                @if(
                                    $message->message_type === 'voice'
                                    || \Illuminate\Support\Str::startsWith((string) $message->attachment_mime, 'audio/')
                                )
                                    <div class="small fw-semibold text-dark">Voice Note</div>
                                    <audio controls preload="none">
                                        <source src="{{ asset($message->attachment_path) }}" type="{{ $message->attachment_mime }}">
                                    </audio>
                                @elseif(\Illuminate\Support\Str::startsWith((string) $message->attachment_mime, 'image/'))
                                    <div class="small fw-semibold text-dark">{{ $message->attachment_name }}</div>
                                    <img src="{{ asset($message->attachment_path) }}" alt="{{ $message->attachment_name }}">
                                @else
                                    <div class="small fw-semibold text-dark">File Attachment</div>
                                    <a href="{{ asset($message->attachment_path) }}" target="_blank" class="btn btn-outline-primary btn-sm mt-2">
                                        <i class="fas fa-file-arrow-down"></i> {{ $message->attachment_name }}
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="messenger-empty" id="messengerEmptyState">
                        <i class="fas fa-comments"></i>
                        <div class="fw-semibold text-dark">No messages yet</div>
                        <div class="small">Start the conversation with text, a file upload, or a voice note.</div>
                    </div>
                @endforelse
            </div>

            <form class="messenger-form" id="messengerForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="type" id="messengerType" value="{{ $selectedThread['type'] ?? 'empty' }}">
                <input type="hidden" name="recipient_user_id" id="messengerRecipientUserId" value="{{ $selectedThread['recipient_user_id'] ?? '' }}">
                <input type="hidden" name="recipient_branch_id" id="messengerRecipientBranchId" value="{{ $selectedThread['recipient_branch_id'] ?? '' }}">
                <div class="row g-2 align-items-end">
                    <div class="col-12 col-lg">
                        <label for="messengerBody" class="form-label">Message</label>
                        <textarea id="messengerBody" name="body" class="form-control" rows="3" placeholder="Type your internal message here..." {{ ($selectedThread['type'] ?? 'empty') === 'empty' ? 'disabled' : '' }}></textarea>
                    </div>
                    <div class="col-12 col-lg-auto">
                        <button type="submit" class="btn btn-primary w-100" id="messengerSendButton" {{ ($selectedThread['type'] ?? 'empty') === 'empty' ? 'disabled' : '' }}>
                            <i class="fas fa-paper-plane"></i> Send
                        </button>
                    </div>
                </div>

                <div class="messenger-tools">
                    <input type="file" id="messengerAttachment" class="form-control" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx,.mp3,.wav,.ogg,.m4a,.webm,.mp4" style="max-width: 20rem;" {{ ($selectedThread['type'] ?? 'empty') === 'empty' ? 'disabled' : '' }}>
                    <button type="button" class="btn btn-outline-info btn-sm" id="messengerRecordButton" {{ ($selectedThread['type'] ?? 'empty') === 'empty' ? 'disabled' : '' }}>
                        <i class="fas fa-microphone"></i> Record Voice Note
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm d-none" id="messengerStopRecordButton">
                        <i class="fas fa-stop"></i> Stop Recording
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm d-none" id="messengerClearAttachmentButton">
                        <i class="fas fa-xmark"></i> Clear Attachment
                    </button>
                </div>

                <div class="messenger-attachment-status" id="messengerAttachmentStatus"></div>
            </form>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    (() => {
        const shell = document.querySelector('.messenger-shell');
        if (!shell) {
            return;
        }

        const fetchUrl = shell.dataset.fetchUrl;
        const storeUrl = shell.dataset.storeUrl;
        const messagesWrap = document.getElementById('messengerMessages');
        const userPicker = document.getElementById('messengerUserPicker');
        const form = document.getElementById('messengerForm');
        const title = document.getElementById('messengerThreadTitle');
        const copy = document.getElementById('messengerThreadCopy');
        const scopePill = document.getElementById('messengerScopePill');
        const typeInput = document.getElementById('messengerType');
        const recipientUserInput = document.getElementById('messengerRecipientUserId');
        const recipientBranchInput = document.getElementById('messengerRecipientBranchId');
        const bodyInput = document.getElementById('messengerBody');
        const attachmentInput = document.getElementById('messengerAttachment');
        const attachmentStatus = document.getElementById('messengerAttachmentStatus');
        const clearAttachmentButton = document.getElementById('messengerClearAttachmentButton');
        const recordButton = document.getElementById('messengerRecordButton');
        const stopRecordButton = document.getElementById('messengerStopRecordButton');
        const sendButton = document.getElementById('messengerSendButton');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        let currentThread = {
            type: typeInput.value,
            recipient_user_id: recipientUserInput.value,
            recipient_branch_id: recipientBranchInput.value,
            scope: '{{ $selectedScope }}',
        };
        let mediaRecorder = null;
        let recordedChunks = [];
        let pendingVoiceFile = null;

        const escapeHtml = (value = '') => String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/\n/g, '<br>');

        const updateAttachmentStatus = (label = '', visible = false) => {
            attachmentStatus.textContent = label;
            attachmentStatus.classList.toggle('is-visible', visible);
            clearAttachmentButton.classList.toggle('d-none', !visible);
        };

        const clearPendingAttachment = () => {
            pendingVoiceFile = null;
            attachmentInput.value = '';
            updateAttachmentStatus('', false);
        };

        const setScopePill = (scope) => {
            const isOther = scope === 'other';
            scopePill.classList.toggle('is-other', isOther);
            scopePill.classList.toggle('is-local', !isOther);
            scopePill.innerHTML = `<i class="fas ${isOther ? 'fa-globe' : 'fa-location-dot'}"></i> ${isOther ? 'Other Branch / Support' : 'Local Branch'}`;
        };

        const setThreadState = (thread) => {
            currentThread = {
                type: thread.type || 'empty',
                recipient_user_id: thread.recipient_user_id || '',
                recipient_branch_id: thread.recipient_branch_id || '',
                scope: thread.scope || 'local',
            };

            title.textContent = thread.label || 'Messenger';
            copy.textContent = thread.description || 'Select a conversation to begin.';
            typeInput.value = currentThread.type;
            recipientUserInput.value = currentThread.recipient_user_id;
            recipientBranchInput.value = currentThread.recipient_branch_id;
            setScopePill(currentThread.scope);

            const disabled = currentThread.type === 'empty';
            bodyInput.disabled = disabled;
            attachmentInput.disabled = disabled;
            recordButton.disabled = disabled;
            sendButton.disabled = disabled;
            stopRecordButton.classList.add('d-none');
            if (userPicker && currentThread.type === 'direct') {
                userPicker.value = currentThread.recipient_user_id || '';
            }

            document.querySelectorAll('[data-thread-link]').forEach((link) => {
                const sameDirect = currentThread.type === 'direct' && link.dataset.type === 'direct' && link.dataset.userId === String(currentThread.recipient_user_id);
                const sameBranch = currentThread.type === 'branch' && link.dataset.type === 'branch' && link.dataset.branchId === String(currentThread.recipient_branch_id);
                link.classList.toggle('is-active', sameDirect || sameBranch);
            });
        };

        const renderMessages = (messages) => {
            if (!messages.length) {
                messagesWrap.innerHTML = `
                    <div class="messenger-empty">
                        <i class="fas fa-comments"></i>
                        <div class="fw-semibold text-dark">No messages yet</div>
                        <div class="small">Start the conversation with text, a file upload, or a voice note.</div>
                    </div>`;
                return;
            }

            messagesWrap.innerHTML = messages.map((message) => {
                const bodyBlock = message.body ? `<div class="messenger-message-body">${escapeHtml(message.body)}</div>` : '';
                let attachmentBlock = '';

                if (message.has_attachment) {
                    if (message.is_voice) {
                        attachmentBlock = `
                            <div class="messenger-attachment">
                                <div class="small fw-semibold text-dark">Voice Note</div>
                                <audio controls preload="none">
                                    <source src="${message.attachment_url}" type="${escapeHtml(message.attachment_mime || '')}">
                                </audio>
                            </div>`;
                    } else if (message.is_image) {
                        attachmentBlock = `
                            <div class="messenger-attachment">
                                <div class="small fw-semibold text-dark">${escapeHtml(message.attachment_name || 'Image')}</div>
                                <img src="${message.attachment_url}" alt="${escapeHtml(message.attachment_name || 'Image attachment')}">
                            </div>`;
                    } else {
                        attachmentBlock = `
                            <div class="messenger-attachment">
                                <div class="small fw-semibold text-dark">File Attachment</div>
                                <a href="${message.attachment_url}" target="_blank" class="btn btn-outline-primary btn-sm mt-2">
                                    <i class="fas fa-file-arrow-down"></i> ${escapeHtml(message.attachment_name || 'Download File')}
                                </a>
                            </div>`;
                    }
                }

                return `
                    <div class="messenger-message ${message.is_mine ? 'is-mine' : ''}">
                        <div class="messenger-message-head">
                            <span>${escapeHtml(message.sender_name)} • ${escapeHtml(message.sender_role)} • ${escapeHtml(message.sender_branch)}</span>
                            <span>${escapeHtml(message.created_at)}</span>
                        </div>
                        ${bodyBlock}
                        ${attachmentBlock}
                    </div>`;
            }).join('');

            messagesWrap.scrollTop = messagesWrap.scrollHeight;
        };

        const fetchThread = async (thread) => {
            if (!thread || thread.type === 'empty') {
                setThreadState({ type: 'empty', label: 'Messenger', description: 'Select a conversation to begin.', scope: 'local' });
                renderMessages([]);
                return;
            }

            const params = new URLSearchParams({ type: thread.type });
            if (thread.type === 'direct' && thread.recipient_user_id) {
                params.set('user', thread.recipient_user_id);
            }
            if (thread.type === 'branch' && thread.recipient_branch_id) {
                params.set('branch', thread.recipient_branch_id);
            }

            const response = await fetch(`${fetchUrl}?${params.toString()}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            const data = await response.json();
            setThreadState(data.thread);
            renderMessages(data.messages || []);
        };

        attachmentInput.addEventListener('change', () => {
            pendingVoiceFile = null;
            const file = attachmentInput.files[0];
            if (!file) {
                updateAttachmentStatus('', false);
                return;
            }
            updateAttachmentStatus(`Attached file: ${file.name}`, true);
        });

        clearAttachmentButton.addEventListener('click', () => {
            clearPendingAttachment();
        });

        recordButton.addEventListener('click', async () => {
            if (!navigator.mediaDevices || !window.MediaRecorder) {
                alert('Voice note recording is not supported on this device/browser.');
                return;
            }

            try {
                const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                recordedChunks = [];
                mediaRecorder = new MediaRecorder(stream);
                mediaRecorder.ondataavailable = (event) => {
                    if (event.data.size > 0) {
                        recordedChunks.push(event.data);
                    }
                };
                mediaRecorder.onstop = () => {
                    const blob = new Blob(recordedChunks, { type: mediaRecorder.mimeType || 'audio/webm' });
                    const extension = (blob.type || '').includes('ogg') ? 'ogg' : 'webm';
                    pendingVoiceFile = new File([blob], `voice-note-${Date.now()}.${extension}`, { type: blob.type || 'audio/webm' });
                    updateAttachmentStatus(`Voice note ready: ${pendingVoiceFile.name}`, true);
                    stream.getTracks().forEach((track) => track.stop());
                };
                mediaRecorder.start();
                updateAttachmentStatus('Recording voice note...', true);
                stopRecordButton.classList.remove('d-none');
            } catch (error) {
                alert('Unable to access your microphone for voice notes.');
            }
        });

        stopRecordButton.addEventListener('click', () => {
            if (mediaRecorder && mediaRecorder.state !== 'inactive') {
                mediaRecorder.stop();
            }
            stopRecordButton.classList.add('d-none');
        });

        document.querySelectorAll('[data-thread-link]').forEach((link) => {
            link.addEventListener('click', async (event) => {
                event.preventDefault();
                clearPendingAttachment();
                if (userPicker && link.dataset.type === 'direct') {
                    userPicker.value = link.dataset.userId || '';
                }
                await fetchThread({
                    type: link.dataset.type,
                    recipient_user_id: link.dataset.userId || '',
                    recipient_branch_id: link.dataset.branchId || '',
                });
            });
        });

        if (userPicker) {
            userPicker.addEventListener('change', async () => {
                if (!userPicker.value) {
                    return;
                }

                clearPendingAttachment();
                await fetchThread({
                    type: 'direct',
                    recipient_user_id: userPicker.value,
                    recipient_branch_id: '',
                });
            });
        }

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            if (currentThread.type === 'empty') {
                return;
            }

            const payload = new FormData();
            payload.append('type', currentThread.type);
            payload.append('body', bodyInput.value.trim());
            if (currentThread.type === 'direct') {
                payload.append('recipient_user_id', currentThread.recipient_user_id);
            }
            if (currentThread.type === 'branch') {
                payload.append('recipient_branch_id', currentThread.recipient_branch_id);
            }

            const selectedFile = pendingVoiceFile || attachmentInput.files[0];
            if (selectedFile) {
                payload.append('attachment', selectedFile);
            }

            const response = await fetch(storeUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: payload,
            });

            if (!response.ok) {
                const errorData = await response.json().catch(() => ({}));
                alert(errorData.message || 'Unable to send your message right now. Please try again.');
                return;
            }

            bodyInput.value = '';
            clearPendingAttachment();
            await fetchThread(currentThread);
        });

        window.setInterval(() => {
            if (currentThread.type !== 'empty') {
                fetchThread(currentThread);
            }
        }, 5000);
    })();
</script>
@endpush




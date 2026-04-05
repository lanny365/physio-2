document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.main-content table.table').forEach(function (table) {
        if (table.closest('.table-responsive') || table.closest('.no-responsive-wrap')) {
            return;
        }

        const wrapper = document.createElement('div');
        wrapper.className = 'table-responsive auto-table-responsive';
        table.parentNode.insertBefore(wrapper, table);
        wrapper.appendChild(table);
    });

    const sidebarMenu = document.getElementById('sidebarMenu');
    if (sidebarMenu && window.bootstrap && window.innerWidth < 768) {
        sidebarMenu.querySelectorAll('a.nav-link, a.dropdown-item').forEach(function (link) {
            link.addEventListener('click', function () {
                const collapseInstance = window.bootstrap.Collapse.getOrCreateInstance(sidebarMenu, { toggle: false });
                collapseInstance.hide();
            });
        });
    }
});

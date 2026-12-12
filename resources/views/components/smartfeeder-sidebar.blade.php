@props(['active' => null])

@php
    $sidebarUnreadNotifications = 0;
    $sidebarLatestNotificationId = 0;

    if (Auth::check()) {
        $sidebarUnreadNotifications = \App\Models\Notification::where(
            'owner_id',
            Auth::id()
        )->where('is_read', false)->count();

        $sidebarLatestNotificationId = \App\Models\Notification::where(
            'owner_id',
            Auth::id()
        )->max('notification_id') ?? 0;
    }
@endphp

@once
<style>
.smartfeeder-sidebar {
    position: fixed;
    inset: 0 auto 0 0;
    z-index: 1000;
    display: flex;
    flex-direction: column;
    box-sizing: border-box;
    width: 238px;
    height: 100vh;
    padding: 25px 17px 16px;
    overflow-y: auto;
    background: #18345b;
    color: #f2f6fb;
    font-family: Arial, Helvetica, sans-serif;
}

.smartfeeder-sidebar,
.smartfeeder-sidebar * {
    box-sizing: border-box;
    font-family: Arial, Helvetica, sans-serif;
}

.smartfeeder-sidebar ~ main,
.smartfeeder-sidebar ~ .container {
    margin-left: 238px;
}

.smartfeeder-sidebar__brand {
    display: flex;
    align-items: center;
    gap: 11px;
    margin: 0 8px 29px;
    color: inherit;
    text-decoration: none;
}

.smartfeeder-sidebar__mark {
    display: grid;
    width: 39px;
    height: 39px;
    flex: 0 0 39px;
    place-items: center;
    border-radius: 11px;
    background: #f5ead6;
    color: #18345b;
    font-size: 16px;
    font-weight: 800;
}

.smartfeeder-sidebar__brand-name {
    display: block;
    color: #fff;
    font-size: 15px;
    font-weight: 800;
}

.smartfeeder-sidebar__brand-subtitle {
    display: block;
    margin-top: 4px;
    color: #cbd7e5;
    font-size: 9px;
}

.smartfeeder-sidebar__label {
    margin: 0 10px 10px;
    color: #b9cbe0;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.smartfeeder-sidebar__nav {
    display: grid;
    gap: 4px;
}

.smartfeeder-sidebar__link {
    display: flex;
    min-height: 41px;
    align-items: center;
    gap: 11px;
    padding: 0 11px;
    border-radius: 9px;
    color: #e7eef7;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    transition: background-color .16s ease, color .16s ease;
}

.smartfeeder-sidebar__link:hover,
.smartfeeder-sidebar__link:focus-visible {
    background: rgba(255,255,255,.1);
    color: #fff;
    outline: none;
}

.smartfeeder-sidebar__link.is-active {
    background: #f5ead6;
    color: #18345b;
    font-weight: 800;
}

.smartfeeder-sidebar__icon {
    width: 17px;
    height: 17px;
    flex: 0 0 17px;
    fill: none;
    stroke: currentColor;
    stroke-linecap: round;
    stroke-linejoin: round;
    stroke-width: 1.7;
}

.smartfeeder-sidebar__badge {
    display: inline-flex;
    min-width: 19px;
    height: 19px;
    align-items: center;
    justify-content: center;
    margin-left: auto;
    padding: 0 6px;
    border-radius: 20px;
    background: #e74c3c;
    color: #fff;
    font-size: 10px;
    font-weight: 800;
}

.smartfeeder-sidebar__footer {
    margin-top: auto;
    padding: 15px 9px 0;
}

.smartfeeder-sidebar__user {
    overflow: hidden;
    margin-bottom: 13px;
}

.smartfeeder-sidebar__user-name {
    overflow: hidden;
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.smartfeeder-sidebar__user-role {
    display: block;
    margin-top: 4px;
    color: #cbd7e5;
    font-size: 9px;
}

.smartfeeder-sidebar__logout-form {
    padding-top: 12px;
    border-top: 1px solid rgba(220,231,243,.2);
}

.smartfeeder-sidebar__logout-button {
    display: flex;
    width: 100%;
    min-height: 39px;
    align-items: center;
    gap: 11px;
    padding: 0 11px;
    border: 1px solid rgba(231,238,247,.2);
    border-radius: 9px;
    background: transparent;
    color: #f4e5dc;
    cursor: pointer;
    font-size: 11px;
    font-weight: 700;
    text-align: left;
}

.smartfeeder-live-toast-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 99999;
    display: flex;
    width: min(360px, calc(100vw - 30px));
    flex-direction: column;
    gap: 10px;
    pointer-events: none;
}

.smartfeeder-live-toast {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 15px;
    border-radius: 12px;
    background: #fff;
    color: #18345b;
    box-shadow: 0 8px 28px rgba(0,0,0,.2);
    border-left: 5px solid #3498db;
    pointer-events: auto;
}

.smartfeeder-live-toast.warning {
    border-left-color: #f39c12;
}

.smartfeeder-live-toast.error {
    border-left-color: #e74c3c;
}

.smartfeeder-live-toast.success {
    border-left-color: #27ae60;
}

.smartfeeder-live-toast__content {
    flex: 1;
    min-width: 0;
}

.smartfeeder-live-toast__title {
    margin-bottom: 5px;
    font-size: 13px;
    font-weight: 800;
}

.smartfeeder-live-toast__message {
    font-size: 12px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.smartfeeder-live-toast__link {
    display: inline-block;
    margin-top: 8px;
    color: #2563a6;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
}

.smartfeeder-live-toast__close {
    border: 0;
    background: transparent;
    color: #64748b;
    cursor: pointer;
    font-size: 19px;
}

@media(max-width:760px) {
    .smartfeeder-sidebar {
        position: relative;
        width: 100%;
        height: auto;
        min-height: 0;
        padding: 14px 15px;
        overflow: visible;
    }

    .smartfeeder-sidebar ~ main {
        margin-left: 0 !important;
    }

    .smartfeeder-sidebar__brand {
        margin: 0 3px 14px;
    }

    .smartfeeder-sidebar__label {
        margin-bottom: 7px;
    }

    .smartfeeder-sidebar__nav {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }

    .smartfeeder-sidebar__link {
        min-height: 38px;
        gap: 8px;
        padding: 0 8px;
        font-size: 10px;
    }

    .smartfeeder-sidebar__footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 12px;
        padding: 12px 0 0;
        border-top: 1px solid rgba(220,231,243,.2);
    }

    .smartfeeder-sidebar__user {
        min-width: 0;
        margin: 0;
    }

    .smartfeeder-sidebar__logout-form {
        padding: 0;
        border: 0;
    }

    .smartfeeder-live-toast-container {
        top: 10px;
        right: 10px;
    }
}
</style>
@endonce

<aside class="smartfeeder-sidebar" aria-label="SmartFeeder navigation">

    <a class="smartfeeder-sidebar__brand" href="{{ route('dashboard') }}">
        <span class="smartfeeder-sidebar__mark">SF</span>
        <span>
            <span class="smartfeeder-sidebar__brand-name">SmartFeeder</span>
            <span class="smartfeeder-sidebar__brand-subtitle">Chicken Feeding System</span>
        </span>
    </a>

    <div class="smartfeeder-sidebar__label">Main Menu</div>

    <nav class="smartfeeder-sidebar__nav">

        <!-- DASHBOARD -->
        <a href="{{ route('dashboard') }}"
           @class(['smartfeeder-sidebar__link', 'is-active' => $active === 'dashboard'])>
            <svg class="smartfeeder-sidebar__icon" viewBox="0 0 24 24">
                <rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/>
                <rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/>
                <rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/>
                <rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/>
            </svg>
            <span>Dashboard</span>
        </a>

        <!-- FEEDING MANAGEMENT -->
        <a href="{{ route('manual-feeding.index') }}"
           @class(['smartfeeder-sidebar__link', 'is-active' => $active === 'feeding'])>
            <svg class="smartfeeder-sidebar__icon" viewBox="0 0 24 24">
                <path d="M4 13h16l-1.5 6h-13L4 13Z"/>
                <path d="M6 10c1.4-2 3.3-3 6-3s4.6 1 6 3M12 3v4"/>
            </svg>
            <span>Feeding Management</span>
        </a>

        <!-- MONITORING -->
        <a href="{{ route('iot-monitoring.index') }}"
           @class(['smartfeeder-sidebar__link', 'is-active' => $active === 'monitoring'])>
            <svg class="smartfeeder-sidebar__icon" viewBox="0 0 24 24">
                <path d="M3 12h4l2.1-6 4.1 12 2.1-6H21"/>
            </svg>
            <span>Monitoring</span>
        </a>

        <!-- FEEDING RECORDS -->
        <a href="{{ route('feeding-history.index') }}"
           @class(['smartfeeder-sidebar__link', 'is-active' => $active === 'feeding-records'])>
            <svg class="smartfeeder-sidebar__icon" viewBox="0 0 24 24">
                <path d="M7 4.5h10a2 2 0 0 1 2 2v13H7a3 3 0 0 1-3-3v-9a3 3 0 0 1 3-3Z"/>
                <path d="M7 4.5v12a3 3 0 0 0 3 3M9 9h6M9 13h6"/>
            </svg>
            <span>Feeding Records</span>
        </a>

        <!-- COMBINED FEED INVENTORY AND AI -->
        <a href="{{ route('inventory.index') }}"
           @class(['smartfeeder-sidebar__link', 'is-active' => $active === 'inventory'])
           @if($active === 'inventory') aria-current="page" @endif>
            <svg class="smartfeeder-sidebar__icon" viewBox="0 0 24 24">
                <path d="M4 7h16v14H4z"/>
                <path d="M8 7V4h8v3M8 12h8M8 16h5"/>
                <path d="m16 11 1 2 2 1-2 1-1 2-1-2-2-1 2-1 1-2Z"/>
            </svg>
            <span>Feed Inventory &amp; AI</span>
        </a>

        <!-- NOTIFICATIONS -->
        <a id="smartfeeder-notifications-link"
           href="{{ route('notifications.index') }}"
           @class(['smartfeeder-sidebar__link', 'is-active' => $active === 'notifications'])>
            <svg class="smartfeeder-sidebar__icon" viewBox="0 0 24 24">
                <path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9Z"/>
                <path d="M10 21h4"/>
            </svg>
            <span>Notifications</span>

            @if($sidebarUnreadNotifications > 0)
                <span class="smartfeeder-sidebar__badge">
                    {{ $sidebarUnreadNotifications > 99 ? '99+' : $sidebarUnreadNotifications }}
                </span>
            @endif
        </a>

        <!-- REPORTS -->
        <a href="{{ route('reports.index') }}"
           @class(['smartfeeder-sidebar__link', 'is-active' => $active === 'reports'])>
            <svg class="smartfeeder-sidebar__icon" viewBox="0 0 24 24">
                <path d="M4 20V11h4v9M10 20V5h4v15M16 20v-8h4v8M3 20.5h18"/>
            </svg>
            <span>Reports</span>
        </a>

        <!-- SETTINGS -->
        <a href="{{ route('settings.index') }}"
           @class(['smartfeeder-sidebar__link', 'is-active' => $active === 'settings'])>
            <svg class="smartfeeder-sidebar__icon" viewBox="0 0 24 24">
                <path d="M12 8.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7Z"/>
                <path d="m19 13 1 1-2 3-2-.5-2 1-.5 2h-3l-.5-2-2-1-2 .5-2-3 1-1v-2l-1-1 2-3 2 .5 2-1 .5-2h3l.5 2 2 1 2-.5 2 3-1 1v2Z"/>
            </svg>
            <span>Settings</span>
        </a>

    </nav>

    <!-- USER AND LOGOUT -->
    <div class="smartfeeder-sidebar__footer">

        <div class="smartfeeder-sidebar__user">
            <div class="smartfeeder-sidebar__user-name">
                {{ Auth::user()?->name ?? Auth::user()?->email ?? 'Administrator' }}
            </div>

            <small class="smartfeeder-sidebar__user-role">
                SmartFeeder Administrator
            </small>
        </div>

        <form class="smartfeeder-sidebar__logout-form"
              method="POST"
              action="{{ route('logout') }}">
            @csrf

            <button class="smartfeeder-sidebar__logout-button" type="submit">
                <svg class="smartfeeder-sidebar__icon" viewBox="0 0 24 24">
                    <path d="M10 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h5"/>
                    <path d="M14 8l4 4-4 4M18 12H9"/>
                </svg>
                <span>Log Out</span>
            </button>
        </form>

    </div>

</aside>

@if(Auth::check())

<div id="smartfeeder-live-toast-container"
     class="smartfeeder-live-toast-container"
     aria-live="polite"
     aria-atomic="false">
</div>

<script>
(() => {

    if (window.smartFeederNotificationPollingStarted) return;

    window.smartFeederNotificationPollingStarted = true;

    let lastNotificationId = Number(@json($sidebarLatestNotificationId));

    const pollUrl = @json(route('notifications.poll'));
    const notificationsUrl = @json(route('notifications.index'));
    const toastContainer = document.getElementById('smartfeeder-live-toast-container');
    const notificationsLink = document.getElementById('smartfeeder-notifications-link');

    function updateUnreadBadge(count) {

        if (!notificationsLink) return;

        let badge = notificationsLink.querySelector('.smartfeeder-sidebar__badge');

        count = Number(count) || 0;

        if (count <= 0) {
            if (badge) badge.remove();
            return;
        }

        if (!badge) {
            badge = document.createElement('span');
            badge.className = 'smartfeeder-sidebar__badge';
            notificationsLink.appendChild(badge);
        }

        badge.textContent = count > 99 ? '99+' : String(count);
    }

    function showToast(notification) {

        if (!toastContainer) return;

        const toast = document.createElement('div');
        const type = String(notification.type || 'info').toLowerCase();

        toast.className = 'smartfeeder-live-toast';

        if (['warning', 'error', 'success'].includes(type)) {
            toast.classList.add(type);
        }

        const content = document.createElement('div');
        content.className = 'smartfeeder-live-toast__content';

        const title = document.createElement('div');
        title.className = 'smartfeeder-live-toast__title';
        title.textContent = notification.title || 'SmartFeeder Alert';

        const message = document.createElement('div');
        message.className = 'smartfeeder-live-toast__message';
        message.textContent = notification.message || 'You have a new notification.';

        const link = document.createElement('a');
        link.className = 'smartfeeder-live-toast__link';
        link.href = notificationsUrl;
        link.textContent = 'View notifications';

        const close = document.createElement('button');
        close.className = 'smartfeeder-live-toast__close';
        close.type = 'button';
        close.textContent = '×';
        close.setAttribute('aria-label', 'Close notification');
        close.addEventListener('click', () => toast.remove());

        content.append(title, message, link);
        toast.append(content, close);

        toastContainer.appendChild(toast);

        window.setTimeout(() => toast.remove(), 8000);
    }

    async function checkNotifications() {

        try {

            const response = await fetch(
                pollUrl + '?after_id=' + encodeURIComponent(lastNotificationId),
                {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }
            );

            if (!response.ok) return;

            const data = await response.json();

            if (!data.success) return;

            if (Array.isArray(data.notifications)) {

                data.notifications.forEach(notification => {

                    const id = Number(notification.notification_id);

                    if (id > lastNotificationId) {
                        showToast(notification);
                    }

                });
            }

            if (data.latest_id !== undefined) {

                lastNotificationId = Math.max(
                    lastNotificationId,
                    Number(data.latest_id) || 0
                );
            }

            updateUnreadBadge(data.unread_count);

        } catch (error) {

            console.warn('SmartFeeder notification check failed.');

        }
    }

    checkNotifications();

    window.setInterval(checkNotifications, 5000);

})();
</script>

@endif

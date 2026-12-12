<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications | SmartFeeder</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            background: #f5f7f2;
            color: #25352a;
        }

        /* MAIN PAGE LAYOUT */
        .layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /*
         * The sidebar is fixed and does not occupy normal document flow.
         * Reserve 238px for it so the page content is not hidden underneath.
         */
        .layout > .main {
            flex: 1;
            min-width: 0;
            width: calc(100% - 238px);
            margin-left: 238px;
            padding: 30px 35px;
        }

        /* PAGE HEADER */
        .topbar {
            margin-bottom: 28px;
        }

        .topbar h1 {
            font-size: 25px;
            color: #203c2c;
        }

        .topbar p {
            color: #829087;
            font-size: 13px;
            margin-top: 5px;
        }

        /* SUMMARY CARDS */
        .summary {
            display: flex;
            gap: 15px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .summary-card {
            flex: 1;
            min-width: 170px;
            background: white;
            border: 1px solid #e5ebe2;
            border-radius: 12px;
            padding: 20px;
        }

        .summary-card p {
            color: #718074;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .summary-card h2 {
            color: #214d34;
            font-size: 27px;
        }

        /* NOTIFICATION CONTENT */
        .content-card {
            background: white;
            border: 1px solid #e5ebe2;
            border-radius: 12px;
            padding: 22px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .card-header h2 {
            font-size: 17px;
        }

        /* BUTTONS */
        .btn {
            border: none;
            border-radius: 7px;
            padding: 10px 14px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-green {
            background: #245b3b;
            color: white;
        }

        .btn-green:hover {
            background: #183b2b;
        }

        /* NOTIFICATION ITEM */
        .notification {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 17px 12px;
            border-bottom: 1px solid #edf0eb;
            border-radius: 8px;
        }

        .notification.unread {
            background: #f3f8ef;
        }

        .notification-left {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            min-width: 0;
        }

        .notification-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            font-size: 17px;
        }

        .success {
            background: #e2f4e6;
        }

        .warning {
            background: #fff2d7;
        }

        .error {
            background: #fde5e3;
        }

        .info {
            background: #e4effb;
        }

        .notification-details {
            min-width: 0;
        }

        .notification-details h3 {
            font-size: 14px;
            margin-bottom: 5px;
        }

        .notification-details p {
            font-size: 13px;
            color: #718074;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .notification-time {
            font-size: 11px;
            color: #89948b;
            margin-top: 7px;
        }

        .read-label {
            color: #8a968c;
            font-size: 11px;
        }

        /* EMPTY STATE */
        .empty {
            text-align: center;
            padding: 50px 15px;
            color: #829087;
        }

        .empty h3 {
            color: #34483a;
            margin-bottom: 8px;
        }

        /* SUCCESS MESSAGE */
        .alert-success {
            background: #e2f4e6;
            color: #245b3b;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        /* PAGINATION */
        .pagination {
            margin-top: 20px;
        }

        /* SESSION SUCCESS TOAST */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 2000;
            width: min(380px, calc(100vw - 30px));
            display: flex;
            flex-direction: column;
            gap: 12px;
            pointer-events: none;
        }

        .toast {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 17px;
            background: #fff;
            border: 1px solid #e5ebe2;
            border-left: 5px solid #245b3b;
            border-radius: 11px;
            box-shadow: 0 8px 28px rgba(0, 0, 0, .14);
            pointer-events: auto;
            animation: toast-in .3s ease;
        }

        .toast.warning {
            border-left-color: #d99a20;
        }

        .toast.error {
            border-left-color: #dc4545;
        }

        .toast.success {
            border-left-color: #29965a;
        }

        .toast-content {
            flex: 1;
            min-width: 0;
        }

        .toast-title {
            font-size: 14px;
            font-weight: 800;
            color: #25352a;
            margin-bottom: 5px;
        }

        .toast-message {
            font-size: 12px;
            line-height: 1.5;
            color: #718074;
            overflow-wrap: anywhere;
        }

        .toast-close {
            border: none;
            background: transparent;
            color: #89948b;
            font-size: 20px;
            cursor: pointer;
            line-height: 1;
        }

        .toast-close:hover {
            color: #25352a;
        }

        .toast-hide {
            animation: toast-out .25s ease forwards;
        }

        @keyframes toast-in {
            from {
                opacity: 0;
                transform: translateX(25px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes toast-out {
            to {
                opacity: 0;
                transform: translateX(25px);
            }
        }

        /* RESPONSIVE LAYOUT */
        @media(max-width: 760px) {
            .layout {
                display: block;
            }

            .layout > .main {
                width: 100%;
                margin-left: 0;
                padding: 22px 15px;
            }

            .toast-container {
                top: 12px;
                right: 12px;
                width: calc(100vw - 24px);
            }

            .notification {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    {{-- SHARED SMARTFEEDER SIDEBAR --}}
    <x-smartfeeder-sidebar active="notifications" />

    {{-- MAIN CONTENT --}}
    <main class="main">

        <header class="topbar">
            <h1>Notifications & Alerts 🔔</h1>
            <p>Stay updated with your smart chicken feeding system.</p>
        </header>

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- SUMMARY --}}
        <div class="summary">

            <div class="summary-card">
                <p>Total Notifications</p>
                <h2>{{ $notifications->total() }}</h2>
            </div>

            <div class="summary-card">
                <p>Unread Notifications</p>
                <h2>{{ $unreadCount }}</h2>
            </div>

        </div>

        {{-- NOTIFICATION LIST --}}
        <section class="content-card">

            <div class="card-header">

                <h2>Recent Notifications</h2>

                @if($unreadCount > 0)
                    <form action="{{ route('notifications.read-all') }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn btn-green">
                            Mark All as Read
                        </button>
                    </form>
                @endif

            </div>

            @forelse($notifications as $notification)

                @php
                    $normalizedType = strtolower($notification->type ?? 'info');

                    $typeClass = in_array(
                        $normalizedType,
                        ['success', 'warning', 'error', 'info']
                    ) ? $normalizedType : 'info';

                    $icon = match($typeClass) {
                        'success' => '✓',
                        'warning' => '⚠',
                        'error' => '✕',
                        default => 'ℹ',
                    };
                @endphp

                <div class="notification {{ !$notification->is_read ? 'unread' : '' }}">

                    <div class="notification-left">

                        <div class="notification-icon {{ $typeClass }}">
                            {{ $icon }}
                        </div>

                        <div class="notification-details">

                            <h3>{{ $notification->title }}</h3>

                            <p>{{ $notification->message }}</p>

                            <div class="notification-time">
                                {{ $notification->created_at?->format('M d, Y h:i A') ?? 'Date unavailable' }}
                            </div>

                        </div>

                    </div>

                    <div>
                        @if(!$notification->is_read)

                            <form
                                action="{{ route('notifications.read', $notification->notification_id) }}"
                                method="POST">

                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn btn-green">
                                    Mark as Read
                                </button>

                            </form>

                        @else

                            <span class="read-label">Read</span>

                        @endif
                    </div>

                </div>

            @empty

                <div class="empty">
                    <h3>No Notifications Yet</h3>
                    <p>Your system alerts will appear here when available.</p>
                </div>

            @endforelse

            {{-- PAGINATION --}}
            <div class="pagination">
                {{ $notifications->links() }}
            </div>

        </section>

    </main>

</div>

{{-- SESSION SUCCESS TOAST --}}
<div class="toast-container" id="toastContainer" aria-live="polite">

    @if(session('success'))
        <div class="toast success">

            <div class="toast-content">
                <div class="toast-title">Success</div>
                <div class="toast-message">
                    {{ session('success') }}
                </div>
            </div>

            <button
                class="toast-close"
                type="button"
                aria-label="Close">
                &times;
            </button>

        </div>
    @endif

</div>

<script>
    document.querySelectorAll('#toastContainer .toast').forEach((toast) => {

        const closeButton = toast.querySelector('.toast-close');

        function closeToast() {
            if (!toast.isConnected) return;

            toast.classList.add('toast-hide');

            setTimeout(() => {
                toast.remove();
            }, 250);
        }

        closeButton?.addEventListener('click', closeToast);

        setTimeout(closeToast, 5000);

    });
</script>

</body>
</html>

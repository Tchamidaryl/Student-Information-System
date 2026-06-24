<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Information System')</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f6f8fb;
            --surface: #ffffff;
            --surface-soft: #f9fbfd;
            --ink: #17212f;
            --muted: #64748b;
            --line: #dbe4ee;
            --primary: #0f766e;
            --primary-strong: #115e59;
            --primary-soft: #e7f7f3;
            --accent: #7c3aed;
            --accent-soft: #f0e9ff;
            --danger: #b42318;
            --danger-soft: #fff1f0;
            --success: #166534;
            --success-soft: #ecfdf3;
            --warning: #b45309;
            --warning-soft: #fff7ed;
            --shadow: 0 18px 46px rgba(23, 33, 47, 0.08);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background:
                linear-gradient(180deg, #e9f5f2 0, rgba(233, 245, 242, 0) 270px),
                var(--bg);
            color: var(--ink);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            line-height: 1.5;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        .shell {
            min-height: 100vh;
        }

        .topbar {
            background: #102a2d;
            color: #ffffff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        .topbar-inner,
        .container {
            width: min(1400px, calc(100% - 40px));
            margin: 0 auto;
        }

        .topbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            min-height: 72px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            font-weight: 800;
        }

        .brand-mark {
            display: grid;
            flex: 0 0 42px;
            width: 42px;
            height: 42px;
            place-items: center;
            border-radius: 8px;
            background: #ffffff;
            color: var(--primary);
            font-weight: 900;
        }

        .brand small {
            display: block;
            color: #b9d9d3;
            font-size: 12px;
            font-weight: 700;
            margin-top: 1px;
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 8px;
            padding: 8px 13px;
            color: #e8fffb;
            font-weight: 750;
        }

        .container {
            padding: 34px 0 58px;
        }

        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 26px;
        }

        .eyebrow {
            margin: 0 0 7px;
            color: var(--primary-strong);
            font-size: 13px;
            font-weight: 850;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            font-size: clamp(28px, 4vw, 42px);
            line-height: 1.08;
            letter-spacing: 0;
        }

        .subtitle {
            max-width: 680px;
            margin: 8px 0 0;
            color: var(--muted);
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 18px;
        }

        .button,
        button.button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            border: 1px solid transparent;
            border-radius: 8px;
            padding: 10px 16px;
            background: var(--primary);
            color: #ffffff;
            cursor: pointer;
            font-weight: 800;
            white-space: nowrap;
            transition: background 160ms ease, border-color 160ms ease, color 160ms ease, transform 160ms ease;
        }

        .button:hover,
        button.button:hover {
            background: var(--primary-strong);
            transform: translateY(-1px);
        }

        .button.secondary {
            background: #ffffff;
            border-color: var(--line);
            color: var(--ink);
        }

        .button.secondary:hover {
            background: var(--surface-soft);
            border-color: #c5d1df;
        }

        .button.danger {
            background: var(--danger);
        }

        .button.danger:hover {
            background: #8f1c13;
        }

        .panel {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: var(--shadow);
        }

        .panel-body {
            padding: 28px;
        }

        .search-card {
            display: grid;
            grid-template-columns: minmax(260px, 1fr) 220px auto auto;
            gap: 14px;
            padding: 18px;
            background: var(--surface-soft);
            border: 1px solid var(--line);
            border-radius: 8px;
            margin-bottom: 24px;
        }

        .field {
            min-width: 0;
        }

        label {
            display: block;
            margin-bottom: 7px;
            color: #334155;
            font-size: 14px;
            font-weight: 800;
        }

        .hint {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 13px;
        }

        input,
        select,
        textarea {
            width: 100%;
            min-height: 44px;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 11px 13px;
            background: #ffffff;
            color: var(--ink);
            outline: none;
            transition: border-color 160ms ease, box-shadow 160ms ease;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.12);
        }

        textarea {
            min-height: 116px;
            resize: vertical;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .full {
            grid-column: 1 / -1;
        }

        .form-section-title {
            grid-column: 1 / -1;
            margin: 4px 0 -2px;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--line);
            color: var(--primary-strong);
            font-size: 14px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .form-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 22px;
        }

        .error {
            margin-top: 6px;
            color: var(--danger);
            font-size: 14px;
            font-weight: 700;
        }

        .alert {
            border-radius: 8px;
            margin-bottom: 16px;
            padding: 13px 15px;
            font-weight: 800;
        }

        .alert.success {
            background: var(--success-soft);
            color: var(--success);
            border: 1px solid #bbf7d0;
        }

        .toast {
            position: fixed;
            right: 22px;
            bottom: 22px;
            z-index: 30;
            width: min(420px, calc(100% - 32px));
            border: 1px solid #bbf7d0;
            border-left: 6px solid var(--success);
            border-radius: 8px;
            padding: 16px 18px;
            background: #ffffff;
            box-shadow: 0 18px 52px rgba(23, 33, 47, 0.18);
            animation: toast-in 280ms ease both, toast-out 360ms ease 5.5s forwards;
        }

        .toast strong {
            display: block;
            color: var(--success);
            margin-bottom: 3px;
        }

        .toast p {
            margin: 0;
            color: var(--muted);
        }

        @keyframes toast-in {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes toast-out {
            to {
                opacity: 0;
                transform: translateY(12px);
                visibility: hidden;
            }
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            min-height: 132px;
            padding: 20px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #ffffff;
            box-shadow: var(--shadow);
        }

        .stat-card span {
            display: block;
            color: var(--muted);
            font-size: 13px;
            font-weight: 850;
            text-transform: uppercase;
        }

        .stat-card strong {
            display: block;
            margin-top: 10px;
            color: var(--ink);
            font-size: 34px;
            line-height: 1;
        }

        .stat-card p {
            margin: 10px 0 0;
            color: var(--muted);
            font-size: 13px;
        }

        .stat-card.active {
            border-top: 4px solid var(--primary);
        }

        .stat-card.graduated {
            border-top: 4px solid var(--accent);
        }

        .stat-card.inactive {
            border-top: 4px solid var(--warning);
        }

        .stat-card.suspended {
            border-top: 4px solid var(--danger);
        }

        .table-wrap {
            border: 1px solid var(--line);
            border-radius: 8px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1040px;
            border-collapse: collapse;
        }

        th,
        td {
            border-bottom: 1px solid var(--line);
            padding: 18px 18px;
            text-align: left;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: 0;
        }

        th {
            background: #f1f5f9;
            color: #475569;
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
        }

        tbody tr:hover {
            background: #fbfdff;
        }

        .student-name {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 240px;
        }

        .avatar {
            display: grid;
            flex: 0 0 38px;
            width: 38px;
            height: 38px;
            place-items: center;
            border-radius: 8px;
            background: var(--primary-soft);
            color: var(--primary-strong);
            font-size: 14px;
            font-weight: 900;
        }

        .muted {
            color: var(--muted);
        }

        .chip {
            display: inline-flex;
            align-items: center;
            min-height: 28px;
            border-radius: 999px;
            padding: 4px 10px;
            background: var(--accent-soft);
            color: #5b21b6;
            font-size: 13px;
            font-weight: 850;
            white-space: nowrap;
        }

        .status-chip {
            display: inline-flex;
            align-items: center;
            min-height: 30px;
            border-radius: 999px;
            padding: 5px 11px;
            font-size: 13px;
            font-weight: 900;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .status-active {
            background: var(--primary-soft);
            color: var(--primary-strong);
        }

        .status-graduated {
            background: var(--accent-soft);
            color: #5b21b6;
        }

        .status-inactive {
            background: var(--warning-soft);
            color: var(--warning);
        }

        .status-suspended {
            background: var(--danger-soft);
            color: var(--danger);
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .action-menu {
            position: relative;
            width: max-content;
        }

        .action-menu summary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #ffffff;
            color: var(--ink);
            cursor: pointer;
            font-size: 22px;
            font-weight: 900;
            line-height: 1;
            list-style: none;
        }

        .action-menu summary::-webkit-details-marker {
            display: none;
        }

        .action-menu summary:hover {
            background: var(--surface-soft);
        }

        .action-menu[open] summary {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.1);
        }

        .action-menu-list {
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            z-index: 12;
            width: 170px;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 7px;
            background: #ffffff;
            box-shadow: 0 18px 42px rgba(23, 33, 47, 0.14);
        }

        .action-menu-list .action-link,
        .action-menu-list .link-button,
        .action-menu-list form {
            width: 100%;
        }

        .action-menu-list .action-link,
        .action-menu-list .link-button {
            justify-content: flex-start;
            border: 0;
            min-height: 38px;
            width: 100%;
        }

        .action-link,
        .link-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 34px;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 6px 10px;
            background: #ffffff;
            color: var(--ink);
            cursor: pointer;
            font: inherit;
            font-size: 14px;
            font-weight: 800;
        }

        .link-button {
            color: var(--danger);
        }

        .action-link:hover,
        .link-button:hover {
            background: var(--surface-soft);
        }

        .modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 40;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: rgba(15, 23, 42, 0.52);
        }

        .modal-backdrop.is-open {
            display: flex;
        }

        .confirm-card {
            width: min(480px, 100%);
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #ffffff;
            box-shadow: 0 28px 80px rgba(15, 23, 42, 0.28);
            animation: modal-in 180ms ease both;
        }

        .confirm-card-body {
            padding: 26px;
        }

        .confirm-icon {
            display: grid;
            width: 52px;
            height: 52px;
            margin-bottom: 16px;
            place-items: center;
            border-radius: 8px;
            background: var(--danger-soft);
            color: var(--danger);
            font-size: 28px;
            font-weight: 900;
        }

        .confirm-card h2 {
            margin: 0;
            font-size: 24px;
        }

        .confirm-card p {
            margin: 9px 0 0;
            color: var(--muted);
        }

        .confirm-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 16px 26px 24px;
        }

        @keyframes modal-in {
            from {
                opacity: 0;
                transform: translateY(10px) scale(0.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .details {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .detail-item {
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 15px;
            background: var(--surface-soft);
        }

        .detail-item span {
            display: block;
            color: var(--muted);
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .detail-item strong {
            display: block;
            margin-top: 5px;
            overflow-wrap: anywhere;
            font-size: 16px;
        }

        .profile-strip {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 22px;
            padding: 20px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: linear-gradient(90deg, var(--primary-soft), #ffffff);
        }

        .profile-avatar {
            display: grid;
            flex: 0 0 64px;
            width: 64px;
            height: 64px;
            place-items: center;
            border-radius: 8px;
            background: #ffffff;
            color: var(--primary-strong);
            font-size: 22px;
            font-weight: 900;
            box-shadow: 0 8px 18px rgba(15, 118, 110, 0.14);
        }

        .empty {
            padding: 46px 22px;
            color: var(--muted);
            text-align: center;
        }

        .empty strong {
            display: block;
            color: var(--ink);
            font-size: 18px;
            margin-bottom: 4px;
        }

        .error-page {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 380px;
            gap: 28px;
            align-items: stretch;
            min-height: calc(100vh - 210px);
        }

        .error-hero {
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 420px;
            padding: 42px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background:
                linear-gradient(135deg, rgba(15, 118, 110, 0.11), rgba(124, 58, 237, 0.08)),
                #ffffff;
            box-shadow: var(--shadow);
        }

        .error-code {
            width: max-content;
            margin-bottom: 22px;
            border-radius: 999px;
            padding: 8px 14px;
            background: var(--danger-soft);
            color: var(--danger);
            font-size: 14px;
            font-weight: 900;
        }

        .error-hero h1 {
            max-width: 720px;
            font-size: clamp(38px, 6vw, 72px);
        }

        .error-hero .subtitle {
            max-width: 760px;
            font-size: 18px;
        }

        .error-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 28px;
        }

        .error-side {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .assist-card {
            padding: 22px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #ffffff;
            box-shadow: var(--shadow);
        }

        .assist-card h2 {
            margin: 0 0 10px;
            font-size: 18px;
        }

        .assist-list {
            display: grid;
            gap: 10px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .assist-list li {
            padding: 12px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--surface-soft);
            color: var(--muted);
            font-weight: 700;
        }

        .pagination {
            margin-top: 18px;
            color: var(--muted);
        }

        .pagination nav > div:first-child,
        .pagination svg {
            display: none;
        }

        .pagination nav > div:last-child {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span[aria-current] span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            min-height: 36px;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 6px 10px;
            background: #ffffff;
            color: var(--ink);
            font-weight: 800;
        }

        .pagination span[aria-current] span {
            background: var(--primary);
            border-color: var(--primary);
            color: #ffffff;
        }

        @media (max-width: 820px) {
            .topbar-inner,
            .page-header,
            .toolbar,
            .profile-strip {
                align-items: stretch;
                flex-direction: column;
            }

            .search-card {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .error-page {
                grid-template-columns: 1fr;
            }

            .error-hero {
                min-height: auto;
                padding: 28px;
            }

            .error-actions {
                flex-direction: column;
            }

            .form-grid,
            .details {
                grid-template-columns: 1fr;
            }

            .button,
            button.button {
                width: 100%;
            }

            .confirm-actions {
                flex-direction: column-reverse;
            }
        }

        @media (min-width: 821px) and (max-width: 1180px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
    </style>
</head>
<body>
    <div class="shell">
        <header class="topbar">
            <div class="topbar-inner">
                <a class="brand" href="{{ route('students.index') }}">
                    <span class="brand-mark">SI</span>
                    <span>
                        Student Information System
                        <small>Records and enrollment desk</small>
                    </span>
                </a>
            </div>
        </header>

        <main class="container">
            @yield('content')
        </main>

        @if (session('success'))
            <div class="toast" role="status" aria-live="polite">
                <strong>Process completed</strong>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <div class="modal-backdrop" id="deleteConfirmModal" aria-hidden="true">
            <div class="confirm-card" role="dialog" aria-modal="true" aria-labelledby="deleteConfirmTitle">
                <div class="confirm-card-body">
                    <div class="confirm-icon">!</div>
                    <h2 id="deleteConfirmTitle">Delete this student?</h2>
                    <p>This action will permanently remove the student record from the system. Please confirm before continuing.</p>
                </div>
                <div class="confirm-actions">
                    <button class="button secondary" type="button" data-modal-cancel>Cancel</button>
                    <button class="button danger" type="button" data-modal-confirm>Delete Student</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('deleteConfirmModal');
            const cancelButton = modal?.querySelector('[data-modal-cancel]');
            const confirmButton = modal?.querySelector('[data-modal-confirm]');
            let pendingForm = null;

            document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
                form.addEventListener('submit', (event) => {
                    event.preventDefault();
                    pendingForm = form;
                    modal.classList.add('is-open');
                    modal.setAttribute('aria-hidden', 'false');
                    confirmButton.focus();
                });
            });

            const closeModal = () => {
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
                pendingForm = null;
            };

            cancelButton?.addEventListener('click', closeModal);

            modal?.addEventListener('click', (event) => {
                if (event.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && modal?.classList.contains('is-open')) {
                    closeModal();
                }
            });

            confirmButton?.addEventListener('click', () => {
                if (pendingForm) {
                    pendingForm.submit();
                }
            });
        });
    </script>
</body>
</html>

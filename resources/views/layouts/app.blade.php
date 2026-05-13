<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Northwind Lab' }}</title>
    <style>
        :root {
            --ink: #182230;
            --muted: #667085;
            --panel: #ffffff;
            --line: #d0d5dd;
            --accent: #0a6c74;
            --accent-soft: #d9f2f4;
            --accent-deep: #09343a;
            --warning: #7a271a;
            --warning-soft: #fde6df;
            --success: #0f5132;
            --success-soft: #dcfce7;
            --bg: radial-gradient(circle at top left, #f7efe1 0%, rgba(247, 239, 225, 0.6) 28%, transparent 42%),
                linear-gradient(135deg, #f5f1e7 0%, #edf5f7 55%, #e4ebf4 100%);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--ink);
            background: var(--bg);
        }

        a {
            color: var(--accent);
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .shell {
            max-width: 1200px;
            margin: 0 auto;
            padding: 16px 14px 24px;
        }

        .hero,
        .panel,
        .stat,
        .flash {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.65);
            border-radius: 20px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
            backdrop-filter: blur(8px);
        }

        .hero {
            padding: 28px;
            margin-bottom: 24px;
        }

        .hero-admin {
            display: grid;
            grid-template-columns: 1.25fr 0.75fr;
            gap: 20px;
            align-items: start;
        }

        .hero h1 {
            margin: 0 0 12px;
            font-size: clamp(2rem, 5vw, 3.5rem);
            line-height: 0.95;
        }

        .hero p {
            max-width: 720px;
            color: var(--muted);
            font-size: 1.05rem;
        }

        .note {
            margin-top: 16px;
            padding: 12px 14px;
            border-radius: 14px;
            background: var(--accent-soft);
            color: #115e59;
        }

        .eyebrow {
            margin: 0 0 10px;
            color: var(--accent);
            text-transform: uppercase;
            letter-spacing: 0.14em;
            font-size: 0.76rem;
            font-weight: 700;
        }

        .grid {
            display: grid;
            gap: 20px;
        }

        .admin-grid {
            grid-template-columns: 0.95fr 1.35fr;
            margin-bottom: 24px;
            align-items: start;
        }

        .database-grid {
            grid-template-columns: 0.8fr 1.2fr;
            align-items: start;
        }

        .full-width-sections {
            grid-template-columns: 1fr;
            margin-bottom: 24px;
        }

        .col-md-12 {
            width: 100%;
        }

        .stats {
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            margin-bottom: 24px;
        }

        .stat {
            padding: 18px 20px;
        }

        .stat strong {
            display: block;
            font-size: 2rem;
        }

        .two-up {
            grid-template-columns: 1.15fr 0.85fr;
            align-items: start;
        }

        .panel {
            padding: 22px;
        }

        .panel h2,
        .panel h3 {
            margin-top: 0;
        }

        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 18px;
        }

        .filters {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
            margin-bottom: 18px;
        }

        .filters-wide {
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        }

        label {
            display: grid;
            gap: 6px;
            font-size: 0.92rem;
            color: var(--muted);
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: #fff;
            font: inherit;
            color: var(--ink);
        }

        button {
            padding: 11px 14px;
            border: 0;
            border-radius: 12px;
            background: var(--accent);
            color: #fff;
            font: inherit;
            cursor: pointer;
        }

        .danger-button {
            background: transparent;
            color: var(--warning);
            border: 1px solid rgba(122, 39, 26, 0.25);
            padding: 7px 10px;
        }

        .soft-link {
            display: inline-flex;
            align-items: center;
            padding: 8px 11px;
            border-radius: 999px;
            background: #f2f4f7;
            color: var(--ink);
            font-size: 0.9rem;
        }

        .soft-link:hover {
            text-decoration: none;
            background: #e4e7ec;
        }

        .action-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            margin-top: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
        }

        th,
        td {
            padding: 12px 8px;
            border-bottom: 1px solid #eaecf0;
            text-align: left;
            vertical-align: top;
        }

        th {
            color: var(--muted);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 999px;
            background: #ecfdf3;
            color: #027a48;
            font-size: 0.78rem;
        }

        .badge-muted {
            background: #f2f4f7;
            color: #475467;
        }

        .stack {
            display: grid;
            gap: 18px;
        }

        .list-card {
            padding: 14px 0;
            border-bottom: 1px solid #eaecf0;
        }

        .list-card:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .pagination {
            margin-top: 16px;
        }

        .muted {
            color: var(--muted);
        }

        .tab-strip {
            display: flex;
            gap: 10px;
            flex-wrap: nowrap;
            overflow-x: auto;
            padding-bottom: 4px;
            margin-bottom: 20px;
        }

        .tab-chip {
            flex: 0 0 auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 16px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.82);
            border: 1px solid rgba(15, 23, 42, 0.08);
            color: var(--ink);
            font-weight: 600;
        }

        .tab-chip:hover {
            text-decoration: none;
            background: #fff;
        }

        .tab-chip.is-active {
            background: var(--accent-deep);
            color: #fff;
        }

        .flash {
            padding: 14px 16px;
            margin-bottom: 16px;
        }

        .flash-success {
            background: var(--success-soft);
            color: var(--success);
        }

        .flash-error {
            background: var(--warning-soft);
            color: var(--warning);
        }

        .inline-actions {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .inline-actions form {
            margin: 0;
        }

        .checkbox-field {
            align-content: start;
        }

        .checkbox-row {
            display: flex;
            align-items: center;
            gap: 8px;
            min-height: 44px;
            padding: 0 4px;
        }

        .checkbox-row input[type="checkbox"] {
            width: auto;
        }

        .table-list {
            display: grid;
            gap: 12px;
        }

        .table-card {
            display: grid;
            gap: 5px;
            padding: 14px;
            border-radius: 16px;
            background: #f8fafc;
            border: 1px solid #e4e7ec;
            color: var(--ink);
        }

        .table-card.is-selected {
            border-color: rgba(10, 108, 116, 0.35);
            background: #eef9fa;
        }

        .table-card:hover {
            text-decoration: none;
        }

        .playground-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 14px;
        }

        .playground-card {
            display: grid;
            gap: 10px;
            padding: 16px;
            border-radius: 16px;
            background: linear-gradient(180deg, #fcfdff 0%, #f6f8fb 100%);
            border: 1px solid #e4e7ec;
        }

        .playground-card h3 {
            margin: 0;
            font-size: 1.05rem;
        }

        .playground-meta {
            display: inline-flex;
            width: fit-content;
            padding: 5px 10px;
            border-radius: 999px;
            background: #e6f4f1;
            color: var(--accent-deep);
            font-size: 0.76rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .playground-sql {
            margin: 0;
            padding: 12px;
            border-radius: 12px;
            background: #111827;
            color: #f8fafc;
            overflow-x: auto;
            white-space: pre-wrap;
            font-size: 0.88rem;
            line-height: 1.45;
        }

        .playground-sql code {
            color: inherit;
            white-space: pre-wrap;
        }

        .copy-code {
            display: grid;
            gap: 10px;
        }

        .copy-button {
            justify-self: start;
            padding: 8px 12px;
            border-radius: 999px;
            background: #0f766e;
            color: #fff;
            font-size: 0.88rem;
        }

        .copy-button.is-copied {
            background: #166534;
        }

        .guide-command-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 14px;
        }

        .guide-steps {
            display: grid;
            gap: 14px;
        }

        .guide-step {
            display: grid;
            grid-template-columns: 48px 1fr;
            gap: 14px;
            align-items: start;
            padding: 14px 0;
            border-bottom: 1px solid #eaecf0;
        }

        .guide-step:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .step-number {
            display: grid;
            place-items: center;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #e6f4f1;
            color: var(--accent-deep);
            font-weight: 700;
        }

        .terminal-panel {
            background: linear-gradient(180deg, rgba(9, 52, 58, 0.95), rgba(18, 28, 45, 0.96));
            color: #e5f7f8;
        }

        .terminal-panel .eyebrow,
        .terminal-panel h2,
        .terminal-panel label,
        .terminal-panel .muted {
            color: inherit;
        }

        .terminal-input {
            background: rgba(3, 17, 24, 0.86);
            color: #e7fbff;
            border-color: rgba(148, 163, 184, 0.35);
            min-height: 220px;
            font-family: Consolas, "Courier New", monospace;
        }

        .terminal-output {
            padding: 14px;
            border-radius: 14px;
            background: #f8fafc;
            color: var(--ink);
        }

        .terminal-error {
            background: var(--warning-soft);
            color: var(--warning);
        }

        .command-hints {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 12px;
            margin-top: 18px;
        }

        .hint-card {
            padding: 14px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .hint-list {
            margin: 10px 0 0;
            padding-left: 18px;
            display: grid;
            gap: 8px;
        }

        .hint-list code {
            display: block;
            max-width: 100%;
            overflow-x: auto;
            white-space: nowrap;
            color: #d9fbff;
        }

        .inline-actions {
            align-items: stretch;
        }

        .inline-actions .soft-link,
        .inline-actions form {
            flex: 0 0 auto;
        }

        td,
        th {
            word-break: break-word;
        }

        code {
            word-break: normal;
        }

        .prose-stack p {
            margin: 6px 0 0;
        }

        @media (max-width: 900px) {

            .two-up,
            .admin-grid,
            .database-grid,
            .hero-admin {
                grid-template-columns: 1fr;
            }

            .shell {
                padding: 12px 10px 18px;
            }

            .tab-strip {
                flex-wrap: wrap;
                overflow-x: visible;
            }

            .command-hints {
                grid-template-columns: 1fr;
            }
        }

        @media (min-width: 768px) {
            .col-md-12 {
                grid-column: 1 / -1;
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div style="margin: 0 auto;margin-top: 20px; max-width: 1800px; padding: 2px 2px 2px;">
        @yield('content')
    </div>
    <script>
        document.addEventListener('click', async (event) => {
            const button = event.target.closest('[data-copy-target]');

            if (!button) {
                return;
            }

            const target = document.getElementById(button.dataset.copyTarget);

            if (!target) {
                return;
            }

            const text = target.innerText;
            const original = button.textContent;

            try {
                if (navigator.clipboard?.writeText) {
                    await navigator.clipboard.writeText(text);
                } else {
                    const range = document.createRange();
                    range.selectNodeContents(target);
                    const selection = window.getSelection();
                    selection.removeAllRanges();
                    selection.addRange(range);
                    document.execCommand('copy');
                    selection.removeAllRanges();
                }

                button.textContent = 'Copied';
                button.classList.add('is-copied');
            } catch (error) {
                button.textContent = 'Copy failed';
            }

            window.setTimeout(() => {
                button.textContent = original;
                button.classList.remove('is-copied');
            }, 1600);
        });
    </script>
</body>

</html>

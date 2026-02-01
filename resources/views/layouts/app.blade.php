<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Bảng giá Vàng - Bạc' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600;700;800&family=Oswald:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #0f1b2b;
            --muted: #516179;
            --gold: #d6a21c;
            --silver: #b8c1cc;
            --accent: #c73a3a;
            --panel: rgba(255, 255, 255, 0.92);
            --panel-strong: #ffffff;
            --shadow: 0 24px 60px rgba(9, 18, 35, 0.18);
            --radius: 20px;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Be Vietnam Pro", "Montserrat", sans-serif;
            color: var(--ink);
            background: radial-gradient(1200px 600px at 8% 8%, rgba(214, 162, 28, 0.18), transparent),
                        radial-gradient(800px 400px at 95% 5%, rgba(184, 193, 204, 0.35), transparent),
                        linear-gradient(180deg, #f8f5ef 0%, #f1f3f8 45%, #f7f9fc 100%);
            min-height: 100vh;
        }
        a { color: inherit; text-decoration: none; }
        .app-shell { max-width: 1400px; margin: 0 auto; padding: 32px 28px 48px; }
        .tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            background: rgba(15, 27, 43, 0.08);
            color: var(--muted);
        }
        .button {
            border: none;
            border-radius: 999px;
            padding: 10px 18px;
            font-weight: 700;
            cursor: pointer;
            background: var(--ink);
            color: #fff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .button:hover { transform: translateY(-1px); box-shadow: 0 12px 24px rgba(15, 27, 43, 0.2); }
        .button.alt { background: #fff; color: var(--ink); border: 1px solid rgba(15, 27, 43, 0.15); }
        .button.danger { background: var(--accent); }
        .panel {
            background: var(--panel);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            border: 1px solid rgba(15, 27, 43, 0.08);
        }
        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
        }
        .field input,
        .field select {
            padding: 10px 12px;
            border-radius: 12px;
            border: 1px solid rgba(15, 27, 43, 0.15);
            font-size: 14px;
            font-family: inherit;
        }
        .field input:focus,
        .field select:focus {
            outline: 2px solid rgba(15, 27, 43, 0.18);
        }
        .notice {
            padding: 12px 16px;
            border-radius: 14px;
            background: rgba(15, 27, 43, 0.08);
            color: var(--ink);
            font-weight: 600;
        }
        .notice.error { background: rgba(199, 58, 58, 0.12); color: #862020; }
        .split { display: grid; gap: 28px; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); }

        /* Auth */
        .auth-card { max-width: 460px; margin: 80px auto 0; padding: 32px; }
        .auth-card h1 { margin: 8px 0 16px; font-size: 28px; }

        /* Board */
        body.board .app-shell { max-width: 1600px; }
        .board-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 28px;
        }
        .board-title {
            font-family: "Oswald", sans-serif;
            font-size: 34px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin: 0;
        }
        .board-time {
            font-family: "Oswald", sans-serif;
            font-size: 34px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 12px 18px;
            border-radius: 16px;
            background: rgba(15, 27, 43, 0.08);
        }
        .price-panel {
            padding: 26px 26px 18px;
            position: relative;
            overflow: hidden;
        }
        .price-panel.gold::after,
        .price-panel.silver::after {
            content: "";
            position: absolute;
            inset: 0;
            opacity: 0.18;
            background: linear-gradient(130deg, transparent 0%, rgba(214, 162, 28, 0.2) 60%, transparent 100%);
            pointer-events: none;
        }
        .price-panel.silver::after {
            background: linear-gradient(130deg, transparent 0%, rgba(184, 193, 204, 0.35) 60%, transparent 100%);
        }
        .panel-head {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
            position: relative;
            z-index: 1;
        }
        .panel-head h2 {
            margin: 0;
            font-size: 28px;
        }
        .unit { font-size: 16px; color: var(--muted); font-weight: 600; }
        .price-list { display: flex; flex-direction: column; gap: 12px; position: relative; z-index: 1; }
        .price-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
            border-radius: 14px;
            background: var(--panel-strong);
            border: 1px solid rgba(15, 27, 43, 0.08);
        }
        .price-name {
            font-size: 22px;
            font-weight: 700;
            display: flex;
            align-items: baseline;
            gap: 10px;
        }
        .price-name .note { font-size: 16px; font-weight: 600; color: var(--muted); }
        .price-value {
            display: flex;
            align-items: baseline;
            gap: 10px;
            font-size: 26px;
            font-weight: 800;
        }
        .price-value .unit {
            font-size: 15px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .board-footer {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        /* Admin */
        body.admin .app-shell { max-width: 1500px; }
        .admin-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }
        .admin-header h1 { margin: 0; font-size: 30px; }
        .admin-section { padding: 22px; }
        .admin-section h2 { margin: 0 0 16px; font-size: 22px; }
        .row-stack { display: flex; flex-direction: column; gap: 12px; }
        .row-item {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 10px;
            align-items: start;
        }
        .row-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 10px;
            align-items: end;
            background: var(--panel-strong);
            padding: 14px;
            border-radius: 14px;
            border: 1px solid rgba(15, 27, 43, 0.08);
        }
        .row-actions { display: flex; align-items: center; gap: 8px; }
        .add-form {
            margin-bottom: 16px;
            padding: 14px;
            border-radius: 14px;
            border: 1px dashed rgba(15, 27, 43, 0.2);
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 10px;
            align-items: end;
            background: rgba(255, 255, 255, 0.6);
        }
        .link {
            font-weight: 700;
            color: var(--ink);
            padding: 8px 14px;
            border-radius: 999px;
            border: 1px solid rgba(15, 27, 43, 0.2);
            background: rgba(255, 255, 255, 0.7);
        }
        @media (max-width: 900px) {
            .board-header { flex-direction: column; align-items: flex-start; }
            .board-time { font-size: 26px; }
            .price-value { font-size: 22px; }
        }
    </style>
    @stack('head')
</head>
<body class="@yield('body_class')">
    <div class="app-shell">
        @yield('content')
    </div>
    @stack('scripts')
</body>
</html>

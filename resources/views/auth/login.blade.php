<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Login - Condomio</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0f5ea8;
            --primary-strong: #0a4a85;
            --accent: #63b327;
            --surface: #dfe8f1;
            --sheet: #f4f8fc;
            --sheet-strong: #edf4fa;
            --outline: #b7cbde;
            --text: #0f3258;
            --text-soft: #4d6c88;
            --danger-bg: #ffd9d4;
            --danger-text: #410002;
            --shadow: 0 14px 34px rgba(10, 40, 74, 0.15);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Roboto, system-ui, sans-serif;
            color: var(--text);
            background:
                radial-gradient(900px 420px at 50% -180px, #b8d8f5 0%, transparent 65%),
                linear-gradient(180deg, #e9f1f8 0%, var(--surface) 60%),
                var(--surface);
            display: grid;
            place-items: center;
            padding: 12px;
        }

        .screen {
            width: 100%;
            max-width: 440px;
            min-height: min(760px, 100dvh - 24px);
            border: 1px solid #c5d6e7;
            border-radius: 28px;
            overflow: hidden;
            background: linear-gradient(180deg, #dcebf8 0%, #cfe4f6 44%, var(--sheet) 44%);
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
        }

        .hero {
            padding: 34px 22px 24px;
            text-align: center;
        }

        .logo {
            width: 248px;
            max-width: 74vw;
            height: 80px;
            object-fit: contain;
            display: block;
            margin: 0 auto 10px;
        }

        .title {
            margin: 0;
            font-size: 1.92rem;
            line-height: 1;
            font-weight: 700;
            letter-spacing: 0.01em;
        }

        .subtitle {
            margin: 8px 0 0;
            font-size: 0.98rem;
            color: var(--text-soft);
        }

        .form-card {
            margin-top: auto;
            background: var(--sheet);
            border-top: 1px solid var(--outline);
            border-radius: 26px 26px 0 0;
            padding: 18px 18px 20px;
        }

        .err {
            background: var(--danger-bg);
            color: var(--danger-text);
            padding: 10px 12px;
            border-radius: 12px;
            margin-bottom: 12px;
            font-size: 0.88rem;
            font-weight: 500;
        }

        .field { margin-bottom: 11px; }

        .label {
            display: block;
            font-size: 0.95rem;
            font-weight: 500;
            margin: 0 0 7px;
        }

        .input {
            width: 100%;
            border: 1px solid var(--outline);
            border-radius: 14px;
            padding: 13px 14px;
            background: var(--sheet-strong);
            font: inherit;
            color: var(--text);
            transition: border-color .2s ease, box-shadow .2s ease, background-color .2s ease;
        }

        .input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15, 94, 168, 0.14);
            background: #fff;
        }

        .btn {
            width: 100%;
            border: 0;
            border-radius: 999px;
            padding: 13px 16px;
            margin-top: 8px;
            font: inherit;
            font-weight: 700;
            font-size: 1.03rem;
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-strong) 100%);
            color: #fff;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(15, 94, 168, 0.28);
            transition: transform .12s ease, box-shadow .2s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(15, 94, 168, 0.33);
        }

        .btn:active {
            transform: translateY(0);
        }

        .demo {
            margin: 12px 2px 0;
            text-align: center;
            font-size: 0.84rem;
            color: var(--text-soft);
            line-height: 1.3;
            background: #e8f1fa;
            border: 1px solid #c7dbee;
            border-radius: 14px;
            padding: 10px 12px;
        }

        .demo strong {
            color: var(--accent);
            font-weight: 700;
        }

        @media (max-width: 460px) {
            body { padding: 0; }
            .screen {
                min-height: 100dvh;
                border: 0;
                border-radius: 0;
                max-width: none;
            }
        }

        @media (max-width: 390px) {
            .hero { padding: 28px 16px 20px; }
            .title { font-size: 1.74rem; }
            .subtitle { font-size: 0.92rem; }
            .form-card { padding: 16px 14px 18px; }
            .logo { width: 224px; height: 72px; }
        }
    </style>
</head>
<body>
    <main class="screen">
        <section class="hero">
            <img src="{{ asset('logo.png') }}" alt="Logo Condomio" class="logo">

            <p class="subtitle">Accedi al pannello gestione condomini</p>
        </section>

        <form class="form-card" method="post" action="{{ route('login.store') }}">
            @csrf

            @if($errors->any())
                <div class="err">{{ $errors->first() }}</div>
            @endif

            <div class="field">
                <label class="label" for="email">Email</label>
                <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
            </div>

            <div class="field">
                <label class="label" for="password">Password</label>
                <input id="password" class="input" type="password" name="password" required autocomplete="current-password">
            </div>

            <button class="btn" type="submit">Accedi</button>

            <p class="demo">Demo <strong>admin_modifica</strong>: admin@voltmanager.it / admin123</p>
        </form>
    </main>
</body>
</html>


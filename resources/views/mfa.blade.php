<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación en dos pasos · Tienda en línea · infra22170172.online</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; background: radial-gradient(circle at 20% 20%, #1e3a8a 0%, #0f1f4d 45%, #0a1230 100%); color: #e2e8f0; padding: 24px; }
        .tarjeta { width: 100%; max-width: 400px; background: rgba(30, 58, 138, 0.35); border: 1px solid rgba(148, 163, 184, 0.25); border-radius: 20px; padding: 40px 32px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.45); }
        h1 { font-size: 24px; color: #fff; margin-bottom: 8px; }
        .sub { color: #94a3b8; font-size: 14px; margin-bottom: 24px; }
        label { display: block; font-size: 13px; color: #cbd5e1; margin-bottom: 6px; }
        input { width: 100%; padding: 12px 14px; border-radius: 10px; border: 1px solid rgba(148, 163, 184, 0.35); background: rgba(10, 18, 48, 0.6); color: #fff; font-size: 22px; letter-spacing: 8px; text-align: center; margin-bottom: 18px; outline: none; }
        input:focus { border-color: #22d3ee; box-shadow: 0 0 0 3px rgba(34, 211, 238, 0.25); }
        button { width: 100%; padding: 13px; border: none; border-radius: 10px; background: linear-gradient(90deg, #22d3ee, #6366f1); color: #fff; font-size: 15px; font-weight: 700; cursor: pointer; }
        .error { background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.5); color: #fecaca; padding: 10px 12px; border-radius: 10px; font-size: 14px; margin-bottom: 18px; }
        .pie { margin-top: 22px; text-align: center; font-size: 12px; color: #64748b; }
    </style>
</head>
<body>
    <main class="tarjeta">
        @include('partials.zona')
        <h1>Verificación en dos pasos</h1>
        <p class="sub">Escribe el código de 6 dígitos de tu app autenticadora.</p>

        @if (session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        <form method="POST" action="/mfa">
            @csrf
            <label for="codigo">Código</label>
            <input id="codigo" name="codigo" type="text" inputmode="numeric" pattern="[0-9 ]*" maxlength="7" autocomplete="one-time-code" required autofocus>
            <button type="submit">Verificar</button>
        </form>

        <p class="pie">Atendido por {{ gethostname() }}</p>
    </main>
</body>
</html>

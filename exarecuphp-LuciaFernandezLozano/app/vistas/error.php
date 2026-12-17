<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aviso en la búsqueda</title>
    <style>
        :root {
            --bg-body: #f0f4f8;
            --bg-card: #ffffff;
            --danger: #dc2626;
            --danger-bg: #fef2f2;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --primary: #0f4c81;
            --primary-hover: #0a355c;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .error-card {
            background-color: var(--bg-card);
            max-width: 460px;
            width: 100%;
            padding: 40px 32px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
            text-align: center;
            border-top: 5px solid var(--danger);
        }

        .icon-circle {
            width: 56px;
            height: 56px;
            background-color: var(--danger-bg);
            color: var(--danger);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px auto;
        }

        .error-card h2 {
            font-size: 1.35rem;
            margin-bottom: 12px;
            color: var(--text-main);
        }

        .error-message {
            background-color: var(--danger-bg);
            color: #991b1b;
            padding: 14px;
            border-radius: 8px;
            font-size: 0.95rem;
            margin-bottom: 28px;
            line-height: 1.5;
            font-weight: 500;
        }

        .btn-return {
            display: inline-block;
            width: 100%;
            padding: 13px;
            background-color: var(--primary);
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: background-color 0.2s;
        }

        .btn-return:hover {
            background-color: var(--primary-hover);
        }
    </style>
</head>
<body>

    <div class="error-card">
        <div class="icon-circle">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
        </div>

        <h2>No se pudo completar la consulta</h2>

        <div class="error-message">
            <p><?= htmlspecialchars($mensajeError) ?></p> <!--Mensaje de error de proreservas-->
        </div>

        <button class="btn-return" onclick="history.back()">← Volver al buscador</button>
    </div>

</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal de Reservas | Hoteles</title>
    <style>
        :root {
            --primary: #0f4c81;
            --primary-hover: #0a355c;
            --bg-body: #f0f4f8;
            --bg-card: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #cbd5e1;
            --promo-bg: #ecfdf5;
            --promo-border: #10b981;
            --promo-text: #065f46;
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

        .container {
            width: 100%;
            max-width: 480px;
        }

        .banner-promo {
            background-color: var(--promo-bg);
            border-left: 4px solid var(--promo-border);
            color: var(--promo-text);
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.92rem;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
            line-height: 1.4;
        }

        .card {
            background-color: var(--bg-card);
            padding: 36px 32px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(15, 76, 129, 0.08);
        }

        .card-header {
            margin-bottom: 28px;
            text-align: center;
        }

        .card-header h1 {
            font-size: 1.6rem;
            color: var(--primary);
            margin-bottom: 6px;
        }

        .card-header p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 0.88rem;
            font-habitacionesweight: 600;
            margin-bottom: 6px;
            color: var(--text-main);
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.2s, box-shadow 0.2s;
            background-color: #f8fafc;
        }

        input[type="text"]:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: var(--primary);
            background-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(15, 76, 129, 0.15);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background-color: var(--primary);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.1s;
            margin-top: 8px;
        }

        .btn-submit:hover {
            background-color: var(--primary-hover);
        }

        .btn-submit:active {
            transform: scale(0.99);
        }
    </style>
</head>
<body>

    <div class="container">
        
            <div class="banner-promo">
                <strong> Indicar promoción si cookie </strong>
            </div>
       

        <div class="card">
            <div class="card-header">
                <h1>Buscador de Hoteles</h1>
                <p>Encuentra el alojamiento ideal para tu próximo viaje</p>
            </div>

            <form action="app/buscarHotel.php" method="GET">
                <div class="form-group">
                    <label for="ciudad">Ciudad de destino</label>
                    <input type="text" id="ciudad" name="ciudad" required placeholder="Ej: Madrid, Barcelona, Bilbao...">
                </div>

                <div class="form-group">
                    <label for="habitaciones">Número de noches (1 - 10)</label>
                    <input type="number" id="habitaciones" name="habitaciones" value="1">
                </div>

                <div class="form-group">
                    <label for="promo">Código promocional <span style="font-weight: normal; color: var(--text-muted);">(Opcional)</span></label>
                    <input type="text" id="promo" name="promo" placeholder="Introduce tu cupón">
                </div>

                <button type="submit" class="btn-submit">Buscar Disponibilidad</button>
            </form>
        </div>
    </div>

</body>
</html>
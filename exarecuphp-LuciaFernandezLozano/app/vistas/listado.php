<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados en <?= htmlspecialchars(ucfirst(strtolower($ciudad))) ?></title>
    <style>
        :root {
            --primary: #0f4c81;
            --bg-body: #f0f4f8;
            --bg-card: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            padding: 40px 20px;
        }

        .wrapper {
            max-width: 1000px;
            margin: 0 auto;
        }

        .header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .header-bar h1 {
            font-size: 1.6rem;
            color: var(--primary);
        }

        .header-bar p {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-top: 4px;
        }

        .btn-back {
            display: inline-block;
            padding: 10px 18px;
            background-color: #ffffff;
            color: var(--primary);
            border: 1px solid var(--primary);
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .btn-back:hover {
            background-color: var(--primary);
            color: #ffffff;
        }

        .promo-applied {
            background-color: #fef3c7;
            border: 1px solid #f59e0b;
            color: #92400e;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.92rem;
            font-weight: 500;
        }

        .table-card {
            background-color: var(--bg-card);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        thead {
            background-color: var(--primary);
            color: #ffffff;
        }

        th {
            padding: 16px;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            font-weight: 600;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.95rem;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background-color: #f8fafc;
        }

        .code-pill {
            font-family: monospace;
            background-color: #f1f5f9;
            padding: 4px 8px;
            border-radius: 4px;
            color: #475569;
            font-size: 0.85rem;
        }

        .hotel-name {
            font-weight: 600;
            color: var(--text-main);
        }

        .text-right {
            text-align: right;
        }

        .price-total {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--primary);
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-success {
            background-color: #dcfce7;
            color: #166534;
        }

        .badge-warning {
            background-color: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>

<body>

    <?php foreach($hoteles as $hotel) : ?>
    <?php
    $codigo = $hotel->cod_hotel;
    $nombre = $hotel->$nombre;
    $categoria = $hotel->categoria;
    $precio_noche = $hotel->precio_noche;
    $libres = $hotel->habitaciones_libres;

    //Codigo promocional
    $total = $precioNoche * $habitaciones;
        if($aplicacionDescuento){
            $total *=0.90;
    }

    $estado = habitacionesDisponibles($libres);
    $claseBadge = ($libres < 5) ? 'badge-warinig' : 'badge-success';
    ?>
    <div class="wrapper">
        <div class="header-bar">
            <div>
                <h1>Hoteles en <?= htmlspecialchars(ucfirst(strtolower($ciudad))) ?></h1>
                <p>Mostrando disponibilidad para una estancia de para<strong>524 HABITACIONES</strong> (ordenados por
                    precio)</p>
            </div>
            <button class="btn-back" onclick="window.location.href='../'">← Nueva búsqueda </button>

        </div>


        <div class="promo-applied">
            <strong>Cupón DESCUENTO SI O NO?? </strong>
        </div>
       
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Alojamiento</th>
                        <th>Categoría</th>
                        <th class="text-right">Precio / habitacion</th>
                        <th class="text-right">Total Estancia</th>
                        <th>Disponibilidad</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="code-pill">HTL-XXXX</span></td>
                        <td class="hotel-name"><?= htmlspecialchars($nombre) ?>/td>
                        <td><?= mostrarCategoria($categoria) ?> </td>
                        <td class="text-right"><?= number_format($precioNoche, 2, ',', '.') ?>€</td>
                        <td class="text-right price-total"><?= number_format($total, 2, ',', '.') ?>€</td>
                        <td>
                            <span class="badge badge-success">
                                Disponible
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td><span class="code-pill">HTL-001</span></td>
                        <td class="hotel-name">Hotel SUPER MEGA LUX</td>
                        <td>⭐⭐⭐⭐⭐⭐⭐⭐</td>
                        <td class="text-right"><?= number_format($precioNoche, 2, ',', '.') ?>€<</td>
                        <td class="text-right price-total"><?= number_format($precioNoche, 2, ',', '.') ?>€<</td>
                        <td>
                            <span class="badge badge-warning" <?= $claseBadge ?>>
                                <?= htmlspecialchars($estado) ?>
                            </span>
                        </td>
                    </tr>
                    
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>
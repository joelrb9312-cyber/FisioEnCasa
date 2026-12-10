<?php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de servicios | FisioEnCasa</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f0fdfa;
            color: #334155;
        }

        header {
            background: #0f766e;
            color: white;
            padding: 25px 40px;
        }

        main {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
        }

        .tabla-container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        th {
            color: #0f766e;
        }

        a {
            color: #0f766e;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <header>
        <h2>FisioEnCasa | Administración</h2>
    </header>

    <main>
        <h1>Gestión de servicios</h1>
        <p>Consulta los servicios de fisioterapia registrados.</p>

        <div class="tabla-container">

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Servicio</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Duración</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($servicios as $servicio): ?>
                        <tr>
                            <td><?= htmlspecialchars((string) $servicio['id_servicio']) ?></td>
                            <td><?= htmlspecialchars($servicio['nombre']) ?></td>
                            <td><?= htmlspecialchars($servicio['descripcion'] ?? '') ?></td>
                            <td>S/ <?= htmlspecialchars($servicio['precio']) ?></td>
                            <td><?= htmlspecialchars((string) $servicio['duracion_minutos']) ?> min</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>

        </div>

        <p>
            <a href="/FisioEnCasa/public/dashboard">
                ← Volver al dashboard
            </a>
        </p>
    </main>

</body>
</html>
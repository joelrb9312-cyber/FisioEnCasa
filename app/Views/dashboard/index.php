<?php
$nombre = htmlspecialchars($usuario['nombre'], ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | FisioEnCasa</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f0fdfa;
            color: #334155;
        }

        header {
            background: #0f766e;
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        main {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .card h3 {
            color: #0f766e;
        }

        a, button {
            display: inline-block;
            background: #0f766e;
            color: white;
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
        }

        button:hover, a:hover {
            background: #115e59;
        }

        form {
            margin: 0;
        }

        @media (max-width: 600px) {
            header {
                padding: 20px;
                gap: 15px;
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

    <header>
        <h2>FisioEnCasa</h2>

        <form action="/FisioEnCasa/public/logout" method="POST">
            <button type="submit">Cerrar sesión</button>
        </form>
    </header>

    <main>

        <section class="welcome">
            <h1>¡Bienvenido, <?= $nombre ?>!</h1>
            <p>Panel de administración de FisioEnCasa.</p>
        </section>

        <section class="cards">

            <article class="card">
                <h3>Servicios</h3>
                <p>Consulta y administra los servicios de fisioterapia.</p>
                <a href="/FisioEnCasa/public/servicios">Gestionar servicios</a>
            </article>

            <article class="card">
                <h3>Pacientes</h3>
                <p>Consulta la información de los pacientes registrados.</p>
            </article>

            <article class="card">
                <h3>Reservas</h3>
                <p>Revisa las reservas de atención.</p>
            </article>

        </section>

    </main>

</body>
</html>
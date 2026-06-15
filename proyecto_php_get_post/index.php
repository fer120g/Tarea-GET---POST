<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto PHP - GET y POST</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f6fc;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #1e4f91;
            color: white;
            padding: 20px;
            text-align: center;
        }
        nav {
            background-color: #d9e8ff;
            padding: 15px;
            text-align: center;
        }
        nav a {
            margin: 0 15px;
            text-decoration: none;
            color: #1e4f91;
            font-weight: bold;
        }
        .contenedor {
            width: 80%;
            margin: 25px auto;
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        .mensaje {
            background-color: #eaf3ff;
            border-left: 5px solid #1e4f91;
            padding: 12px;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #1e4f91;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <header>
        <h1>Institución Educativa</h1>
        <p>Proyecto básico en PHP usando GET y POST</p>
    </header>

    <nav>
        <a href="index.php?seccion=Inicio">Inicio</a>
        <a href="index.php?seccion=Unidades">Unidades</a>
        <a href="index.php?seccion=Contacto">Contacto</a>
    </nav>

    <div class="contenedor">
        <h2>Método GET - Navegación</h2>
        <?php
        if (isset($_GET['seccion'])) {
            $seccion = $_GET['seccion'];
            echo "<div class='mensaje'>Se ha seleccionado la sección: <strong>" . htmlspecialchars($seccion) . "</strong></div>";
        } else {
            echo "<div class='mensaje'>Seleccione una sección del menú superior.</div>";
        }
        ?>

        <h2>Método POST - Formulario de contacto</h2>
        <form action="index.php" method="POST">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" placeholder="Ingrese su nombre">

            <label for="correo">Correo electrónico:</label>
            <input type="email" id="correo" name="correo" placeholder="Ingrese su correo electrónico">

            <button type="submit">Enviar</button>
        </form>

        <?php
        if (isset($_POST['nombre']) && isset($_POST['correo'])) {
            $nombre = $_POST['nombre'];
            $correo = $_POST['correo'];

            echo "<div class='mensaje'>";
            echo "<h3>Datos enviados por POST:</h3>";
            echo "Nombre: <strong>" . htmlspecialchars($nombre) . "</strong><br>";
            echo "Correo electrónico: <strong>" . htmlspecialchars($correo) . "</strong>";
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>

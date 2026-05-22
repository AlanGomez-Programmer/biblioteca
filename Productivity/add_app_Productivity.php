<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "biblioteca";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Comprobar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $link = $_POST['link'];
    $imagen = $_POST['imagen'];

    $sql = "INSERT INTO aplicaciones_productivity (nombre, link, imagen) VALUES ('$nombre', '$link', '$imagen')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<div class='notification success'>Aplicación guardada exitosamente.</div>";
    } else {
        echo "<div class='notification error'>Error: " . $sql . "<br>" . $conn->error . "</div>";
    }

    // Redirigir a la página principal después de agregar
    header("Location: show_apps_Productivity.php");
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Aplicación</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        h1 {
            font-size: 2rem;
            margin-bottom: 20px;
        }

        .container {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            max-width: 600px;
            width: 100%;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        label {
            font-weight: bold;
        }

        input[type="text"],
        input[type="url"] {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }

        input[type="submit"] {
            padding: 10px;
            background-color: #4CAF50;
            border: none;
            border-radius: 4px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }

        .notification {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 15px;
            text-align: center;
        }

        .notification.success {
            background-color: #dff0d8;
            color: #3c763d;
        }

        .notification.error {
            background-color: #f2dede;
            color: #a94442;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            color: #4CAF50;
            text-decoration: none;
            font-size: 16px;
            border: 1px solid #4CAF50;
            border-radius: 4px;
            padding: 10px;
            transition: background-color 0.3s, color 0.3s;
        }

        a:hover {
            background-color: #4CAF50;
            color: white;
        }

        .preview {
            margin-top: 20px;
            text-align: center;
        }

        .preview img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .preview p {
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Agregar Nueva Aplicación a Productivity</h1>
        <form action="add_app_Productivity.php" method="POST">
            <label for="nombre">Nombre de la aplicación:</label>
            <input type="text" id="nombre" name="nombre" required oninput="updatePreview()">

            <label for="link">Link de la aplicación:</label>
            <input type="url" id="link" name="link" required oninput="updatePreview()">

            <label for="imagen">URL de la imagen:</label>
            <input type="url" id="imagen" name="imagen" required oninput="updatePreview()">

            <input type="submit" value="Guardar">
        </form>

        <a href="show_apps_Productivity.php">Regresar a la biblioteca</a>

        <div class="preview">
            <img id="preview-image" src="" alt="Vista previa">
            <p id="preview-name">Nombre de la aplicación</p>
        </div>
    </div>

    <script>
        function updatePreview() {
            var nombre = document.getElementById('nombre').value;
            var link = document.getElementById('link').value;
            var imagen = document.getElementById('imagen').value;

            var previewName = document.getElementById('preview-name');
            var previewImage = document.getElementById('preview-image');

            previewName.textContent = nombre || 'Nombre de la aplicación';
            previewImage.src = imagen || '';
        }
    </script>
</body>
</html>

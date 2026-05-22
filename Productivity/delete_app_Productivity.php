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
    $id = $_POST['id'];

    $sql = "DELETE FROM aplicaciones_productivity WHERE id='$id'";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='notification success'>Aplicación eliminada exitosamente.</div>";
    } else {
        echo "<div class='notification error'>Error: " . $conn->error . "</div>";
    }

    // Redirigir a la página principal después de eliminar
    header("Location: show_apps_Productivity.php");
}

$sql = "SELECT * FROM aplicaciones_productivity";
$result = $conn->query($sql);
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Aplicación</title>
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

        select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }

        input[type="submit"] {
            padding: 10px;
            background-color: red;
            border: none;
            border-radius: 4px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: darkred;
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
    </style>
</head>
<body>
    <div class="container">
        <h1>Eliminar Aplicación</h1>
        <form action="delete_app_Productivity.php" method="POST">
            <label for="id">Selecciona la aplicación a eliminar:</label>
            <select name="id" id="id" required>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo '<option value="' . $row["id"] . '">' . $row["nombre"] . '</option>';
                    }
                } else {
                    echo "<option>No hay aplicaciones disponibles</option>";
                }
                ?>
            </select>
            <input type="submit" value="Eliminar Aplicación">
        </form>
        <a href="show_apps_Productivity.php">Regresar a la biblioteca</a>
    </div>
</body>
</html>

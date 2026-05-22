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

$sql = "SELECT * FROM aplicaciones_productivity";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="Icono_Universidad.png" type="image/x-icon">
    <title> Productivity </title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        h1 {
            font-size: 2.8rem;
            font-weight: bold;
            margin: 0;
            font-family: 'Mister Grape', cursive;
            color: #333;
            text-align: center;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background-color: #ffffff;
            box-shadow: 0 5px 12px rgba(0,0,0,0.1);
        }

        .menu-icon {
            font-size: 32px;
            cursor: pointer;
            color: #333;
        }

        .buttons {
            display: flex;
            gap: 12px;
        }

        .add-button, .delete-button {
            font-size: 20px;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 10px;
            text-align: center;
            transition: 0.3s;
        }

        .add-button {
            color: #4CAF50;
            border: 2px solid #4CAF50;
        }

        .add-button:hover {
            background-color: #4CAF50;
            color: white;
        }

        .delete-button {
            color: red;
            border: 2px solid red;
        }

        .delete-button:hover {
            background-color: red;
            color: white;
        }

        /* SECCIONES ESTILO BOTÓN */
        .secciones {
            display: flex;
            justify-content: left;
            gap: 12px;
            padding: 10px 20px;
            background-color: rgb(153, 153, 153);
        }

        .secciones a {
            text-decoration: none;
            color: white;
            font-weight: bold;
            font-size: 15px;
            padding: 8px 20px;
            border-radius: 18px;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .secciones a:hover {
            background-color: rgb(255, 255, 255);
            box-shadow: 0 2px 6px rgb(0, 0, 0);
            color: black;
        }

        .container {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
            text-align: center;
        }

        .app-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .app-item {
            width: 200px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 12px;
            background-color: #fff;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            transition: 0.3s ease;
            cursor: pointer;
        }

        .app-item:hover {
            box-shadow: 0 16px 32px rgba(0,0,0,0.3);
        }

        .app-item img {
            width: 120px;
            height: 120px;
            border-radius: 8px;
        }

        .app-item p {
            font-size: 16px;
            margin: 10px 0;
            font-weight: bold;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: -500px;
            width: 300px;
            height: 100%;
            background-color: #333;
            color: white;
            transition: left 0.3s ease;
            padding: 20px;
            z-index: 1000;
        }

        .sidebar.active {
            left: 0;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .sidebar a {
            display: block;
            padding: 10px 0;
            margin-bottom: 10px;
            color: white;
            text-decoration: none;
            background-color: #4CAF50;
            text-align: center;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .sidebar a:hover {
            background-color: #45a049;
        }

        .close-menu {
            font-size: 20px;
            color: white;
            cursor: pointer;
            text-align: center;
            margin-bottom: 20px;
            background-color: red;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <span class="menu-icon" onclick="toggleMenu()">☰</span>
        <h1>Productivity
        </h1>
        <div class="buttons">
            <a href="add_app_Productivity.php" class="add-button">+</a>
            <a href="delete_app_Productivity.php" class="delete-button">−</a>
        </div>
    </div>

    <!-- SECCIONES TIPO BOTÓN -->
    <div class="secciones">
        <a href="http://localhost/biblioteca/show_apps.php">Home</a>
        <a href="http://localhost/biblioteca/Univesidad/Show_apps_university.php">University</a>
        <a href="#">Personal</a>
        <a href="http://localhost/biblioteca/Applicaciones_Externas/Temporizador%20con%20todo%20list.html" blank >Temporizador</a>
    </div>

    <!-- Menú desplegable -->
    <div id="sidebar" class="sidebar">
        <span class="close-menu" onclick="toggleMenu()">&larr; Regresar</span>
        <h2>Opciones</h2>
        <a href="Como_funciona.php">Cómo funciona</a>
    </div>

    <div class="container">
        <div class="app-grid">
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<div class="app-item" onclick="window.open(\'' . $row["link"] . '\', \'_blank\');">';
                    echo '<img src="' . $row["imagen"] . '" alt="App Image">';
                    echo '<p>' . $row["nombre"] . '</p>';
                    echo '</div>';
                }
            } else {
                echo "No hay aplicaciones guardadas.";
            }
            $conn->close();
            ?>
        </div>
    </div>

    <script>
        function toggleMenu() {
            const sidebar = document.getElementById("sidebar");
            sidebar.classList.toggle("active");
        }
    </script>
</body>
</html>

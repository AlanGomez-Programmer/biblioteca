<?php
// Conectar a la base de datos
$servername = "localhost"; 
$username = "root";  // El usuario por defecto en XAMPP es 'root'
$password = "";  // Deja la contraseña en blanco si no la cambiaste
$dbname = "biblioteca_apps";

// Crear la conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Obtener los datos del formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $enlace = $_POST['enlace'];
    $imagen = $_POST['imagen'];

    // Insertar los datos en la base de datos
    $sql = "INSERT INTO aplicaciones_productivity (nombre, enlace, imagen) VALUES ('$nombre', '$enlace', '$imagen')";

    if ($conn->query($sql) === TRUE) {
        echo "Nueva aplicación agregada exitosamente";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>

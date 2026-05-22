<?php
    $host = 'localhost';
    $dbname = 'biblioteca_aplicaciones_productivity';
    $user = 'root'; // Usuario por defecto en XAMPP
    $pass = ''; // Contraseña por defecto en XAMPP, suele estar vacía

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        echo 'Error: ' . $e->getMessage();
    }
    ?>

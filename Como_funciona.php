<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manual de Usuario - Biblioteca de Aplicaciones</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        h1 {
            font-size: 3rem;
            font-weight: bold;
            color: #333;
            text-align: center;
            margin-top: 20px;
            margin-bottom: 10px;
            font-family: 'Mister Grape', sans-serif;
        }

        .container {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
            position: relative; /* Añadido para el posicionamiento del botón */
        }

        .section {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 20px;
        }

        .section h2 {
            font-size: 2rem;
            color: #4CAF50;
            margin-top: 0;
        }

        .section p {
            font-size: 1.2rem;
            color: #555;
        }

        .button {
            display: inline-block;
            padding: 10px 20px;
            font-size: 1.2rem;
            color: #fff;
            background-color: #4CAF50;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
            transition: background-color 0.3s;
        }

        .button:hover {
            background-color: #45a049;
        }

        .icon {
            font-size: 1.5rem;
            color: #4CAF50;
            margin-right: 10px;
        }

        .icon-red {
            color: red;
        }

        /* Estilos para el botón "Regresar a la Biblioteca" */
        .back-button {
            display: block;
            width: fit-content;
            margin: 20px auto;
            padding: 10px 20px;
            font-size: 1.2rem;
            color: #fff;
            background-color: #4CAF50;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
            transition: background-color 0.3s;
        }

        .back-button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Manual de Usuario - Biblioteca de Aplicaciones</h1>

        <div class="section">
            <h2><span class="icon">📋</span> Ver Aplicaciones</h2>
            <p>En la página principal, verás una cuadrícula con tarjetas de aplicaciones. Cada tarjeta muestra el nombre y la imagen de la aplicación.</p>
            <p><strong>Para abrir una aplicación:</strong> Haz clic en la tarjeta de la aplicación y se abrirá en una nueva ventana del navegador.</p>
        </div>

        <div class="section">
            <h2><span class="icon">➕</span> Agregar Aplicaciones</h2>
            <p>En la esquina superior derecha del encabezado, encontrarás un botón verde con el símbolo de suma (+).</p>
            <p><strong>Para agregar una nueva aplicación:</strong> Haz clic en el botón verde para ir a la página de agregar nuevas aplicaciones.</p>
            <a href="#" class="button">Agregar Nueva Aplicación</a>
        </div>

        <div class="section">
            <h2><span class="icon icon-red">➖</span> Eliminar Aplicaciones</h2>
            <p>En la esquina superior derecha, junto al botón de agregar, encontrarás un botón rojo con el símbolo de menos (−).</p>
            <p><strong>Para eliminar una aplicación:</strong> Haz clic en el botón rojo para ir a la página de eliminación de aplicaciones.</p>
            <a href="#" class="button" style="background-color: red;">Eliminar Aplicación</a>
        </div>

        <div class="section">
            <h2><span class="icon">☰</span> Menú Desplegable</h2>
            <p>En la esquina superior izquierda del encabezado, verás un ícono de menú (☰).</p>
            <p><strong>Para abrir el menú:</strong> Haz clic en el ícono del menú para desplegar el menú desde el lado izquierdo de la pantalla.</p>
            <p><strong>Opciones del Menú:</strong></p>
            <ul>
                <li><a href="#" class="button">Como funciona</a></li>
            </ul>
        </div>

        <div class="section">
            <h2><span class="icon">❌</span> Cerrar el Menú</h2>
            <p>Cuando el menú desplegable esté abierto, podrás cerrarlo haciendo clic en el botón de regresar (←) dentro del menú.</p>
        </div>
        
        <!-- Botón "Regresar a la Biblioteca" centrado en la parte inferior -->
        <a href="show_apps.php" class="back-button">Regresar a la Biblioteca</a>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pequeño Cesar</title>
    <link rel="stylesheet" href="../2dobloque-laboratorio/peque.css">
</head>
<body>
<!-- Div que contiene todo el formulario -->
    <div class="div-box">
<!-- La etiqueta form crea el formulario para el ingreso y recibo de datos -->
        <form id="formulario" action="pequeñocesar.php" method="POST">
<!-- La etiqueta label crea campos en el formulario -->
        <label>Nombre:</label><br>
<!-- Permite al usuario ingresar información -->
        <input id="nombre" type="text" name ="nombre"><br>

        <label>Apellido:</label><br>
        <input id="apellido" type="text" name="apellido"><br>

        <label>Email:</label><br>
        <input id="email" type="email" name="email"><br>

        <label>Contraseña:</label><br>
        <input id="password" type="password" name="password"><br><br>
        <!-- Botón que envia la información -->
        <input type="submit" value="Enviar información">

</form>
</div>

 <div class="caja2">
<!-- Etiqueta para abrir php -->
<form id="caja3">
<?php
// Verifica si el formulario fue enviado por el método post
if ($_SERVER["REQUEST_METHOD"] == "POST") {
// Obtiene los valores enviados por el formulario
   $nombre = $_POST['nombre'];
   $apellido = $_POST['apellido'];
   $email = $_POST['email'];
// Imprime los datos recibidos
   echo "<h2> Datos Recibidos:</h2>";
   echo "Nombre: " . $nombre . "<br>";
   echo "Apellido: " . $apellido . "<br>";
   echo "Email: " . $email . "<br>";
}
?>
<script src="pequeño.js"></script>
</div>
</body>
</html>
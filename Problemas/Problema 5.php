<!DOCTYPE html>
<html>
<head>
    <title>Problema 5</title>
    <link rel="stylesheet" href="../estilos.css">
</head>

<body>

<div class="navbar">
    <a href="../index.php">Inicio</a>
    <a href="Problema 1.php">Problema 1</a>
    <a href="Problema 2.php">Problema 2</a>
    <a href="Problema 3.php">Problema 3</a>
    <a href="Problema 4.php">Problema 4</a>
    <a href="Problema 5.php">Problema 5</a>
    <a href="Problema 6.php">Problema 6</a>
</div>

<div class="contenido">

<form method="post">
    Ingrese su nombre:
    <br>
    <input type="text" name="nombre" id="nombre">
    <br><br>

    Ingrese su Edad:
    <br>
    <input type="number" name="edad" id="edad">
    <br><br>

    <input type="submit" value="confirmar">
</form>

<?php

if (isset($_REQUEST['nombre']) && isset($_POST['edad'])) {

    $Nombre = trim($_REQUEST['nombre']);
    $Edad = trim($_POST["edad"]);

    $Nombre = filter_var($Nombre, FILTER_SANITIZE_SPECIAL_CHARS);
    $Edad = filter_var($Edad, FILTER_SANITIZE_NUMBER_INT);

    $Nombre = strtolower($Nombre);

    echo "El nombre es: ".$Nombre."<br>";

    if (is_numeric($Edad) && $Edad > 18) {
        echo "usted puede votar en las próximas elecciones 2028";
    } else {
        echo "Usted no es mayor de edad";
    }

} 

?>

</div>

</body>
</html>
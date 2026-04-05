<!DOCTYPE html>
<html>
<head>
    <title>Problema 1</title>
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

<h2>Circunferencia</h2>

<form method="post">
    Radio: <input type="number" name="radio" step="any" required>
    <input type="submit" value="Calcular">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["radio"])) {
    $radio = $_POST["radio"];
    $resultado = 2 * pi() * $radio;
    echo "<p>Resultado: $resultado</p>";
}
?>

</div>

</body>
</html>
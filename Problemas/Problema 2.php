<!DOCTYPE html>
<html>
<head>
    <title>Problema 2</title>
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

<h2>Pulgadas a Centímetros</h2>

<form method="post">
    Pulgadas: <input type="number" name="pulgadas" step="any" required>
    <input type="submit" value="Convertir">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["pulgadas"])) {
    $pulgadas = $_POST["pulgadas"];
    $resultado = $pulgadas * 2.54;
    echo "<p>Resultado: $resultado cm</p>";
}
?>

</div>

</body>
</html>
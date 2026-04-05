<!DOCTYPE html>
<html>
<head>
    <title>Problema 6</title>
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

<h2>Calculadora</h2>

<div class="calc-container">

    <form method="post">
        <input type="number" name="num1" step="any" placeholder="Número 1" required>
        <input type="number" name="num2" step="any" placeholder="Número 2" required>

        <div class="botones">
            <button type="submit" name="operacion" value="sumar">+ Sumar</button>
            <button type="submit" name="operacion" value="restar">- Restar</button>
            <button type="submit" name="operacion" value="multiplicar">x Multiplicar</button>
        </div>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["num1"]) && isset($_POST["num2"]) && isset($_POST["operacion"])) {

        $num1 = $_POST["num1"];
        $num2 = $_POST["num2"];
        $op = $_POST["operacion"];

        $resultado = 0;

        switch($op) {
            case "sumar":
                $resultado = $num1 + $num2;
                break;
            case "restar":
                $resultado = $num1 - $num2;
                break;
            case "multiplicar":
                $resultado = $num1 * $num2;
                break;
        }

        echo "<div class='resultado'>Resultado: $resultado</div>";
    }
    ?>

</div>

</div>

</body>
</html>
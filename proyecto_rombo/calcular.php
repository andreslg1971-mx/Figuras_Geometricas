<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $diagonal_mayor = $_POST["diagonal_mayor"];
    $diagonal_menor = $_POST["diagonal_menor"];
    $lado = $_POST["lado"];

    $area = ($diagonal_mayor * $diagonal_menor) / 2;
    $perimetro = 4 * $lado;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultados</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">
    <h2>Resultados del Cálculo</h2>

    <?php if(isset($diagonal_mayor)): ?>
        <p><strong>Diagonal mayor ingresada:</strong> <?php echo $diagonal_mayor; ?></p>
        <p><strong>Diagonal menor ingresada:</strong> <?php echo $diagonal_menor; ?></p>
        <p><strong>Lado ingresado:</strong> <?php echo $lado; ?></p>
        <p><strong>Área:</strong> <?php echo $area; ?></p>
        <p><strong>Perímetro:</strong> <?php echo $perimetro; ?></p>
    <?php else: ?>
        <p>No se recibió el valor de la diagonal mayor, menor o lado.</p>
    <?php endif; ?>

    <a href="index.html"><button>Volver</button></a>
</div>

</body>
</html>
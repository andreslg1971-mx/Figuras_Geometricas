<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $apotema = $_POST["apotema"];
    $lado = $_POST["lado"];

    $area = (5 * $lado * $apotema) / 2;
    $perimetro = 5 * $lado;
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

    <?php if(isset($apotema)): ?>
        <p><strong>Apotema ingresada:</strong> <?php echo $apotema; ?></p>
        <p><strong>Lado ingresado:</strong> <?php echo $lado; ?></p>
        <p><strong>Área:</strong> <?php echo $area; ?></p>
        <p><strong>Perímetro:</strong> <?php echo $perimetro; ?></p>
    <?php else: ?>
        <p>No se recibió el valor de la apotema o lado.</p>
    <?php endif; ?>

    <a href="index.html"><button>Volver</button></a>
</div>

</body>
</html>
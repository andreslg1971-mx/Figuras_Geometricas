<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $base = $_POST["base"];
    $altura = $_POST["altura"];
    $lado = $_POST["lado"];

    $area = $base * $altura;
    $perimetro = 2 * ($base + $lado);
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

    <?php if(isset($base)): ?>
        <p><strong>Base ingresada:</strong> <?php echo $base; ?></p>
        <p><strong>Altura ingresada:</strong> <?php echo $altura; ?></p>
        <p><strong>Lado adyacente a la base ingresado:</strong> <?php echo $lado; ?></p>
        <p><strong>Área:</strong> <?php echo $area; ?></p>
        <p><strong>Perímetro:</strong> <?php echo $perimetro; ?></p>
    <?php else: ?>
        <p>No se recibió el valor de la base, altura o lado.</p>
    <?php endif; ?>

    <a href="index.html"><button>Volver</button></a>
</div>

</body>
</html>
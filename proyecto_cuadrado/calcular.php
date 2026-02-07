<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lado = $_POST["lado"];

    $area = $lado * $lado;
    $perimetro = $lado * 4;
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

    <?php if(isset($lado)): ?>
        <p><strong>Lado ingresado:</strong> <?php echo $lado; ?></p>
        <p><strong>Área:</strong> <?php echo $area; ?></p>
        <p><strong>Perímetro:</strong> <?php echo $perimetro; ?></p>
    <?php else: ?>
        <p>No se recibió el valor del lado.</p>
    <?php endif; ?>

    <a href="index.html"><button>Volver</button></a>
</div>

</body>
</html>
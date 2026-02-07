<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $radio = $_POST["radio"];

    $area = pi() * $radio * $radio;
    $circunferencia = pi() * ($radio +  $radio);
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

    <?php if(isset($radio)): ?>
        <p><strong>Radio ingresada:</strong> <?php echo $radio; ?></p>
        <p><strong>Área:</strong> <?php echo $area; ?></p>
        <p><strong>Circunferencia:</strong> <?php echo $circunferencia; ?></p>
    <?php else: ?>
        <p>No se recibió el valor del radio.</p>
    <?php endif; ?>

    <a href="index.html"><button>Volver</button></a>
</div>

</body>
</html>
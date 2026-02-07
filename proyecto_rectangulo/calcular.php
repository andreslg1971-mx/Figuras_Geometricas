<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lado1 = $_POST["lado1"] ;
    $lado2 = $_POST["lado2"];

    $area = $lado1 * $lado2;
    $perimetro = $lado1 * 2 + $lado2 * 2;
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

    <?php if(isset($lado1) && isset ($lado2)): ?>
        <p><strong>Lado1 ingresado:</strong> <?php echo $lado1; ?></p>
        <p><strong>Lado2 ingresado:</strong> <?php echo $lado2; ?></p>
        <p><strong>Área:</strong> <?php echo $area; ?></p>
        <p><strong>Perímetro:</strong> <?php echo $perimetro; ?></p>
    <?php else: ?>
        <p>No se recibió el valor de los lados.</p>
    <?php endif; ?>

    <a href="index.html"><button>Volver</button></a>
</div>

</body>
</html>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $base_mayor = $_POST["base_mayor"];
    $base_menor = $_POST["base_menor"];
    $altura = $_POST["altura"];
    $lado_izquierdo = $_POST["lado_izquierdo"];
    $lado_derecho = $_POST["lado_derecho"];

    $area = (($base_mayor + $base_menor) * $altura) / 2;
    $perimetro = $base_mayor + $base_menor + $lado_izquierdo + $lado_derecho;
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

    <?php if(isset($base_mayor)): ?>
        <p><strong>Base mayor ingresada:</strong> <?php echo $base_mayor; ?></p>
        <p><strong>Base menor ingresada:</strong> <?php echo $base_menor; ?></p>
        <p><strong>Altura ingresada:</strong> <?php echo $altura; ?></p>
        <p><strong>Lado izquierdo ingresado:</strong> <?php echo $lado_izquierdo; ?></p>
        <p><strong>Lado derecho ingresado:</strong> <?php echo $lado_derecho; ?></p>
        <p><strong>Área:</strong> <?php echo $area; ?></p>
        <p><strong>Perímetro:</strong> <?php echo $perimetro; ?></p>
    <?php else: ?>
        <p>No se recibió el valor de la base o altura.</p>
    <?php endif; ?>

    <a href="index.html"><button>Volver</button></a>
</div>

</body>
</html>
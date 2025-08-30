<?php
$factura = [
    'nombre' => '',
    'Elementos'=> [],
    'cantidad' => 0,
    "total" => 0,
    "fecha" => "",
    "pagado" => false
];



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1> Tu factura</h1>
    <form action="">
        <input type="text" name="nombre" placeholder="Nombre">
        <input type="text" name="elemento" placeholder="Elemento">
        <input type="text" name="precio" placeholder="Precio">
        <input type="text" name="cantidad" placeholder="Cantidad">
        <input type="text" name="total" placeholder="Total">
        <button type="submit">Añadir elemento</button>
    </form>

</body>
</html>
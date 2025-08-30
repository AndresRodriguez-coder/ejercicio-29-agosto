<?php
$enteros = [1,2,3,4,5,6];
$nombres = ['Pepe', 'Juan', 'Carlos', 'David'];
$diccionario = [
    'id' => 1, 
    'nombre' => 'Pepe',
    'edad' => 18
];
//echo( $diccionario['nombre']. "   ");

$multiple = [
    [1, 2 , 3 , 4 ,5],
    [6, 7, 8, 9, 0]
];

//echo($multiple [0][1]. "   ");

$cantidad =count($enteros);
//echo ( $cantidad. "   ");
//echo (count($nombres). "   ");


$buscar = in_array("Juan",$nombres);
//echo $buscar, "   ";


//$nuevo = var_dump("Pedro", $nombres);
//echo $nuevo ;

//echo var_dump(array_key_exists("nombre", $diccionario));

//echo var_dump((isset($diccionario["nombre"])));

$consulta = array_keys($diccionario);
//echo $consulta;

$valores = array_values($diccionario);
//echo $valores;




?>
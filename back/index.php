<?php

define("PI", 3.1416);
echo PI;

$Nombre="Sergio";

$nombre="Edu";

echo $Nombre;
echo $nombre;


//Arrays
//Indexado
$frutas=["Pera", "Sandia", "Naranja"];

//Asociativo
$personas=["nombre" => "Juan", "edad"=> 10];


class Persona{
    public $nombre;
    public $edad;
}

$oNombre = new Persona();
$oNombre -> nombre = "Juan";
$oNombre -> edad=30;

//Muestra información detallada de la variable.
var_dump($oNombre);

echo $oNombre->nombre;
echo $oNombre->edad;

?>
<?php

/*
Define variables de distintos tipos: un entero, un flotante, una cadena y un
booleano. Luego imprime el valor y tipo de cada variable utilizando la función
var_dump().

○ Crea un array asociativo que contenga información de una persona (nombre,
edad, ciudad).

○ Define una constante llamada NOMBRE_CURSO con el valor "Programación
PHP" y muestra su valor en pantalla.

○ Crea una función que reciba un array de números y devuelva la suma de
todos sus elementos. Llámala con un array de ejemplo y muestra el
resultado.

○ Declara una variable con el valor null y utiliza la función is_null() para
verificar si la variable tiene valor null.
*/

$nombre="Carlos";
$apellido1="Basulto";
$apellido2="Pardo";
$edad=45;
$altura=1.70;
$soltero=false;

var_dump($nombre);

echo "</br></br>";
echo "</br></br>";
var_dump($nombre, $apellido1, $apellido2);
echo "</br></br>";
echo "</br></br>";
var_dump($edad);
echo "</br></br>";
echo "</br></br>";
var_dump($altura);
echo "</br></br>";
echo "</br></br>";
var_dump($soltero);

$aPersona=["nombre"=>"Carlos", "apellido1"=>"Basulto", "apellido2"=>"Pardo", "edad"=>45, "altura"=>1.70, "soltero"=>false];
var_dump($aPersona);

define("NOMBRE_CURSO", "Curso de PHP");
echo NOMBRE_CURSO;

$tipoNull=Null;
if(is_null($tipoNull)){
    echo "Es nulo";
}


$numero1=5;
$numero2=6;
$resultado=$numero1 + $numero2;
echo $resultado;


echo "</br></br>";

$x=5;
echo "</br></br>";
echo ++$x;
echo "</br></br>";
echo $x;
echo "</br></br>";
echo $x++;
echo "</br></br>";
echo $x;
echo "</br></br>";

?>


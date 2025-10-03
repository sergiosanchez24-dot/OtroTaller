document.getElementById("mensaje").innerText = "¡Hola Mundo desde JavaScript!";
document.getElementById("mensaje2").innerText = "¡Hola Mundo JavaScript!";
document.getElementById("mensaje3").innerText = "¡Hola Mundo";

const MiFecha = new Date();
document.getElementById("fecha").innerText = MiFecha.toLocaleDateString();

//Saludo();
//Despedida();

function Saludo()
{
    alert("buenas tardes");
}

function Despedida()
{
    alert("Hasta mañana");
}

var num1=56;
var num2 = 78;
var resultado = num1 * num2;

if(resultado > 150){
    document.getElementById("resultado").innerText = "El resultado es mayor que 150";
}else{
    document.getElementById("resultado").innerText = "El resultado es menor que 150";
}

document.getElementById("resultado").innerText = resultado;


const PI = 3.14;
let nombre="Sergio";
let apellido1 = "Sánchez";
let apellido2 = "Campos";

console.log(nombre);
console.log(apellido1);
console.log(apellido2);
console.log(PI);

let Edad= 15;






let frutas=["manzana", "pera", "melocotones", "sandia"];

milog(frutas[0]);
milog(frutas[2]);
milog(frutas[8]);

saludar(nombre,apellido1,apellido2);


document.writeln("Hola mundo");



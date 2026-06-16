<?php
include("conexion.php");

$nombre = $_POST["nombre"];
$correo = $_POST["correo"];
$telefono = $_POST["telefono"];
$direccion = $_POST["direccion"];
$edad = $_POST["edad"];

if (empty($nombre) || empty($correo)) {
    die("Campos obligatorios vacíos");
}

$sql = "INSERT INTO clientes(nombre, correo, telefono, direccion, edad)
VALUES ('$nombre', '$correo', '$telefono', '$direccion', '$edad')";

if (mysqli_query($conn, $sql)) {
    echo "Datos guardados en MySQL correctamente";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
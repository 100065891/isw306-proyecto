<?php
include("backend/conexion.php");

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$telefono = $_POST['telefono'];
$direccion = $_POST['direccion'];
$edad = $_POST['edad'];

$sql = "UPDATE clientes
SET nombre='$nombre',
correo='$correo',
telefono='$telefono',
direccion='$direccion',
edad='$edad'
WHERE id=$id";

if(mysqli_query($conn, $sql)){
    header("Location: clientes.php");
}else{
    echo "Error al actualizar";
}
?>
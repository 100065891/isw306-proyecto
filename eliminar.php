<?php
session_start();

if(!isset($_SESSION["usuario"])){
    header("Location: login.php");
    exit();
}

include("backend/conexion.php");

$id = $_GET['id'];

$sql = "DELETE FROM clientes WHERE id = $id";

if(mysqli_query($conn, $sql)){
    header("Location: clientes.php");
}else{
    echo "Error al eliminar";
}
?>
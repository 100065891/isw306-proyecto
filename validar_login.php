<?php
session_start();

$usuario = $_POST["usuario"];
$password = $_POST["password"];

if($usuario == "admin" && $password == "1234"){

    $_SESSION["usuario"] = $usuario;

    header("Location: index.html");

}else{

    echo "
    <script>
        alert('Usuario o contraseña incorrectos');
        window.location='login.php';
    </script>
    ";
}
?>
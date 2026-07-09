<?php
session_start();

if(!isset($_SESSION["usuario"])){
    header("Location: login.php");
    exit();
}

include("backend/conexion.php");

$id = $_GET['id'];

$sql = "SELECT * FROM clientes WHERE id = $id";

$resultado = mysqli_query($conn, $sql);

$cliente = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Cliente</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-warning">
            <h3>Editar Cliente</h3>
        </div>

        <div class="card-body">

            <form action="actualizar.php" method="POST">

                <input type="hidden"
                       name="id"
                       value="<?php echo $cliente['id']; ?>">

                <div class="mb-3">
                    <label>Nombre</label>
                    <input type="text"
                           name="nombre"
                           class="form-control"
                           value="<?php echo $cliente['nombre']; ?>">
                </div>

                <div class="mb-3">
                    <label>Correo</label>
                    <input type="email"
                           name="correo"
                           class="form-control"
                           value="<?php echo $cliente['correo']; ?>">
                </div>

                <div class="mb-3">
                    <label>Teléfono</label>
                    <input type="text"
                           name="telefono"
                           class="form-control"
                           value="<?php echo $cliente['telefono']; ?>">
                </div>

                <div class="mb-3">
                    <label>Dirección</label>
                    <input type="text"
                           name="direccion"
                           class="form-control"
                           value="<?php echo $cliente['direccion']; ?>">
                </div>

                <div class="mb-3">
                    <label>Edad</label>
                    <input type="number"
                           name="edad"
                           class="form-control"
                           value="<?php echo $cliente['edad']; ?>">
                </div>

                <button class="btn btn-success">
                    Actualizar
                </button>

                <a href="clientes.php"
                   class="btn btn-secondary">
                    Cancelar
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>
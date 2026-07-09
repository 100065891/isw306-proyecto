<?php
session_start();

if(!isset($_SESSION["usuario"])){
    header("Location: login.php");
    exit();
}

include("backend/conexion.php");

$sql = "SELECT * FROM clientes";
$resultado = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clientes Registrados</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.html">
            Sistema de Ventas
        </a>
    </div>
</nav>


<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h3>Clientes Registrados</h3>
        </div>

        <div class="card-body">

            <table class="table table-striped table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Teléfono</th>
                        <th>Dirección</th>
                        <th>Edad</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                <?php
                while($fila = mysqli_fetch_assoc($resultado)){
                ?>

                    <tr>
                        <td><?php echo $fila['id']; ?></td>
                        <td><?php echo $fila['nombre']; ?></td>
                        <td><?php echo $fila['correo']; ?></td>
                        <td><?php echo $fila['telefono']; ?></td>
                        <td><?php echo $fila['direccion']; ?></td>
                        <td><?php echo $fila['edad']; ?></td>
                        <td>
    <a href="editar.php?id=<?php echo $fila['id']; ?>"
       class="btn btn-warning btn-sm">
       Editar
    </a>

    <a href="eliminar.php?id=<?php echo $fila['id']; ?>"
       class="btn btn-danger btn-sm"
       onclick="return confirm('¿Deseas eliminar este cliente?')">
       Eliminar
    </a>
</td>
                    </tr>

                <?php
                }
                ?>

                </tbody>

            </table>

        </div>

    </div>

</div>
<a href="logout.php" class="btn btn-danger">
    Cerrar Sesión
</a>

</body>
</html>
<?php
session_start();

if(isset($_SESSION["usuario"])){
    header("Location: index.html");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container">

    <div class="row justify-content-center mt-5">

        <div class="col-md-4">

            <div class="card shadow">

                <div class="card-header bg-dark text-white text-center">
                    <h3>Iniciar Sesión</h3>
                </div>

                <div class="card-body">

                    <form action="validar_login.php" method="POST">

                        <div class="mb-3">
                            <label>Usuario</label>
                            <input
                                type="text"
                                name="usuario"
                                class="form-control"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Contraseña</label>
                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required>
                        </div>

                        <button class="btn btn-primary w-100">
                            Iniciar Sesión
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
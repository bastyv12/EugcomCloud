<?php
require('config.php');
session_start();
$errormsg = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificar si se proporcionó un correo electrónico y una contraseña
    if (isset($_POST['correo']) && isset($_POST['password'])) {
        
        $correo = $_POST['correo'];
        $password = $_POST['password'];

       
        $sql = "SELECT Correo, Estado FROM SiUsuarios WHERE Correo = '$correo' AND Clave = '$password'";

        // Ejecutar la consulta
        $result = $con->query($sql);

    
        if ($result->num_rows > 0) {
            $user = mysqli_fetch_array($result);
            if ($user['Estado'] == 1){
                if($user['Correo'] == 'admin@eugcom.cl'){
                    $_SESSION['correo'] = $correo;
                    header("Location: crear_usuarios.php"); 
                }else{
                    $_SESSION['correo'] = $correo;
                    header("Location: elegir_empresa.php");  
                }
                
            } else{
                $errormsg = "Usuario inactivo, contacte al administrador";
            } 
        } else {
            $errormsg = "Correo electrónico o contraseña incorrectos";
        }
    } else {
        $errormsg = "Debe ingresar un correo electrónico y una contraseña";
    }
}

// Cerrar la conexión a la base de datos
$con->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Login</title>

    <!-- Bootstrap core CSS -->
    <link href="css/bootstrap.css" rel="stylesheet">

    <style>
        /* fondo de prueba editar despues */
        body {
            background-image: url('img/eugcom_fondo-software1.jpg');
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
        }

        .login-form {
            width: 340px;
            margin: 50px auto;
            font-size: 15px;
        }

        .login-form form {
            margin-bottom: 15px;
            background: #fff;
            box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.3);
            padding: 30px;
            border: 1px solid #ddd;
        }

        .login-form h2 {
            color: #636363;
            margin: 0 0 15px;
            position: relative;
            text-align: center;
        }

        .login-form h2:before {
            left: 0;
        }

        .login-form h2:after {
            right: 0;
        }

        .login-form .hint-text {
            color: #999;
            margin-bottom: 30px;
            text-align: center;
        }

        .login-form a:hover {
            text-decoration: none;
        }

        .form-control,
        .btn {
            min-height: 38px;
            border-radius: 2px;
        }

        .btn {
            font-size: 15px;
            font-weight: bold;
        }
    </style>

</head>

<body>
    <div class="login-form">
        <form action="" method="POST" autocomplete="off">
            <h2 class="text-center">EugcomCloud</h2>
            <p class="hint-text">Inicio Sesion</p>
            <!-- Mostrar mensaje de error si existe -->
            <?php if (!empty($errormsg)) : ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $errormsg; ?>
                </div>
            <?php endif; ?>
            <div class="form-group">
                <input type="text" name="correo" class="form-control" placeholder="correo" required="required">
            </div>
            <div class="form-group">
                <input type="password" name="password" class="form-control" placeholder="Password" required="required">
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-success btn-block" style="border-radius:0%;">Iniciar Sesion</button>
            </div>
        </form>
    </div>
</body>

</html>

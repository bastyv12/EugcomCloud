<?php
// Inicia la sesión
session_start();
// Incluye el archivo de configuración con la conexión a la base de datos
require('config.php');

// Verifica si el correo electrónico del usuario está en la sesión
if (isset($_SESSION['correo'])) {
    $sess_email = $_SESSION['correo'];

    // Usuarios normales: obtener empresas y holdings asociados al usuario
    $sql = "SELECT se.* FROM SiEmpresa se 
    INNER JOIN SiUsuarioEmpresa sue ON sue.Codigo_Empresa = se.Codigo_Empresa 
    INNER JOIN SiUsuarios su ON su.Id_Usuario = sue.Id_Usuario 
    where su.Id_Usuario = (SELECT Id_Usuario FROM SiUsuarios WHERE Correo = '$sess_email')
    ORDER BY se.Id_Empresa ASC";


    // Ejecuta la consulta
    $result = $con->query($sql);
    //echo $sql;
    // Inicializa los arrays para holdings y empresas
    //$holdings = [];

    if ($result->num_rows == 0) {
        $error_message = "No se encontraron resultados para el usuario.";
    }

    // Procesar el formulario cuando se seleccione un holding y una empresa
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['emp_sel'])) {
        $selectedEmpresa = $_POST['emp_sel'];

        if($selectedEmpresa == ""){
            $error_message = "Por favor, seleccione una empresa.";
        }else{
            $sqlM = "SELECT Modulo FROM Permisos_Usuario WHERE Id_Usuario = (SELECT Id_Usuario FROM SiUsuarios WHERE Correo = '$sess_email')"; 
            $resultM = $con->query($sqlM);
            $Modulos = array();

            if ($resultM->num_rows > 0){
                while($row = $resultM->fetch_assoc()){
                    $Modulos[] = $row['Modulo'];
                }
            }
            $_SESSION['emp_sel'] = $selectedEmpresa;
            if(in_array('1',$Modulos)){
                // Redirigir a otra página después de seleccionar el holding y la empresa
                header("Location: index.php");
            }else if(in_array('2',$Modulos)){
                header("Location: indexcompras.php");
            }else if(in_array('3',$Modulos)){
                header("Location: recursos_humanos.php");      
            }
            exit(); 
        }
        
    }
} else {
    // Manejar el caso en que el correo electrónico del usuario no esté en la sesión
    $error_message = "El correo electrónico del usuario no está en la sesión.";
}

// Cierra la conexión a la base de datos
$con->close();
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empresas Asociadas</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .center {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        body {
            background-color: #275934; 
        }
        .custom-card {
            border: 2px solid #000000;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }
        .center-text {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="row justify-content-center align-items-center" style="height: 100vh;">
    <div class="col-md-8">
        <div class="card custom-card">
            <div class="card-body">
                <?php
                if (isset($error_message)) {
                    echo "<p class='alert alert-warning'>$error_message</p>";
                    echo "<a href='javascript:history.back()' class='btn btn-secondary btn-block'>Volver</a>";
                } else {
                    ?>
                    <h2 class="card-title center-text">Empresas Asociadas</h2>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="empresa">Selecciona una Empresa</label>
                            <select id="empresa" name="emp_sel" class="form-control">
                            <option value="">Selecciona una Empresa</option>
                            <?php 
                            while ($row = $result->fetch_assoc()) {
                                $id_empresa = $row['Id_Empresa'];
                                $razon_social = $row['Razon_Social'];
                                $rut_empresa = $row['Rut'];
                                // Eliminar cualquier caracter que no sea número
                                $rut_empresa = preg_replace('/[^0-9]/', '', $rut_empresa);
                                // Obtener los primeros dígitos (sin el dígito verificador)
                                $rut = substr($rut_empresa, 0, -1);
                                // Obtener el dígito verificador
                                $dv = substr($rut_empresa, -1);
                                // Formatear el RUT con puntos y guión
                                $formated_rut = number_format($rut, 0, '', '.') . '-' . $dv;
                                echo "<option value=\"$id_empresa\">$formated_rut $razon_social</option>";
                            }
                            ?>
                                <!-- Las opciones se llenarán dinámicamente con JavaScript -->
                            </select>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <a href="logout.php" class="btn btn-primary btn-block">Volver</a>
                            </div>
                            <div class="form-group col-md-6">
                                <button type="submit" class="btn btn-success btn-block">Seleccionar</button>
                            </div>
                            
                        </div>
                        
                    </form>
                    <?php
                }
                ?>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>

<?php
include("sessionCloud.php");
/* $pass = '<input type="number" hidden id="alerta" name="alerta" value="0">'; */
$text = "";
if (isset($_POST['cambiar_clave'])) {
    $pass_actual = $_POST["clave_actual"];
    $pass_nueva = $_POST["clave_nueva"];
    $pass_conf = $_POST["clave_conf"];
    $actual = $con->query("SELECT Clave FROM SiUsuarios WHERE Clave = '$pass_actual' AND Rut = '$rut_user'")->fetch_assoc();
    $update = "UPDATE SiUsuarios SET Clave = '$pass_nueva' WHERE Clave = '$pass_actual' AND Rut = '$rut_user'";


    if (is_null($actual)) {
        /* $pass = '<input type="number" hidden id="alerta" name="alerta"  value="1">'; */
        $text = "<div class='form-group row justify-content-center'>
        <label class='col-sm-4 col-form-label text-danger'><b>Clave actual Erronea</b></label>
        </div>
        ";
    } elseif ($pass_actual == $actual['Clave']) {
        if ($pass_nueva === $pass_conf) {
            if (mysqli_query($con, $update)) {
                $pass = '<input type="number" hidden id="alerta" name="alerta" value="4">';
                $text = "<div class='form-group row justify-content-center'>
                <label class='col-sm-4 col-form-label text-success'><b>Clave cambiada</b></label>
                </div>";
            } else {
                //Problema al intentar actualizar la clave
                $pass = '<input type="number" hidden id="alerta" name="alerta" value="3">';
            }
        } else {

            /* $pass = '<input type="number" hidden id="alerta" name="alerta"  value="2">'; */
            $text = "
            <div class='form-group row justify-content-center'>
            <label class='col-sm-5 col-form-label text-danger'><b>Claves nuevas no iguales</b></label>
            </div>";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Cambio de clave</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://unpkg.com/sweetalert/dist/sweetalert.min.js">
    </link>
    <!-- ChartJS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Bootstrap core CSS -->
    <link href="css/bootstrap.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/style.css" rel="stylesheet">

    <!-- Feather JS for Icons -->
    <script src="js/feather.min.js"></script>
    <style>
        .card a {
            color: #000;
            font-weight: 500;
        }

        .card a:hover {
            color: #28a745;
            text-decoration: dotted;
        }

        .try {
            font-size: 28px;
            color: white;
            padding: 15px 0px 5px 0px;
            background-color: green;
        }

        .navbar {
            background-color: green;
        }

        /* cambia el borde de las tarjetas con ingresos/Ventas */
        .card.text-center {
            border: 3px solid #ccc;
            padding: 5px;

            background-color: #f8f9fa;
            border-radius: 5px;
        }

        .card-title {
            font-size: 17.5px;
            margin-bottom: 1px;
            color: #333;
        }

        .card-text {
            font-size: 18px;
            font-weight: bold;
            color: #6c757d;
        }
    </style>

</head>

<body>

    <div class="d-flex" id="wrapper">

        <!-- Sidebar -->
        <div class="border-right" id="sidebar-wrapper">
            <div class="user">
                <img class="img img-fluid rounded-circle" src="<?= $jpg_emp = (file_exists('uploads/'.$_SESSION['rut_emp'].'.jpg')) ? 'uploads/'.$_SESSION['rut_emp'].'.jpg' : 'uploads/0.jpg'; ?>" width="100" alt="uploads\0.jpg">
                <p><?php echo $usercorreo ?></p>
                <p><?php echo  $_SESSION['Empresa'] ?></p>
                <p><?php echo $formatted_rut ?></p>
            </div>


            <!-- Boton collapse Ventas -->
            <?php if (in_array("1", $Modulos)) : ?>
                <button class="btn btn-success" type="button" data-toggle="collapse" data-target="#collapseventa" aria-expanded="false" aria-controls="collapseExample">
                    Ventas
                </button>
                <div class="collapse show" id="collapseventa">
                    <div class="list-group list-group-flush">
                        <a href="index.php" class="list-group-item list-group-item-action"><span data-feather="home"></span> Inicio Ventas</a>
                        <a href="expensereport.php" class="list-group-item list-group-item-action"><span data-feather="file-text"></span> Listado Ventas por Fecha</a>
                        <a href="impresion.php" class="list-group-item list-group-item-action"><span data-feather="printer"></span> Impresion Listado Ventas</a>
                    </div>
                </div>
                <hr>
            <?php endif; ?>
            <!-- Boton collapse compras -->
            <?php if (in_array('2', $Modulos)) : ?>
                <button class="btn btn-success" type="button" data-toggle="collapse" data-target="#collapsecompra" aria-expanded="false" aria-controls="collapseExample">
                    Compras
                </button>
                <div class="collapse show" id="collapsecompra">
                    <div class="list-group list-group-flush">
                        <a href="indexcompras.php" class="list-group-item list-group-item-action "><span data-feather="home"></span> Inicio Compras</a>
                        <a href="expensereportcompras.php" class="list-group-item list-group-item-action"><span data-feather="file-text"></span> Listado Compras por Fecha</a>
                        <a href="impresioncompras.php" class="list-group-item list-group-item-action"><span data-feather="printer"></span> Impresion Listado Compras</a>
                    </div>
                </div>
                <hr>
            <?php endif; ?>
            <!-- Boton collapse Inventario -->
            <?php if (in_array('4', $Modulos)) : ?>
                <button class="btn btn-success" type="button" data-toggle="collapse" data-target="#collapseInventario" aria-expanded="false" aria-controls="collapseExample">
                    Inventario
                </button>
                <div class="collapse show" id="collapseInventario">
                    <div class="list-group list-group-flush">
                        <a href="index_productos.php" class="list-group-item list-group-item-action"><span data-feather="file-text"></span> Productos</a>
                        <a href="listado_productos.php" class="list-group-item list-group-item-action"><span data-feather="file-text"></span> Listado Productos</a>
                        <a href="inventario.php" class="list-group-item list-group-item-action"><span data-feather="package"></span> Inventario</a>
                    </div>
                </div>
                <hr>
            <?php endif; ?>
            <!-- Boton collapse Recursos Humanos -->
            <?php if (in_array('3', $Modulos)) : ?>
                <button class="btn btn-success" type="button" data-toggle="collapse" data-target="#collapseRRHH" aria-expanded="false" aria-controls="collapseExample">
                    Recursos Humanos
                </button>
                <div class="collapse show" id="collapseRRHH">
                    <div class="list-group list-group-flush">
                        <a href="recursos_humanos.php" class="list-group-item list-group-item-action "><span data-feather="book-open"></span> Liquidaciones de sueldo</a>
                        <a href="solicitar_dias.php" class="list-group-item list-group-item-action"><span data-feather="calendar"></span> Solicitar Vacaciones</a>
                        <a href="permiso.php" class="list-group-item list-group-item-action"><span data-feather="file"></span> Solicitar Permiso</a>
                        <a href="solicitudes.php" class="list-group-item list-group-item-action"><span data-feather="file"></span> Mis Solicitudes</a>
                        <a href="calendario.php" class="list-group-item list-group-item-action"><span data-feather="calendar"></span> Calendario</a>
                    </div>
                </div>
                <hr>
            <?php endif; ?>
            <!-- Boton collapse configuraciones -->
            <button class="btn btn-success" type="button" data-toggle="collapse" data-target="#collapseconfig" aria-expanded="false" aria-controls="collapseExample">
                Configuraciones
            </button>
            <div class="collapse show" id="collapseconfig">
                <div class="list-group list-group-flush">
                    <a href="elegir_empresa.php" class="list-group-item list-group-item-action "><span data-feather="home"></span> Cambiar Empresa</a>
                    <!-- Href a opciones administrativas si es que el usuario tiene este rol y enlace cerrar sesion-->
                    <a href="cambio_clave.php" class="list-group-item list-group-item-action sidebar-active"><span data-feather="user"></span>Cambiar Clave de Acceso</a>
                    <a href="logout.php" class="list-group-item list-group-item-action "><span data-feather="power"></span> Cerrar Sesion</a>
                </div>
            </div>
        </div>
        <!-- /#sidebar-wrapper -->

        <!-- Page Content -->
        <div id="page-content-wrapper">

            <nav class="navbar navbar-expand-lg navbar-light border-bottom">


                <button class="toggler rounded" type="button" id="menu-toggle" aria-expanded="false">
                    <span data-feather="menu"></span>
                </button>
                <div class="col-md-11 text-center">
                    <h3 class="try">Cambio de clave</h3>
                </div>
            </nav>
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="container-fluid">
                        <div class="row justify-content-center">
                            <div class="col-md-6">
                                <form method="POST" action="">

                                    <div class="form-group row justify-content-center" style="padding-top: 25px;">
                                        <div class="col-md-7">
                                            <label for="clave_actual" class="col-form-label"><b>Clave Actual: </b></label>
                                            <input type="password" class="form-control col-sm-12" name="clave_actual" id="clave_actual" required>
                                        </div>
                                        <div class="col-md-7">
                                            <label for="clave_nueva" class="col-form-label"><b>Clave Nueva: </b></label>
                                            <input type="password" class="form-control col-sm-12" name="clave_nueva" id="clave_nueva" required>
                                        </div>
                                        <div class="col-md-7">
                                            <label for="clave_conf" class="col-form-label"><b>Confirmar Nueva Clave: </b></label>
                                            <input type="password" class="form-control col-sm-12" name="clave_conf" id="clave_conf" required>
                                        </div>
                                    </div>

                                    <?php echo $text; ?>
                                    <div class="form-group row justify-content-center">
                                        <div class="col-md-4 text-right">
                                            <button type="submit" class="btn btn-success" name="cambiar_clave" id="cambiar_clave">Cambiar Clave</button>
                                        </div>
                                        <div class="col-md-3 text-left">
                                            <button type="reset" class="btn btn-danger" name="cancelar">Limpiar</button>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /#page-content-wrapper -->

    </div>
    <!-- /#wrapper -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <!-- Bootstrap core JavaScript -->
    <script src="js/jquery.slim.min.js"></script>
    <script src="js/bootstrap.min.js"></script>

    <!-- Menu Toggle Script -->
    <script>
        $("#menu-toggle").click(function(e) {
            e.preventDefault();
            $("#wrapper").toggleClass("toggled");
        });
    </script>
    <script>
        feather.replace()

        /*  document.addEventListener('DOMContentLoaded', function() {
             alertaPass();
         })
         function alertaPass() {
             var idP = document.getElementById("alerta").value;
             switch (idP) {
                 case 1:
                     swal({
                         text: "Clave Actual Erronea.",
                         icon: "error"
                     });
                     break;
                 case 2:
                     swal({
                         text: "Claves Nuevas No iguales.",
                         icon: "error"
                     });
                     break;
                 case 3:
                     swal({
                         text: "Error al actualizar la clave, intente más tarde.",
                         icon: "error"
                     });
                     break;
                 case 4:
                     swal({
                         text: "Clave Cambiada Correctamente.",
                         icon: "success"
                     });
                     break;
                 default:
                     break;
             }
         } */
    </script>
</body>

</html>
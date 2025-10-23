<?php
include("sessionCloud.php");
$busqueda = 0;
date_default_timezone_set('Etc/GMT+4');
// Variables para el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $busqueda = 1;
    $id_usuario = $userid;
    $periodo = $_POST['periodo'];
    $dias_us = $_POST['d_habiles'];
    $dias_hab = $_POST['d_pendientes'];
    $dias_pend = $_POST['d_usados'];

    $horaD = $_POST['desde'];
    $horaH = $_POST['hasta'];

    $sql = "INSERT INTO Solicitudes (Tipo_Solicitud,Id_Usuario, Id_Empresa,Periodo, Fecha_Inicio, Fecha_Termino, Dias_Usados, Dias_Habiles, Dias_Pendientes,Fecha_Solicitud,Estado) 
    VALUES (2,'$id_usuario', '$id_empres','$periodo','$horaD','$horaH','$dias_us','$dias_hab','$dias_pend',sysdate(),0)";
    if (mysqli_query($con, $sql)) {
    }
}
$usuarios = $con->query("SELECT Id_Usuario , Rut, Nombre FROM SiUsuarios WHERE Id_Usuario = '$userid'");

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Meta tags y títulos -->

    <meta charset="ISO-8859-1">
    
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title> Solicitar Vacaciones </title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap core CSS -->
    <link href="css/bootstrap.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/style.css" rel="stylesheet">

    <!-- Feather JS para los iconos -->
    <script src="js/feather.min.js"></script>

    <!-- SweetAlert -->
    <link href="https://unpkg.com/sweetalert/dist/sweetalert.min.js">
    </link>

    <style>
        .try {
            font-size: 28px;
            color: white;
            padding: 15px 0px 5px 0px;
            background-color: green;
        }

        .navbar {
            background-color: green;
        }

        .table-responsive{
            scrollbar-width: none;
        }

        @media print {

            .form-group,
            button[type="button"] {
                display: none;
            }

            .border-right {
                display: none;
            }

            .TEXTITO {
                text-align: center;
                margin: 18px;
            }
        }
    </style>
</head>

<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div class="border-right" id="sidebar-wrapper">
            <div class="user">
                <img class="img img-fluid rounded-circle" src="<?= $jpg_emp = (file_exists('uploads/'.$_SESSION['rut_emp'].'.jpg')) ? 'uploads/'.$_SESSION['rut_emp'].'.jpg' : 'uploads/0.jpg'; ?>" width="100">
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
                        <a href="solicitar_dias.php" class="list-group-item list-group-item-action sidebar-active"><span data-feather="calendar"></span> Solicitar Vacaciones</a>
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
                    <a href="cambio_clave.php" class="list-group-item list-group-item-action "><span data-feather="user"></span>Cambiar Clave de Acceso</a>
                    <a href="logout.php" class="list-group-item list-group-item-action "><span data-feather="power"></span> Cerrar Sesion</a>
                </div>
            </div>
        </div>
        <!-- /#sidebar-wrapper -->
        <!-- Contenido de la página -->
        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light  border-bottom">
                <!-- Botón para mostrar/ocultar el sidebar -->
                <button class="toggler rounded" type="button" id="menu-toggle" aria-expanded="false">
                    <span data-feather="menu"></span>
                </button>
                <!-- Título de la página -->
                <div class="col-md-12 text-center">
                    <h3 class="try"> Solicitud de Vacaciones</h3>
                </div>
                <hr>
            </nav>

            <!-- Formulario de agregar usuario -->
            <div class="container-fluid">
                <?php if ($busqueda == 0) : ?>
                    <form action="" method="post" id="formulario">
                        <div class="card-body">
                            <!-- Campos del formulario -->

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="rutusuario" class="col-sm-12 col-form-label"><b>Rut</b></label>
                                    <input type="text" class="form-control" id="rutusuario" name="rutusuario" placeholder="Ej 12345678-9" readonly>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="nom_emp" class="col-sm-12 col-form-label"><b>Nombre Empleado</b></label>
                                    <input type="text" class="form-control" id="nom_emp" name="nom_emp" placeholder="Nombre Empleado" readonly>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="periodo" class="col-sm-12 col-form-label"><b>Periodo</b></label>
                                    <select id="periodo" name="periodo" class="form-control">
                                        <?php
                                        for ($i = (date('Y') - 2); $i <= (date('Y') + 2); $i++) {
                                            $ano = ($i == date('Y')) ? 'selected' : '';
                                            echo "
                                            <option value=\"$i\" $ano>$i</option>
                                            ";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class='form-group col-md-3'>
                                    <label for="desde" class="col-sm-12 col-form-label"><b>Desde</b></label>
                                    <input type="date" class="form-control" id="desde" name="desde" value="<?= date('Y-m-d') ?>">
                                </div>
                                <div class='form-group col-md-3'>
                                    <label for="hasta" class="col-sm-12 col-form-label"><b>Hasta</b></label>
                                    <input type="date" class="form-control" id="hasta" name="hasta" value="<?= date('Y-m-d') ?>">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-10">
                                    <div class="form-row">
                                        <div class='form-group col-md-4'>
                                            <label for="d_usados" class="col-sm-12 col-form-label"><b>Total Dias Usados</b></label>
                                            <input type="text" class="form-control" id="d_usados" name="d_usados" placeholder="Ingrese los dias">

                                        </div>
                                        <div class='form-group col-md-4'>
                                            <label for="d_habiles" class="col-sm-12 col-form-label"><b>Total Dias Habiles</b></label>
                                            <input type="text" class="form-control" id="d_habiles" name="d_habiles" placeholder="Ingrese los dias">
                                        </div>
                                        <div class='form-group col-md-4'>
                                            <label for="d_pendientes" class="col-sm-12 col-form-label"><b>Total Dias Pendientes</b></label>
                                            <input type="text" class="form-control" id="d_pendientes" name="d_pendientes" placeholder="Ingrese los dias">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Botón para agregar -->
                            <button type="button" class="btn btn-success" onclick="formulario()" name="add" id="add">Enviar Solicitud</button>

                        </div>
                    </form>
                <?php elseif ($busqueda == 1) : ?>
                    <div class="row m-3">
                        <div class="col-md-2">
                            <button type="button" class="btn btn-primary" onclick="back()">Volver</button>
                        </div>
                        <div class="col-md-6 text-end">
                            <h4 class="TEXTITO"><b>SOLICITUD DE VACACIONES</b></h4>
                        </div>

                    </div>

                    <div class="table-responsive text-left" id="tabla">
                        <table class="table table-hover table-bordered custom-table">
                            <thead>
                                <tr class="text-center">
                                    <th colspan="4"></th>
                                    <th colspan="2"><b>Fecha: <?= date('d-m-Y') ?></b></th>
                                </tr>
                                <tr class="text-center align-items-center">
                                    <th colspan="2" rowspan="4"><img src="uploads/eug_com.jpg"><br>INFORMATICA EUGCOM</th>
                                    <th colspan="4" rowspan="4">
                                        <h5><b>Formulario De Vacaciones</b></h5>
                                    </th>
                                </tr>
                                

                            </thead>
                            <thead>
                                <tr class="text-center">
                                    <th colspan="6"><b>EN CUMPLIMIENTO A LAS DISPOSICIONES LEGALES VIGENTES
                                            SE DEJA CONSTANCIA QUE A CONTAR DE LAS FECHAS QUE SE INDICAN,
                                            EL TRABAJOR:
                                        </b></th>
                                </tr>
                            </thead>
                            <thead>
                                <tr>
                                    <th colspan="5"><b>NOMBRE TRABAJADOR:<br><?= $_POST['nom_emp']; ?></b></th>
                                    <th style="width: 160px;">
                                        <b>RUT:<br><?= $rut_user; ?></b></h5>
                                    </th>
                                </tr>
                            </thead>
                            <thead>
                                <tr>
                                    <th><B>PERIODO: </B></th>
                                    <th colspan="5" id="periodo"><b><?= $_POST['periodo'] ?></b></th>
                                </tr>
                            </thead>
                            <thead>
                                <tr>
                                    <th colspan="3"><B>DESDE: <?php $date = new DateTime($_POST['desde']); echo $date->format('d-m-Y'); ?></B></th>
                                    <th colspan="3"><B>HASTA: <?php $date2 = new DateTime($_POST['hasta']); echo $date2->format('d-m-Y');?></B></th>
                                </tr>
                            </thead>
                            <thead>
                                <th colspan="2"><B>TOTAL DIAS USADOS: <?= $_POST['d_usados']; ?></B></th>
                                <th colspan="2"><B>TOTAL DIAS HABILES: <?= $_POST['d_habiles']; ?></B></th>
                                <th colspan="2"><B>TOTAL DIASPENDIENTES: <?= $_POST['d_pendientes']; ?></B></th>
                            </thead>
                            <thead>
                            <tr>
                                    <td colspan="6">
                                        <div class="row">
                                            <div class="col-5 text-center" style="margin-top: 100px;">
                                                <B>FIRMA SOLICITANTE</B>
                                                <br>
                                                <B>RUT</B>
                                            </div>
                                            <div class="col-6 text-center" style="margin-top: 100px;">
                                                <B><?= $name_empresa ?></B>
                                                <br>
                                                <B><?= $formatted_rut ?></B>
                                            </div>
                                        </div>

                                    </td>
                                </tr>
                            </thead>

                        </table>
                    </div>
                    <button type="button" class="btn btn-success m-3" id="imprimir" name="imprimir" onclick="imprimir()">imprimir Solicitud</button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/Chart.min.js"></script>
    <script src="js/popper.min.js"></script>
    <!-- Script para toggle del sidebar -->
    <script>
        $("#menu-toggle").click(function(e) {
            e.preventDefault();
            $("#wrapper").toggleClass("toggled");
        });
    </script>
    <!-- Reemplazo de iconos Feather -->
    <script>
        feather.replace();

        //Array Usuarios
        var usuario = [<?php
                        while ($row = mysqli_fetch_array($usuarios)) {
                            echo '{ "Id": "' . $row['Id_Usuario'] . '", "Rut": "' . $row['Rut'] . '", "Nombre" : "' . $row['Nombre'] . '"},';
                        } ?>];

        var user = document.getElementById('rutusuario');
        var nom_emp = document.getElementById('nom_emp');
        user.value = usuario[0].Rut;
        nom_emp.value = usuario[0].Nombre;

        //Funcion para agregar usuarios
        function formulario() {
            //Validaciones Dias
            var pass = true;

            if (pass) {
                swal({
                    title: "Solicitud Enviada",
                    icon: "success",
                    buttons: "Aceptar"
                }).then(() => {
                    var form = document.getElementById('formulario');
                    form.submit();
                });
            }
        }

        function imprimir() {
            window.print();
        }

        function back() {
            window.location.href = 'solicitar_dias.php';
        }
    </script>
</body>

</html>
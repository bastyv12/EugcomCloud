<?php
include("sessionCloud.php");
$busqueda = 0;
date_default_timezone_set('Etc/GMT+4');
// Variables para el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $busqueda = 1;
    $id_usuario = $userid;
    $cargo = $_POST['cargo'];
    $motivo = $_POST['motivo'];
    $horas_sol = $_POST['horas_solicitadas'];
    $observaciones = $_POST['obs'];

    $horaD = new DateTime($_POST['desde'] . ' ' . $_POST['desde_hora']);
    $horaH = new DateTime($_POST['hasta'] . ' ' . $_POST['hasta_hora']);
    $horaDFormat = $horaD->format('Y-m-d H:i');
    $horaHFormat = $horaH->format('Y-m-d H:i');

    $sql = "INSERT INTO Solicitudes (Tipo_Solicitud,Id_Usuario, Id_Empresa, Cargo, Motivo, Fecha_Inicio, Fecha_Termino, Horas_Solicitadas, Observaciones,Fecha_Solicitud,Estado) 
    VALUES (1,'$id_usuario', '$id_empres','$cargo','$motivo','$horaDFormat','$horaHFormat','$horas_sol','$observaciones',sysdate(),0)";
    if (mysqli_query($con, $sql)) {
    }
}

$usuarios = $con->query("SELECT Id_Usuario , Rut, Nombre FROM SiUsuarios 
WHERE Id_Usuario = '$userid' ");

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Meta tags y títulos -->

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title> Solicitar Permisos </title>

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

        .table-responsive {
            scrollbar-width: none;
        }

        /* Oculta los elementos del formulario al imprimir */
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

            .table-responsive {
                scrollbar-width: none;
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                border: 1px solid black;
                /* Asegura que la tabla tenga bordes visibles */
            }

            th,
            td {
                border: 1px solid black;
                /* Asegura que las celdas tengan bordes visibles */
                padding: 8px;
                text-align: center;
            }

            th {
                background-color: #f8f9fa;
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
                <p><?php echo $_SESSION['Empresa'] ?></p>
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
                        <a href="permiso.php" class="list-group-item list-group-item-action sidebar-active"><span data-feather="file"></span> Solicitar Permiso</a>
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
                    <h3 class="try"> Solicitar Permiso</h3>
                </div>
                <hr>
            </nav>

            <!-- Formulario de agregar usuario -->
            <div class="container-fluid">

                <?php if ($busqueda == 0) : ?>
                    <form action="" method="post" id="formulario">
                        <div class="card-body mt-2">
                            <!-- Campos del formulario -->

                            <div class="form-row">
                                <div class="form-group col-md-2">
                                    <label for="rutusuario" class="col-sm-12 col-form-label"><b>Rut</b></label>
                                    <input type="text" class="form-control" id="rutusuario" name="rutusuario" placeholder="Ej 12345678-9" readonly>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="nom_emp" class="col-sm-12 col-form-label"><b>Nombre Empleado</b></label>
                                    <input type="text" class="form-control" id="nom_emp" name="nom_emp" placeholder="Escriba su nombre" readonly>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="cargo" class="col-sm-12 col-form-label"><b>Cargo</b></label>
                                    <input type="text" class="form-control" id="cargo" name="cargo" required placeholder="Escriba su cargo">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="motivo" class="col-sm-12 col-form-label"><b>Motivo del permiso</b></label>
                                    <input type="text" class="form-control" id="motivo" name="motivo" required placeholder="Escriba el motivo del permiso">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <div class="form-row ">
                                        <div class='form-group col-md-2'>
                                            <label for="horas_solicitadas" class="col-sm-12 col-form-label"><b>Horas Solicitadas</b></label>
                                            <input type="time" onchange="fecha()" required class="form-control" id="horas_solicitadas" name="horas_solicitadas" value="00:00">
                                        </div>
                                        <div class='form-group col-md-3'>
                                            <label for="desde" class="col-sm-12 col-form-label"><b>Desde</b></label>
                                            <input type="date" class="form-control" id="desde" name="desde" value="<?= date('Y-m-d') ?>">
                                        </div>
                                        <div class='form-group col-md-1s'>
                                            <label for="desde_hora" class="col-sm-12 col-form-label"><b>Hora</b></label>
                                            <input type="time" onchange="fecha()" class="form-control" id="desde_hora" name="desde_hora" value="<?= date('H:i') ?>">
                                        </div>
                                        <div class='form-group col-md-3'>
                                            <label for="hasta" class="col-sm-12 col-form-label"><b>Hasta</b></label>
                                            <input type="date" onchange="fecha()" class="form-control" id="hasta" name="hasta" value="<?= date('Y-m-d') ?>">
                                        </div>
                                        <div class='form-group col-md-1s'>
                                            <label for="hasta_hora" class="col-sm-12 col-form-label"><b>Hora</b></label>
                                            <input type="time" class="form-control" id="hasta_hora" name="hasta_hora" value="<?= date('H:i') ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <label for="obs" class="col-sm-12 col-form-label"><b>Observaciones</b></label>
                                    <textarea class="form-control" id="obs" style="resize: none;" name="obs" rows="4" placeholder="Escriba aquí sus observaciones"></textarea>
                                </div>
                            </div>

                            <!-- Botón para agregar -->
                            <button type="button" class="btn btn-success" id="enviar" name="enviar" onclick="formulario()">Enviar Solicitud</button>
                        </div>
                    </form>
                <?php elseif ($busqueda == 1) : ?>
                    <div class="row m-3">
                        <div class="col-md-2">
                            <button type="button" class="btn btn-primary" onclick="back()">Volver</button>
                        </div>
                        <div class="col-md-6 text-end">
                            <h4 class="TEXTITO">SOLICITUD PERMISO</h4>
                        </div>

                    </div>

                    <div class="table-responsive text-center" id="tabla">
                        <table class="table table-hover table-bordered custom-table">
                            <thead>
                                <tr class="text-center">
                                    <th></th>
                                    <th>Fecha: <?= date('d-m-Y') ?></th>
                                </tr>
                                <tr class="text-center align-items-center">
                                    <th rowspan="4"><img src="uploads/<?= $_SESSION['rut_emp']?>.jpg"><br>INFORMATICA EUGCOM</th>
                                    <th rowspan="4">
                                        <h5><b>Formulario De Permisos</b></h5>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-left"><B>NOMBRE</B></td>
                                    <b>
                                        <td id="nombre" class="text-left"><?= $_POST['nom_emp']; ?></td>
                                    </b>
                                </tr>
                                <tr>
                                    <td class="text-left"><B>RUT</B></td>
                                    <b>
                                        <td id="rut" class="text-left"><?= $rut_user; ?></td>
                                    </b>
                                </tr>
                                <tr>
                                    <td class="text-left"><B>CARGO</B></td>
                                    <b>
                                        <td id="cargo" class="text-left"><?= $cargo ?></td>
                                    </b>
                                </tr>
                                <tr>
                                    <td class="text-left"><B>MOTIVO DEL PERMISO</B></td>
                                    <b>
                                        <td id="motivo" class="text-left"><?= $motivo ?></td>
                                    </b>
                                </tr>
                                <tr>
                                    <td class="text-left"><B>DESDE <?= $_POST['desde']; ?></B></td>
                                    <b>
                                        <td id="desde" class="text-left">HORA: <?= $_POST['desde_hora']; ?></td>
                                    </b>
                                </tr>
                                <tr>
                                    <td class="text-left"><B>HASTA <?= $_POST['hasta']; ?></B></td>
                                    <b>
                                        <td id="hasta" class="text-left">HORA: <?= $_POST['hasta_hora']; ?></td>
                                    </b>
                                </tr>
                                <tr>
                                    <td class="text-left"><B>TOTAL DE HORAS SOLICITADAS</B></td>
                                    <b>
                                        <td id="horas_sol" class="text-left"><?= $horas_sol ?></td>
                                    </b>
                                </tr>
                                <tr>
                                    <td class="text-left"><B>OBSERVACIONES</B></td>
                                    <b>
                                        <td id="obser" class="text-left"><?= $observaciones ?></td>
                                    </b>
                                </tr>
                                <tr>
                                    <td rowspan="4" colspan="2">
                                        <div class="row">
                                            <div class="col-5" style="margin-top: 100px;">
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
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-success m-3" name="imprimir" id="imprimir" onclick="imprimir()">Imprimir Solicitud</button>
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
                            echo '{ "Id": "' . $row['Id_Usuario'] . '", "Rut": "' . $row['Rut'] . '", "Nombre" : "' . $row['Nombre'] . '"}';
                        } ?>];
        var user = document.getElementById('rutusuario');
        user.value = usuario[0].Rut;
        var correo = document.getElementById('nom_emp');
        correo.value = usuario[0].Nombre;

        //Funcion para agregar usuarios
        function formulario() {
            //Validaciones Dias
            var pass = true;

            if (pass) {
                swal({
                    title: "Solicitud Enviada",
                    icon: "success",
                    buttons: "Confirmar"
                }).then(() => {
                    var form = document.getElementById('formulario');
                    form.submit();
                });
            }
        }

        function fecha(){
            console.log('entra 1');
            var dia_desde = document.getElementById('desde').value;
            var hora_desde = document.getElementById('desde_hora').valueAsDate.getTime();
            var dia_hasta = document.getElementById('hasta').value;
            var hora_hasta = document.getElementById('hasta_hora').valueAsDate;
            var horas_sol = document.getElementById('horas_solicitadas').valueAsDate.getTime();
            console.log(dia_desde+ ' - ' + dia_hasta);
            if(dia_desde != dia_hasta){
                console.log('entra if 1 ');
                
            }

            
            if(dia_desde == dia_hasta){
                console.log('entra if 2');
                
                var s = (hora_desde+ horas_sol);
    
                var ms = s % 1000;
                s = (s - ms) / 1000;
                var secs = s % 60;
                s = (s - secs) / 60;
                var mins = s % 60;
                var hrs = (s - mins) / 60;

                hrs = Math.floor(hrs);
                mins = Math.floor(mins);
                var hrsStr = ('0' + hrs).slice(-2); // Agrega cero a la izquierda si es necesario
                var minsStr = ('0' + mins).slice(-2); // Agrega cero a la izquierda si es necesario

                var txt = hrs + ':0' + mins;
                console.log(txt);
               document.getElementById('hasta_hora').value = txt;
            }
        }

        function imprimir() {
            window.print();
        }

        function back() {
            window.location.href = 'permiso.php';
        }
    </script>
</body>

</html>
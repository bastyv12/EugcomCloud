<?php
include("sessionCloud.php");
setlocale(LC_TIME, 'es_VE.UTF-8', 'esp');
$tipo_u = false;
$verPdf = "";
$noPdf = "";
$month = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    //Local
    //$ruta = 'C:/xampp/htdocs/EugcomCloud/Liquidaciones';
    //Server
    $ruta = 'D:/AppServ/www/EugcomCloud/Liquidaciones';
    $year = $_POST['anio'];
    $month = $_POST['mes'];
    $month = ($month < 10) ? '0' . $month : $month;


    $rutaPdf = $ruta . '/' . $_SESSION['rut_emp'] . '/' . $rut_user . '_' . $year . '_' . $month . '.pdf';
    if (file_exists($rutaPdf)) {
        $url = 'C:/xampp/htdocs/EugcomCloud/Liquidaciones' . '/' . $_SESSION['rut_emp'] . '/' . $rut_user . '_' . $year . '_' . $month . '.pdf'; // URL pública del archivo
        $pdf = file_get_contents($rutaPdf);
        $verPdf = '<embed src="data:application/pdf;base64,' . base64_encode($pdf) . '" width="100px" height="700px" type="application/pdf">';
    } else {
        $noPdf = "<div class='col-6 text-center mt-3'><h5><b>No se ha encontrado la Liquidacion<b></h5></div>";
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

    <title>Liquidaciones</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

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
                        <a href="recursos_humanos.php" class="list-group-item list-group-item-action sidebar-active"><span data-feather="book-open"></span> Liquidaciones de sueldo</a>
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
                    <a href="cambio_clave.php" class="list-group-item list-group-item-action "><span data-feather="user"></span>Cambiar Clave de Acceso</a>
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
                    <h3 class="try">Liquidaciones</h3>
                </div>
            </nav>
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="container-fluid">
                        <div class="row justify-content-center">
                            <div class="col-md-6">
                                <form method="POST" action="">
                                    <div class="form-group row justify-content-center" style="padding-top: 25px;">
                                        <div class="col-md-4">
                                            <label for="start_date" class="col-sm-12 col-form-label"><b>Fecha liquidacion</b></label>
                                        </div>
                                        <div class="col-md-5">
                                            <label for="mes" class="col-sm-6 col-form-label"><b>Mes</b></label>
                                            <select class="form-control col-sm-12" id="mes" name="mes">
                                                <?php
                                                $Meses = array(
                                                    'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                                                    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
                                                );

                                                for ($i = 1; $i <= 12; $i++) {
                                                    if ($month == $i) {
                                                        echo '<option value="' . $i . '"selected>' . $Meses[($i) - 1] . '</option>';
                                                    } else {
                                                        echo '<option value="' . $i . '">' . $Meses[($i) - 1] . '</option>';
                                                    }
                                                }



                                                ?>
                                            </select>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="anio" class="col-sm-6 col-form-label"><b>Año</b></label>
                                            <select class="form-control col-sm-12" id="anio" name="anio">
                                                <?php
                                                $ano = date('Y');

                                                for ($i = $ano; $i >= 2010; $i--) {

                                                    $select = ($i == $year) ? 'selected' : '';
                                                    echo '<option value="' . $i . '" ' . $select . '>' . $i . '</option>';
                                                }

                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row mt-4">
                                        <div class="col-md-6 text-right">
                                            <button type="submit" class="btn btn-lg btn-block btn-success" style="border-radius: 0%;">Buscar liquidacion</button>
                                        </div>
                                        <div class="col-md-6 text-right">
                                            <a href="recursos_humanos.php" class="btn btn-lg btn-block btn-primary" style="border-radius: 0%;">Limpiar busqueda</a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="container-fluid">
                        <div class="row justify-content-center">
                            <?php echo $noPdf ?>
                            <?php echo $verPdf ?>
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
    </script>
</body>

</html>
<?php
include("sessionCloud.php");
$startDate = date('Y-m-d');
$endDate = date('Y-m-d');
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los valores del formulario
    $startDate = $_POST['start_date'];
    $endDate = $_POST['end_date'];

    $query = "";
    $tableHeader = '';
    $periodDates = array();

    $query = "SELECT vc.Rut AS rut_cliente, vc.RazonSocial AS nom_cliente, vedv.Fecha_Emision AS period, stde.Codigo_Corto AS cod_corto , vedv.Numero_Documento AS num_doc, vedv.Total AS total
    , vedv.Abono AS Abono, vedv.Saldo AS Saldo
    FROM BoEncabezado_Recepcion vedv 
    INNER JOIN SiTipo_Documento stde ON vedv.Codigo_Tipo_Documento = stde.Codigo_Tipo_Documento
    LEFT JOIN VeClientes vc ON vedv.Rut_Cliente = vc.Rut
    WHERE vedv.Id_Empresa = '" . $_SESSION['id_emp'] . "'
    AND vedv.Fecha_Emision BETWEEN DATE('$startDate') AND DATE('$endDate')
    GROUP BY vedv.Numero_Documento
    ORDER BY period ASC";

    $tableHeader = 'Nombre Cliente';
    $periodDates = generateDateRange($startDate, $endDate);

    if ($query !== "") {
        $exp_fetched = mysqli_query($con, $query);
    }
}

function generateDateRange($startDate, $endDate)
{
    $dates = array();
    $currentDate = strtotime($startDate);

    while ($currentDate <= strtotime($endDate)) {
        $dates[] = date('Y-m-d', $currentDate);
        $currentDate = strtotime('+1 day', $currentDate);
    }

    return $dates;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <script src="js/Chart.min.js"></script>


    <title>Listado de Compras</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- Bootstrap core CSS -->
    <link href="css/bootstrap.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/style.css" rel="stylesheet">

    <!-- Feather JS for Icons -->
    <script src="js/feather.min.js"></script>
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

        .text-center {
            text-align: center;
        }

        .zoomable-image {
            transition: transform 0.3s ease;
            image-rendering: auto;
            max-width: 200px;
            /* Ajusta el tamaño máximo según tu diseño */
            max-height: 200px;
        }

        .zoomable-image:hover {
            transform: scale(2.0);
            z-index: 999;
        }

        .table-responsive {
            /* Estilos adicionales según sea necesario */
            max-width: 100%;
            /* Hace que el contenedor sea más ancho */
        }

        .custom-table {
            /* Estilos adicionales según sea necesario */
            width: 100%;
            /* Hace que la tabla ocupe el ancho completo del contenedor */
            max-width: none;
            /* Anula cualquier ancho máximo establecido */
        }


        /* Establece el color del borde de la tabla y las celdas a negro */
        table.table-bordered,
        table.table-bordered th,
        table.table-bordered td {
            border-color: black !important;
        }
    </style>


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
                        <a href="expensereportcompras.php" class="list-group-item list-group-item-action sidebar-active"><span data-feather="file-text"></span> Listado Compras por Fecha</a>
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
                    <a href="cambio_clave.php" class="list-group-item list-group-item-action "><span data-feather="user"></span>Cambiar Clave de Acceso</a>
                    <a href="logout.php" class="list-group-item list-group-item-action "><span data-feather="power"></span> Cerrar Sesion</a>
                </div>
            </div>
        </div>

        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light  border-bottom">
                <button class="toggler rounded" type="button" id="menu-toggle" aria-expanded="false">
                    <span data-feather="menu"></span>
                </button>
                <div class="col-md-11 text-center">
                    <h2 class="try">Listado Compras</h2>
                </div>
            </nav>
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <form method="POST" action="">
                            <div class="form-group row" style="padding-top: 25px;">
                                <label for="start_date" class="col-sm-6 col-form-label"><b>Fecha Inicio</b></label>
                                <div class="col-md-6">
                                    <input type="date" class="form-control col-sm-12" value="<?php echo $startDate; ?>" name="start_date" id="start_date" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="end_date" class="col-sm-6 col-form-label"><b>Fecha Termino</b></label>
                                <div class="col-md-6">
                                    <input type="date" class="form-control col-sm-12" value="<?php echo $endDate; ?>" name="end_date" id="end_date" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-6 text-right">
                                    <button type="submit" class="btn btn-lg btn-block btn-success" style="border-radius: 0%;">Generar Listado</button>
                                </div>
                                <div class="col-md-6 text-right">
                                    <a href="expensereport.php" class="btn btn-lg btn-block btn-primary" style="border-radius: 0%;">Limpiar Listado</a>
                                </div>
                            </div>
                    </div>
                    </form>


                    <!-- Mostrar el reporte generado aquí -->
                    <div class="card-body custom-card">

                    </div>
                </div>
                <div class="text-center"> <!-- Añadir esta clase para centrar la tabla -->
                    <?php
                    ini_set('display_errors', 0);
                    error_reporting(E_ALL & ~E_NOTICE);
                    setlocale(LC_TIME, 'es_ES.UTF-8');

                    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($exp_fetched)) {
                        echo '<h4 class="mt-4">Listado Generado</h4>';
                        echo '<p>Desde ';
                        echo date("d/m/Y", strtotime($startDate));
                        echo ' hasta ';
                        echo date("d/m/Y", strtotime($endDate));
                        echo '</p>';
                        echo '<div class="table-responsive">';
                        echo '<table class="table table-bordered mt-2">';
                        echo '<thead class="thead-light">';
                        echo '<tr>';
                        echo '<th>Rut Cliente</th>';
                        echo '<th>' . $tableHeader . '</th>';
                        echo '<th>Fecha</th>';
                        echo '<th>Tipo de Documento</th>';
                        echo '<th>Numero de Documento</th>';
                        echo '<th>Total</th>';
                        echo '<th>Abono</th>';
                        echo '<th>Saldo</th>';
                        echo '</tr>';
                        echo '</thead>';
                        echo '<tbody>';

                        $totalExpenses = 0;
                        $totalAbono = 0;
                        $totalSaldo = 0;
                        while ($row = mysqli_fetch_array($exp_fetched)) {
                            $rut_emp = $row['rut_cliente'];
                            $rut_emp = preg_replace('/[^0-9]/', '', $rut_emp);
                            // Obtener los primeros dígitos (sin el dígito verificador)
                            $rut = substr($rut_emp, 0, -1);
                            // Obtener el dígito verificador
                            $dv = substr($rut_emp, -1);
                            $rut_format =  number_format($rut, 0, '', '.') . '-' . $dv;
                            echo '<tr>';
                            echo '<td style="text-align: right;">' . $rut_format . '</td>';
                            echo '<td style="text-align: left;">' . $row['nom_cliente'] . '</td>';
                            echo '<td>' . date("d/m/Y", strtotime($row['period'])) . '</td>';
                            echo '<td style="text-align: left;">' . $row['cod_corto'] . ' </td>';
                            echo '<td style="text-right: right;">' . $row['num_doc'] . '</td>';
                            $totalExpenseFormatted = number_format($row['total'], 0, ',', '.');
                            echo '<td style="text-align: right;">$' . $totalExpenseFormatted . '</td>';
                            $abonoFormatted = number_format($row['Abono'], 0, ',', '.');
                            echo '<td style="text-align: right;">$' . $abonoFormatted . '</td>';
                            $saldoFormatted = number_format($row['Saldo'], 0, ',', '.');
                            echo '<td style="text-align: right;">$' . $saldoFormatted . '</td>';
                            $totalExpenses += $row['total'];
                            $totalAbono += $row['Abono'];
                            $totalSaldo += $row['Saldo'];

                            echo '</tr>';
                        }
                        echo '<tr>';
                        echo '<td colspan="5" style="text-align:right;"><b>Total :</b></td>';
                        echo '<td style="text-align: right;"><b>$' . number_format($totalExpenses, 0, ',', '.') . '</b></td>';
                        echo '<td style="text-align: right;"><b>$' . number_format($totalAbono, 0, ',', '.') . '</b></td>';
                        echo '<td style="text-align: right;"><b>$' . number_format($totalSaldo, 0, ',', '.') . '</b></td>';
                        echo '</tr>';


                        echo '</tbody>';
                        echo '</table>';
                        echo '</div>';
                    }
                    ?>

                </div>
            </div>
        </div>
    </div>
    </div>
    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="js/jquery.slim.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/Chart.min.js"></script>
    <script src="js/feather.min.js"></script>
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
    <script>
        $(function() {
            $("#start_date").datepicker();
            $("#end_date").datepicker();
        });
    </script>
</body>

</html>
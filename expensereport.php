<?php
include("sessionCloud.php");
$startDate = date('Y-m-d');
$endDate = date('Y-m-d');
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener y sanear los valores del formulario
    $startDate = isset($_POST['start_date']) ? mysqli_real_escape_string($con, $_POST['start_date']) : date('Y-m-d');
    $endDate = isset($_POST['end_date']) ? mysqli_real_escape_string($con, $_POST['end_date']) : date('Y-m-d');
    $tipoDocumento = isset($_POST['tipo_documento']) ? mysqli_real_escape_string($con, $_POST['tipo_documento']) : '';

    // Número de registros por página
    $registrosPorPagina = 50;
    $pagina = isset($_POST['pagina']) ? intval($_POST['pagina']) : 1;
    if ($pagina < 1) $pagina = 1;
    $offset = ($pagina - 1) * $registrosPorPagina;

    $query = "";
    $tableHeader = '';
    $periodDates = array();

    // Consulta para obtener el total de registros con los filtros
    $queryCount = "SELECT COUNT(DISTINCT vedv.Numero_Documento) as total FROM VeEncabezado_Doc_Venta vedv 
                   INNER JOIN SiTipo_Documento stde ON vedv.Codigo_Tipo_Documento = stde.Codigo_Tipo_Documento
                   INNER JOIN SiForma_Pago sfp ON vedv.Codigo_Forma_Pago = sfp.Codigo_Forma_Pago
                   INNER JOIN VeClientes vc ON vedv.Rut_Cliente = vc.Rut
                   WHERE vedv.Id_Empresa = '" . $_SESSION['id_emp'] . "'
                   AND vedv.Fecha_Emision BETWEEN DATE('" . $startDate . "') AND DATE('" . $endDate . "')";

    // Consulta principal
    $query = "SELECT vedv.Vendedor AS vendedor, vc.Rut AS rut_cliente, vc.RazonSocial AS nom_cliente, 
             vedv.Fecha_Emision AS period, vedv.Fecha_Vence AS venc, stde.Codigo_Corto AS cod_corto,
             vedv.Numero_Documento AS num_doc, sfp.Descripcion AS metod_pago, vedv.Neto AS Neto, 
             vedv.Total AS total, vedv.Abono AS Abono, vedv.Saldo AS Saldo,
             stde.Codigo_Tipo_Documento, stde.Descripcion AS tipo_doc_desc
             FROM VeEncabezado_Doc_Venta vedv 
             INNER JOIN SiTipo_Documento stde ON vedv.Codigo_Tipo_Documento = stde.Codigo_Tipo_Documento
             INNER JOIN SiForma_Pago sfp ON vedv.Codigo_Forma_Pago = sfp.Codigo_Forma_Pago
             INNER JOIN VeClientes vc ON vedv.Rut_Cliente = vc.Rut
             WHERE vedv.Id_Empresa = '" . $_SESSION['id_emp'] . "'
             AND vedv.Fecha_Emision BETWEEN DATE('" . $startDate . "') AND DATE('" . $endDate . "')";

    // Agregar filtros adicionales
    if (!empty($tipoDocumento)) {
        $query .= " AND vedv.Codigo_Tipo_Documento = '" . $tipoDocumento . "'";
        $queryCount .= " AND vedv.Codigo_Tipo_Documento = '" . $tipoDocumento . "'";
    }
    if (!empty($cliente)) {
        $query .= " AND vedv.Rut_Cliente = '" . $cliente . "'";
        $queryCount .= " AND vedv.Rut_Cliente = '" . $cliente . "'";
    }
    

    $query .= " GROUP BY vedv.Numero_Documento ORDER BY period ASC LIMIT " . $registrosPorPagina . " OFFSET " . $offset;

    // Obtener total de registros para la paginación
    $resultCount = mysqli_query($con, $queryCount);
    $rowCount = $resultCount ? mysqli_fetch_assoc($resultCount) : array('total' => 0);
    $totalRegistros = isset($rowCount['total']) ? intval($rowCount['total']) : 0;
    $totalPaginas = $totalRegistros > 0 ? ceil($totalRegistros / $registrosPorPagina) : 1;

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


    <title>Listado de Ventas</title>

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
                        <a href="expensereport.php" class="list-group-item list-group-item-action sidebar-active"><span data-feather="file-text"></span> Listado Ventas por Fecha</a>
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
                    <h2 class="try">Listado Ventas</h2>
                </div>
            </nav>
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <form method="POST" action="">
                            <div class="form-group row" style="padding-top: 25px;">
                                <label for="start_date" class="col-sm-4 col-form-label"><b>Fecha Inicio</b></label>
                                <div class="col-md-4">
                                    <input type="date" class="form-control col-sm-12" value="<?php echo $startDate; ?>" name="start_date" id="start_date" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="end_date" class="col-sm-4 col-form-label"><b>Fecha Termino</b></label>
                                <div class="col-md-4">
                                    <input type="date" class="form-control col-sm-12" value="<?php echo $endDate; ?>" name="end_date" id="end_date" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="tipo_documento" class="col-sm-4 col-form-label"><b>Tipo de Documento</b></label>
                                <div class="col-md-4">
                                    <select class="form-control col-sm-12" name="tipo_documento" id="tipo_documento">
                                        <option value="">Todos los tipos</option>
                                        <?php
                                        $query_tipos = "SELECT DISTINCT stde.Codigo_Tipo_Documento, stde.Codigo_Corto, stde.Descripcion 
                                                      FROM SiTipo_Documento stde
                                                      INNER JOIN VeEncabezado_Doc_Venta vedv ON stde.Codigo_Tipo_Documento = vedv.Codigo_Tipo_Documento
                                                      WHERE vedv.Id_Empresa = '" . $_SESSION['id_emp'] . "'
                                                      ORDER BY stde.Codigo_Corto";
                                        $result_tipos = mysqli_query($con, $query_tipos);
                                        while($tipo = mysqli_fetch_assoc($result_tipos)) {
                                            $selected = isset($_POST['tipo_documento']) && $_POST['tipo_documento'] == $tipo['Codigo_Tipo_Documento'] ? 'selected' : '';
                                            echo '<option value="' . $tipo['Codigo_Tipo_Documento'] . '" ' . $selected . '>' . 
                                                 $tipo['Codigo_Corto'] . ' - ' . $tipo['Descripcion'] . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                              <div class="form-group row">
                                <label for="rut_cliente" class="col-sm-4 col-form-label"><b>Rut</b></label>
                                <div class="col-md-4">
                                    <select class="form-control col-sm-12" name="rut_cliente" id="rut_cliente">
                                        <option value="">Todos</option>
                                        <?php
                                        $query_tipos = "SELECT DISTINCT stde.Numero_Documento, stde.Rut, stde.razonSocial  
                                                      FROM veclientes stde
                                                      INNER JOIN VeEncabezado_Doc_Venta vedv ON stde.Rut = vedv.Rut_Cliente
                                                      WHERE vedv.Id_Empresa = '" . $_SESSION['id_emp'] . "'
                                                      ORDER BY stde.Rut";
                                        $result_rut = mysqli_query($con, $query_rut);
                                        while($rut = mysqli_fetch_assoc($result_rut)) {
                                            $selected = isset($_POST['Rut_cliente']) && $_POST['rut_cliente'] == $tipo['rut'] ? 'selected' : '';
                                            echo '<option value="' . $tipo['rut_cliente'] . '" ' . $selected . '>' . 
                                                 $tipo[''] . ' - ' . $tipo['Descripcion'] . '</option>';
                                        }
                                        ?>
                                    </select>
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
                <div class="col-md-12 text-center"> <!-- Añadir esta clase para centrar la tabla -->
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
                        
                        // Mostrar información del tipo de documento seleccionado
                        if (!empty($tipoDocumento)) {
                            $query_tipo = "SELECT Codigo_Corto, Descripcion FROM SiTipo_Documento WHERE Codigo_Tipo_Documento = '$tipoDocumento'";
                            $result_tipo = mysqli_query($con, $query_tipo);
                            if ($tipo = mysqli_fetch_assoc($result_tipo)) {
                                echo '<p><strong>Tipo de Documento:</strong> ' . $tipo['Codigo_Corto'] . ' - ' . $tipo['Descripcion'] . '</p>';
                            }
                        } else {
                        // Mostrar informacion de rut seleccionado
                        
                    
                            echo '<p><strong>Tipo de Documento:</strong> Todos los tipos</p>';
                        }
                        echo '<div class="table-responsive">';
                        echo '<table class="table table-bordered mt-2">';
                        echo '<thead class="thead-light">';
                        echo '<tr>';
                        echo '<th>Vendedor</th>';
                        echo '<th>Rut Cliente</th>';
                        echo '<th>' . $tableHeader . '</th>';
                        echo '<th>Fecha Emision</th>';
                        echo '<th>Fecha Venc.</th>';
                        echo '<th>Tipo Doc.</th>';
                        echo '<th>Num Doc.</th>';
                        echo '<th>Metodo de Pago</th>';
                        echo '<th>Neto</th>';
                        echo '<th>Total</th>';
                        echo '<th>Abono</th>';
                        echo '<th>Saldo</th>';
                        echo '</tr>';
                        echo '</thead>';
                        echo '<tbody>';
                        $totalNeto = 0;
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
                            echo '<td>' . $row['vendedor'] . '</td>';
                            echo '<td style="text-align: right;">' . $rut_format . '</td>';
                            echo '<td style="text-align: left;">' . $row['nom_cliente'] . '</td>';
                            echo '<td>' . date("d/m/Y", strtotime($row['period'])) . '</td>';
                            echo '<td>' . date("d/m/Y", strtotime($row['venc'])) . '</td>';
                            echo '<td style="text-align: center;">' . $row['cod_corto'] . ' </td>';
                            echo '<td style="text-align: right;">' . $row['num_doc'] . '</td>';
                            echo '<td style="text-align: left;">' . $row['metod_pago'] . '</td>';
                            echo '<td style="text-align: right;">$' . number_format($row['Neto'], 0, ',', '.') . '</td>';
                            $totalExpenseFormatted = number_format($row['total'], 0, ',', '.');
                            echo '<td style="text-align: right;">$' . $totalExpenseFormatted . '</td>';
                            $abonoFormatted = number_format($row['Abono'], 0, ',', '.');
                            echo '<td style="text-align: right;">$' . $abonoFormatted . '</td>';
                            $saldoFormatted = number_format($row['Saldo'], 0, ',', '.');
                            echo '<td style="text-align: right;">$' . $saldoFormatted . '</td>';
                            $totalExpenses += $row['total'];
                            $totalAbono += $row['Abono'];
                            $totalSaldo += $row['Saldo'];
                            $totalNeto += $row['Neto'];
                            echo '</tr>';
                        }
                        echo '<tr>';
                        echo '<td colspan="8" style="text-align:right;"><b>Total :</b></td>';
                        echo '<td style="text-align: right;"><b>$' . number_format($totalNeto, 0, ',', '.') . '</b></td>';
                        echo '<td style="text-align: right;"><b>$' . number_format($totalExpenses, 0, ',', '.') . '</b></td>';
                        echo '<td style="text-align: right;"><b>$' . number_format($totalAbono, 0, ',', '.') . '</b></td>';
                        echo '<td style="text-align: right;"><b>$' . number_format($totalSaldo, 0, ',', '.') . '</b></td>';
                        echo '</tr>';


                        echo '</tbody>';
                        echo '</table>';
                        echo '</div>';

                        // Paginación
                        if ($totalPaginas > 1) {
                            echo '<div class="row justify-content-center mt-4">';
                            echo '<div class="col-auto">';
                            echo '<nav aria-label="Page navigation">';
                            echo '<ul class="pagination">';
                            
                            // Botón "Anterior"
                            $prevPage = $pagina - 1;
                            echo '<li class="page-item ' . ($pagina == 1 ? 'disabled' : '') . '">';
                            echo '<button type="submit" name="pagina" value="' . $prevPage . '" class="page-link">&laquo; Anterior</button>';
                            echo '</li>';
                            
                            // Números de página
                            for ($i = max(1, $pagina - 2); $i <= min($totalPaginas, $pagina + 2); $i++) {
                                echo '<li class="page-item ' . ($pagina == $i ? 'active' : '') . '">';
                                echo '<button type="submit" name="pagina" value="' . $i . '" class="page-link">' . $i . '</button>';
                                echo '</li>';
                            }
                            
                            // Botón "Siguiente"
                            $nextPage = $pagina + 1;
                            echo '<li class="page-item ' . ($pagina == $totalPaginas ? 'disabled' : '') . '">';
                            echo '<button type="submit" name="pagina" value="' . $nextPage . '" class="page-link">Siguiente &raquo;</button>';
                            echo '</li>';
                            
                            echo '</ul>';
                            echo '</nav>';
                            echo '</div>';
                            echo '</div>';
                        }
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
<?php
include("sessionCloud.php");

// Inicializar variables
$selectedSort = isset($_GET['sort']) ? $_GET['sort'] : 'none';
$startDate = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$endDate = isset($_GET['end_date']) ? $_GET['end_date'] : '';
$userfilt = isset($_GET['cod_descrp']) ? $_GET['cod_descrp'] : '';

// Definir la columna de ordenamiento
$sortColumn = '';
switch ($selectedSort) {
    case 'precio':
        $sortColumn = 'Precio DESC';
        break;
    case 'cantidad':
    default:
        $sortColumn = 'Cant DESC';
        break;
}

$orderByClause = $sortColumn ? "ORDER BY $sortColumn" : '';

// Construir la cláusula WHERE para el rango de fechas
$dateClause = '';
if (!empty($startDate) && !empty($endDate)) {
    $dateClause = "AND vd.Fecha_Emision BETWEEN '$startDate' AND '$endDate'";
} elseif (!empty($startDate)) {
    $dateClause = "AND vd.Fecha_Emision >= '$startDate'";
} elseif (!empty($endDate)) {
    $dateClause = "AND vd.Fecha_Emision <= '$endDate'";
}

// Construir la cláusula WHERE para el Codigo de Producto o Descripcion
$userClause = '';
if (!empty($userfilt)) {
    $userClause = "AND LOCATE('$userfilt',CONCAT(sp.Codigo_Producto,' ',sp.Descripcion))";
}

// Inicializar la variable para los resultados
$exp_fetched = null;
$error_message = '';

if (!empty($startDate) || !empty($endDate) || $selectedSort !== 'none') {
    $exp_fetched = mysqli_query($con, "SELECT sp.Codigo_Producto, sp.Descripcion, CONCAT(sp.Codigo_Producto,' ',sp.Descripcion), SUM(vdv.Cantidad) AS Cant, SUM(vdv.Precio_Bruto_Final) AS Precio
    FROM VeDetalle_Doc_Venta vdv 
    JOIN VeEncabezado_Doc_Venta vd ON vdv.Numero_Documento = vd.Numero_Documento
    JOIN SiProducto sp ON sp.Codigo_Producto = vdv.Codigo_Producto
    WHERE vdv.Id_Empresa = " . $_SESSION['id_emp'] . " $dateClause $userClause
    GROUP BY vdv.Codigo_Producto  $orderByClause");
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Listado Productos</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://unpkg.com/sweetalert/dist/sweetalert.min.js">
    </link>
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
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

        .table-responsive {
            display: block;
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            -ms-overflow-style: -ms-autohiding-scrollbar;
        }

        table.table-bordered,
        table.table-bordered th,
        table.table-bordered td {
            border-color: black !important;
        }

        #numero_cuenta {
            display: none;
        }

        #numero_cuenta.toggler #numero_cuenta {
            display: block;
        }

        #banco {
            display: none;
        }

        #banco.toggler #banco {
            display: block;
        }

        #banco {
            display: none;
        }

        #banco.toggler #banco {
            display: block;
        }

        #datos_bc {
            display: none;
        }

        #datos_bc.toggler #datos_bc {
            display: block;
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
                        <a href="listado_productos.php" class="list-group-item list-group-item-action sidebar-active"><span data-feather="file-text"></span> Listado Productos</a>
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
        <!-- /#sidebar-wrapper -->
        <!-- Page Content -->
        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light  border-bottom">
                <button class="toggler rounded" type="button" id="menu-toggle" aria-expanded="false">
                    <span data-feather="menu"></span>
                </button>
                <div class="col-md-11 text-center">
                    <h2 class="try">Listado Productos</h2>
                </div>
            </nav>
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-md-10">
                        <form method="GET" action="">
                            <!-- Formulario para seleccionar el usuario -->
                            <div class="form-group mt-3">
                                <label for="cod_descrp">Codigo o Nombre del Producto (Opcional): </label>
                                <input type="text" class="form-control col-sm-12" value="<?php echo $userfilt ? $userfilt : '' ?>" name="cod_descrp" id="cod_descrp" placeholder="Por ej: ABCD00001 o Producto 1">
                            </div>
                            <div class="form-group mt-3">
                                <label for="start_date">Fecha Inicio:</label>
                                <input type="date" class="form-control col-sm-12" value="<?php echo $startDate ? $startDate : date('Y-m-d'); ?>" name="start_date" id="start_date" required>
                            </div>
                            <div class="form-group mt-3">
                                <label for="end_date">Fecha Termino:</label>
                                <input type="date" class="form-control col-sm-12" value="<?php echo $endDate ? $endDate : date('Y-m-d'); ?>" name="end_date" id="end_date" required>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-6 text-right">
                                    <button type="submit" class="btn btn-lg btn-block btn-success" style="border-radius: 0%;">Buscar Producto</button>
                                </div>
                                <div class="col-md-6 text-right">
                                    <a href="listado_productos.php" class="btn btn-lg btn-block btn-primary" style="border-radius: 0%;">Limpiar Listado</a>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group mt-3">
                                <label for="sort">Ordenar por:</label>
                                <select class="form-control" id="sort" name="sort" onchange="this.form.submit()">
                                    <option value="cantidad" <?php if ($selectedSort === 'cantidad') echo 'selected'; ?>> Cantidad</option>
                                    <option value="precio" <?php if ($selectedSort === 'precio') echo 'selected'; ?>> Precio</option>
                                </select>
                            </div>
                    </div>
                    </form>
                    <br>
                    <div class="table-responsive">
                        <?php if ($exp_fetched && mysqli_num_rows($exp_fetched) > 0) { ?>
                            <table class="table table-hover table-bordered custom-table">
                                <thead>
                                    <tr class="text-center">
                                        <th>ID</th>
                                        <th>Codigo Producto</th>
                                        <th>Nombre Producto</th>
                                        <th><?php if ($selectedSort === 'cantidad') echo 'Cantidad Total Vendida';
                                            if ($selectedSort === 'precio') echo 'Ganancias Totales Obtenidas'; ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $count = 1;
                                    while ($row = mysqli_fetch_array($exp_fetched)) {
                                    ?>
                                        <tr>
                                            <td class="text-center"><?php echo $count; ?></td>
                                            <td class="text-right"><?php echo $row['Codigo_Producto']; ?></td>
                                            <td class="text-right"><?php echo $row['Descripcion']; ?></td>
                                            <td class="text-right"><?php if ($selectedSort === 'cantidad') echo $row['Cant'];
                                                                    if ($selectedSort === 'precio') echo '$' . number_format($row['Precio'], 0, ',', '.'); ?></td>
                                        <?php
                                        $count++;
                                    }
                                        ?>
                                </tbody>
                            </table>
                        <?php } else { ?>
                            <p class="text-center">Realiza una búsqueda para ver los productos.</p>
                        <?php } ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/Chart.min.js"></script>
    <!-- Menu Toggle Script -->
    <script>
        $("#menu-toggle").click(function(e) {
            e.preventDefault();
            $("#wrapper").toggleClass("toggled");
        });
        feather.replace()
    </script>
</body>

</html>
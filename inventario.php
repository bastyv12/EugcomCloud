<?php
include("sessionCloud.php");

// Inicializar variables
$userfilt = isset($_GET['cod_descrp']) ? $_GET['cod_descrp'] : '';
$bosel = isset($_GET['bodega']) ? $_GET['bodega'] : 'all';
$paginaActual = isset($_GET['pagina']) ? $paginaActual = $_GET['pagina'] : 1;
$selectedSort = isset($_GET['sort']) ? $_GET['sort'] : '';
$selectedStockSort = isset($_GET['stocksort']) ? $_GET['stocksort'] : '';
$familia = isset($_GET['familia']) ? $_GET['familia'] : '';
$ano = date('Y');

// Construir la cláusula WHERE para el Codigo de Producto o Descripcion
$userClause = '';
if (!empty($userfilt)) {
    $userClause = "AND LOCATE('$userfilt',CONCAT(sp.Codigo_Producto,' ',sp.Descripcion))";
}

$famClause = '';
if ($familia == "all") {
    $famClause = "";
} else if (!empty($familia)) {
    $famClause = "AND sp.Codigo_Familia = '$familia'";
}

$stockSortClause = '';
switch ($selectedStockSort) {
    case 'all':
        $stockSortClause = '';
        break;
    case '0':
        $stockSortClause = 'AND be.Stock <= 0';
        break;
    case 'mstockC':
        $stockSortClause = 'AND be.Stock < be.Stock_Critico';
        break;
    case 'igual':
        $stockSortClause = 'AND be.Stock = 0';
        break;
}

$sortClause = '';
switch ($selectedSort) {
    case 'descrp':
        $sortClause = "ORDER BY nom_pro ASC";
        break;
    case 'stock':
        $sortClause = "ORDER BY be.Stock ASC";
        break;
    case 'familia':
        $sortClause = "ORDER BY nom_fam ASC";
        break;
}

$bodClause = '';
if ($bosel == "all") {
    $bodClause = "";
} else if (!empty($bosel)) {
    $bodClause = "AND bb.Codigo_Bodega = '$bosel'";
}

// Inicializar la variable para los resultados
$exp_fetched = null;
$error_message = '';

if (isset($_GET['buscar'])) {

    //Paginacion
    $productosPagina = 22;
    $limit = $productosPagina;
    $offset = ($paginaActual - 1) * $productosPagina;
    $sent = mysqli_query($con, "SELECT be.Codigo_Producto, sp.Descripcion AS nom_pro, be.Stock, be.Stock_Critico, f.Descripcion AS nom_fam
    FROM BoExistencia be 
    JOIN BoBodega bb ON bb.Codigo_Bodega = be.Codigo_Bodega
    JOIN SiProducto sp ON sp.Codigo_Producto = be.Codigo_Producto
    JOIN SiFamilia f ON f.Codigo_Familia = sp.Codigo_Familia 
    WHERE be.Id_Empresa = " . $_SESSION['id_emp'] . " $bodClause $userClause $famClause $stockSortClause
    AND be.Ano_Proceso = '$ano'
    GROUP BY sp.Codigo_Producto
    $sortClause");
    $paginas = ceil(mysqli_num_rows($sent) / 22);

    $exp_fetched = mysqli_query($con, "SELECT be.Codigo_Producto, sp.Descripcion AS nom_pro, be.Stock, be.Stock_Critico, f.Descripcion AS nom_fam
    FROM BoExistencia be 
    JOIN BoBodega bb ON bb.Codigo_Bodega = be.Codigo_Bodega
    JOIN SiProducto sp ON sp.Codigo_Producto = be.Codigo_Producto
    JOIN SiFamilia f ON f.Codigo_Familia = sp.Codigo_Familia 
    WHERE be.Id_Empresa = " . $_SESSION['id_emp'] . " $bodClause $userClause $famClause $stockSortClause
    AND be.Ano_Proceso = '$ano'
    GROUP BY sp.Codigo_Producto
    $sortClause
    LIMIT $limit OFFSET $offset;");

    $data = mysqli_fetch_assoc($sent);
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Inventario</title>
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

        /* Oculta los elementos del formulario al imprimir */
        @media print {

            .form-group,
            button[type="submit"] {
                display: none;
            }

            .border-right {
                display: none;
            }

            .pagination {
                display: none;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            th,
            td {
                border: 1px solid #dee2e6;
                padding: 8px;
                text-align: left;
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
                        <a href="inventario.php" class="list-group-item list-group-item-action sidebar-active"><span data-feather="package"></span> Inventario</a>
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
                    <h2 class="try">Inventario</h2>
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
                                <label for="bodega">Bodega: </label>
                                <select class="form-control col-sm-12" name="bodega" id="bodega">
                                    <?php
                                    $boemp = $con->query("SELECT Codigo_Bodega ,Descripcion FROM BoBodega WHERE Id_Empresa = '" . $_SESSION['id_emp'] . "'");

                                    if (mysqli_num_rows($boemp) == 1) {
                                        while ($row = mysqli_fetch_array($boemp)) {
                                            $cod_bo = $row['Codigo_Bodega'];
                                            $desc_bo = $row['Descripcion'];
                                            echo '<option value="' . $cod_bo . '"> ' . $desc_bo . '</option>';
                                        }
                                    } else if (mysqli_num_rows($boemp) > 1) {
                                        echo '<option value="all">Todos</option>';
                                        while ($row = mysqli_fetch_array($boemp)) {
                                            $cod_bo = $row['Codigo_Bodega'];
                                            $desc_bo = $row['Descripcion'];
                                            $selbo = ($cod_bo == $bosel) ? 'selected ' : '';
                                            echo '<option value="' . $cod_bo . '" ' . $selbo . '> ' . $desc_bo . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group mt-3">
                                <label for="familia">Familia: </label>
                                <select class="form-control col-sm-12" name="familia" id="familia">
                                    <?php
                                    $faemp = $con->query("SELECT Codigo_Familia , Descripcion FROM SiFamilia WHERE Id_Empresa = '" . $_SESSION['id_emp'] . "'");
                                    echo '<option value="all">Todos</option>';
                                    while ($row = mysqli_fetch_array($faemp)) {
                                        $fam_cod = $row['Codigo_Familia'];
                                        $desc_fam = $row['Descripcion'];
                                        $selfam = ($fam_cod == $familia) ? 'selected' : '';
                                        echo '<option value="' . $fam_cod . '" ' . $selfam . '> ' . $desc_fam . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group mt-3">
                                <label for="stocksort">Stock:</label>
                                <select class="form-control" id="stocksort" name="stocksort">
                                    <option value="all" <?php if ($selectedStockSort === 'all') echo 'selected'; ?>>Todos</option>
                                    <option value="0" <?php if ($selectedStockSort === '0') echo 'selected'; ?>>Menor a cero</option>
                                    <option value="mstockC" <?php if ($selectedStockSort === 'mstockC') echo 'selected'; ?>>Menor a Stock Critico</option>
                                    <option value="igual" <?php if ($selectedStockSort === 'igual') echo 'selected'; ?>>Stock igual a 0</option>
                                </select>
                            </div>
                            <div class="form-group mt-3">
                                <label for="sort">Ordenar por:</label>
                                <select class="form-control" id="sort" name="sort">
                                    <option value="stock" <?php if ($selectedSort === 'stock') echo 'selected'; ?>>Stock</option>
                                    <option value="descrp" <?php if ($selectedSort === 'descrp') echo 'selected'; ?>>Nombre Producto</option>
                                    <option value="familia" <?php if ($selectedSort === 'familia') echo 'selected'; ?>>Familia</option>
                                </select>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-6 text-right">
                                    <button type="submit" name='buscar' class="btn btn-lg btn-block btn-success" style="border-radius: 0%;">Buscar Producto</button>
                                </div>
                                <div class="col-md-6 text-right">
                                    <a href="inventario.php" class="btn btn-lg btn-block btn-primary" style="border-radius: 0%;">Limpiar Listado</a>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-6 text-right">
                                    <button type="button" class="btn btn-lg btn-block btn-info" onclick="printTable()" style="border-radius: 0%;">Imprimir Listado</button>
                                </div>
                                <div class="col-md-6 text-right">
                                    <button type="button" class="btn btn-lg btn-block btn-info" onclick="excelTable()" style="border-radius: 0%;">Exportar Excel</button>
                                </div>
                            </div>
                            <hr>

                    </div>
                    </form>
                    <br>
                    <?php if ($exp_fetched && mysqli_num_rows($exp_fetched) > 0) { ?>
                        <h4 class="text-center"><b>Pagina <?= '' . $paginaActual . ' de ' . $paginas . ''; ?></b></h4>
                        <div class="table-responsive">
                            <table id="tablePro" class="table table-hover table-bordered custom-table">
                                <thead>
                                    <tr class="text-center">
                                        <th>Codigo Producto</th>
                                        <th>Nombre Producto</th>
                                        <th>Familia</th>
                                        <th>Stock</th>
                                        <th>Stock Critico</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while ($producto = mysqli_fetch_assoc($exp_fetched)) {
                                    ?>
                                        <tr>
                                            <td class="text-right"><?php echo $producto['Codigo_Producto']; ?></td>
                                            <td class="text-left"><?php echo $producto['nom_pro']; ?></td>
                                            <td class="text-left"><?php echo $producto['nom_fam']; ?></td>
                                            <td class="text-right"><?php echo $producto['Stock']; ?></td>
                                            <td class="text-right"><?php echo $producto['Stock_Critico']; ?></td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                            <div class="row mt-2 justify-content-center">
                                <div class="col-md-4 d-flex justify-content-center">
                                    <ul class="pagination">
                                        <?php if ($paginaActual > 1) { ?>
                                            <li class="page-link">
                                                <a href="./inventario.php?cod_descrp=<?= $userfilt ?>&bodega=<?= $bosel ?>&familia=<?= $familia ?>&stocksort=<?= $selectedStockSort ?>&sort=<?= $sortClause ?>&buscar=&pagina=<?php echo $paginaActual - 1 ?>">
                                                    <span aria-hidden="true">&laquo;</span>
                                                </a>
                                            </li>
                                        <?php } ?>

                                        <?php
                                        // Mostrar la primera página
                                        if ($paginaActual > 3) { // Mostrar "..." si hay más de 3 páginas antes de la actual
                                        ?>
                                            <li class="page-link">
                                                <a href="./inventario.php?cod_descrp=<?= $userfilt ?>&bodega=<?= $bosel ?>&familia=<?= $familia ?>&stocksort=<?= $selectedStockSort ?>&sort=<?= $sortClause ?>&buscar=&pagina=1">1</a>
                                            </li>
                                            <li class="page-link"><a href="">...</a></li>
                                            <?php
                                        }

                                        // Mostrar páginas alrededor de la actual
                                        for ($x = max(1, $paginaActual - 2); $x <= min($paginaActual + 2, $paginas); $x++) {
                                            if ($x >= 1 && $x <= $paginas) { // Evitar mostrar 1 y última página aquí
                                            ?>
                                                <li class="<?php if ($x == intval($pagina)) echo "active" ?> page-link">
                                                    <a href="./inventario.php?cod_descrp=<?= $userfilt ?>&bodega=<?= $bosel ?>&familia=<?= $familia ?>&stocksort=<?= $selectedStockSort ?>&sort=<?= $sortClause ?>&buscar=&pagina=<?php echo $x ?>">
                                                        <?php echo $x ?></a>
                                                </li>
                                            <?php
                                            }
                                        }

                                        // Mostrar la última página
                                        if ($paginaActual < $paginas - 2) { // Mostrar "..." si hay más de 2 páginas después de la actual
                                            ?>
                                            <li class="page-link"><a href="">...</a></li>
                                            <li class="page-link">
                                                <a href="./inventario.php?cod_descrp=<?= $userfilt ?>&bodega=<?= $bosel ?>&familia=<?= $familia ?>&stocksort=<?= $selectedStockSort ?>&sort=<?= $sortClause ?>&buscar=&pagina=<?php echo $paginas ?>">
                                                    <?php echo $paginas ?></a>
                                            </li>
                                        <?php
                                        }
                                        ?>

                                        <?php if ($paginaActual < $paginas) { ?>
                                            <li class="page-link">
                                                <a href="./inventario.php?cod_descrp=<?= $userfilt ?>&bodega=<?= $bosel ?>&familia=<?= $familia ?>&stocksort=<?= $selectedStockSort ?>&sort=<?= $sortClause ?>&buscar=&pagina=<?php echo $paginaActual + 1 ?>">
                                                    <span aria-hidden="true">&raquo;</span>
                                                </a>
                                            </li>
                                        <?php } ?>
                                    </ul>

                                </div>
                            </div>
                        <?php } else { ?>
                            <p class="text-center">Realiza una búsqueda para ver el stock de los productos.</p>
                        <?php } ?>
                        </div>

                </div>
            </div>
        </div>
    </div>
    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.4.0/exceljs.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.0/FileSaver.min.js"></script>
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
    <script>
        function excelTable() {
            const date = new Date();
            //Crear el excel
            const workbook = new ExcelJS.Workbook();
            //Crear la hoja dentro del archivo excel
            const worksheet = workbook.addWorksheet('Stock Productos');

            //Pasar Array de la consulta a JS
            const dataExcel = [];
            <?php
            mysqli_data_seek($sent, 0);
            while ($row = mysqli_fetch_assoc($sent)) {
                echo 'dataExcel.push({"Codigo_Producto":"' . $row['Codigo_Producto'] . '","Nombre_Producto" : "' . $row['nom_pro'] . '", "Familia": "' . $row['nom_fam'] . '", "Stock" : "' . $row['Stock'] . '", "Stock_Critico" : "' . $row['Stock_Critico'] . '"});';
            } ?>

            //Crea las columnas en el excel
            worksheet.columns = [{
                    header: 'Codigo Producto',
                    key: 'codP',
                    width: 16
                },
                {
                    header: 'Nombre Producto',
                    key: 'nomP',
                    width: 40
                },
                {
                    header: 'Familia',
                    key: 'fam',
                    width: 14
                },
                {
                    header: 'Stock',
                    key: 'stock',
                    width: 8
                },
                {
                    header: 'Stock Critico',
                    key: 'stockC',
                    width: 12
                }
            ];


            // Agregar filas de datos
            console.log(dataExcel);
            dataExcel.forEach(function(row) {
                worksheet.addRow({
                    "codP": row.Codigo_Producto,
                    "nomP": row.Nombre_Producto,
                    "fam": row.Familia,
                    "stock": row.Stock,
                    "stockC": row.Stock_Critico
                });
            });


            //Descargar el excel
            workbook.xlsx.writeBuffer().then(function(buffer) {
                var blob = new Blob([buffer], {
                    type: 'application/octet-stream'
                });
                saveAs(blob, 'Excel_Stock_Productos_' + date.toLocaleDateString() + '.xlsx');
            });
        }
    </script>
    <script>
        function printTable() {
            window.print();
        }
    </script>
</body>

</html>
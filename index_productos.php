<?php
include("sessionCloud.php");

$ano = date('Y');
$sqlP = mysqli_query($con, "SELECT p.Codigo_Producto,p.Descripcion, SUM(v.Cantidad) AS Cant
                            FROM VeDetalle_Doc_Venta v
                            JOIN SiProducto p ON p.Codigo_Producto = v.Codigo_Producto
                            WHERE v.Id_Empresa = " . $_SESSION['id_emp'] . "
                            AND v.Ano_Proceso = '$ano'
                            GROUP BY v.Codigo_Producto 
                            ORDER BY SUM(v.Cantidad) DESC
                            LIMIT 10;");

$slqPP = mysqli_query($con, "SELECT p.Codigo_Producto,p.Descripcion, SUM(v.Precio_Bruto_Final) AS Precio
                            FROM VeDetalle_Doc_Venta v
                            JOIN SiProducto p ON p.Codigo_Producto = v.Codigo_Producto
                            WHERE v.Id_Empresa = " . $_SESSION['id_emp'] . " 
                            AND v.Ano_Proceso = '$ano'
                            GROUP BY v.Codigo_Producto 
                            ORDER BY SUM(v.Precio_Bruto_Final) DESC
                            LIMIT 10;");

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">


    <title>Inicio Productos</title>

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

<body onload="graficos()">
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
                        <a href="index_productos.php" class="list-group-item list-group-item-action sidebar-active"><span data-feather="file-text"></span> Productos</a>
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
        <!-- /#sidebar-wrapper -->

        <!-- Page Content -->
        <div id="page-content-wrapper">

            <nav class="navbar navbar-expand-lg navbar-light  border-bottom">


                <button class="toggler rounded" type="button" id="menu-toggle" aria-expanded="false">
                    <span data-feather="menu"></span>
                </button>
                <div class="col-md-11 text-center">
                    <h3 class="try"> <?php echo $_SESSION['Empresa'] ?> </h3>
                </div>

            </nav>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-4">
                        <h4 class="mt-4">Productos Más Vendidos</h4>
                    </div>
                </div>

                <div class="row justify-content-center">

                    <div class="container-fluid">
                        <div class="row">
                            <!-- Monthly Ventas Chart -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title text-center">Producto más vendido <?= $ano; ?> (Cantidad)</h5>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="producto_cant" height="230"></canvas>
                                    </div>
                                </div>
                            </div>
                            <!-- anual Ventas Chart -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title text-center">Producto más vendido <?= $ano; ?> (Precio)</h5>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="producto_prec" height="230"></canvas>
                                    </div>
                                </div>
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


    <!-- Bootstrap core JavaScript -->
    <script src="js/jquery.slim.min.js"></script>
    <script src="js/bootstrap.min.js"></script>

    <!-- Menu Toggle Script -->
    <script>
        $("#menu-toggle").click(function(e) {
            e.preventDefault();
            $("#wrapper").toggleClass("toggled");
            graficos();
        });
    </script>
    <script>
        feather.replace()
    </script>
    <script>
        var anualColors = [
            '#dc3545', // Red
            '#28a745', // Green
            '#007bff', // Blue
            '#ffc107', // Yellow
            '#20c997', // Teal
            '#17a2b8', // Cyan
            '#fd7e14', // Orange
            '#e83e8c', // Pink
            '#6610f2'
        ];



        function graficos() {
            let chartStatus = Chart.getChart("producto_prec"); // <canvas> id
            let chartStatus2 = Chart.getChart("producto_cant"); // <canvas> id
            if (chartStatus != undefined && chartStatus2 != undefined) {
                chartStatus.destroy();
                chartStatus2.destroy();
            }

            var labelPP = [];
            var dataPP = [];
            <?php
            while ($row = mysqli_fetch_array($slqPP)) {
                echo 'labelPP.push("(' . $row['Codigo_Producto'] . ') - ' . $row['Descripcion'] . '");
            dataPP.push("' . $row['Precio'] . '");';
            } ?>

            var anualLine = document.getElementById('producto_prec').getContext('2d');
            var anualChartData = {
                labels: labelPP,
                datasets: [{
                    label: 'Producto más vendido (Precio)',
                    data: dataPP,
                    borderColor: anualColors,
                    backgroundColor: anualColors,
                    fill: false,
                    borderWidth: 2
                }]
            };

            var anualExpenseChart = new Chart(anualLine, {
                type: 'bar',
                data: anualChartData,
                options: {
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                autoSkip: false,
                                maxRotation: 70,
                                minRotation: 70,
                                callback: function(val, index, ticks) {
                                    const tickText = this.getLabelForValue(val);

                                    return tickText.length > 10 ?
                                        `${tickText.substring(0, 22)}...` :
                                        tickText;
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });


            var labelPC = [];
            var dataPC = [];
            <?php
            while ($row = mysqli_fetch_array($sqlP)) {
                echo 'labelPC.push("(' . $row['Codigo_Producto'] . ') - ' . $row['Descripcion'] . '");
            dataPC.push("' . $row['Cant'] . '");';
            } ?>

            var monthlyLine = document.getElementById('producto_cant').getContext('2d');
            var monthlyChartData = {
                labels: labelPC,
                datasets: [{
                    label: 'Producto más vendido (Cantidad)',
                    data: dataPC,
                    borderColor: anualColors,
                    backgroundColor: anualColors,
                    fill: false,
                    borderWidth: 2
                }]
            };
            var monthlyExpenseChart = new Chart(monthlyLine, {
                type: 'bar',
                data: monthlyChartData,
                options: {
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                autoSkip: false,
                                maxRotation: 70,
                                minRotation: 70,
                                callback: function(val, index, ticks) {
                                    const tickText = this.getLabelForValue(val);

                                    return tickText.length > 10 ?
                                        `${tickText.substring(0, 22)}...` :
                                        tickText;
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }
    </script>
</body>

</html>
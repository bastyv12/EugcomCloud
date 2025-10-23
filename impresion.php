<?php
include("sessionCloud.php");
$startDate = date('Y-m-d');
$endDate = date('Y-m-d');
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los valores del formulario
    $startDate = $_POST['start_date'];
    $endDate = $_POST['end_date'];

    $tableHeader = '';
    $periodDates = array();
    $query = "SELECT vedv.Vendedor AS vendedor ,vc.Rut AS rut_cliente, vc.RazonSocial AS nom_cliente, vedv.Fecha_Emision AS period, vedv.Fecha_Vence AS venc, stde.Codigo_Corto AS cod_corto ,
    vedv.Numero_Documento AS num_doc, sfp.Descripcion AS metod_pago, vedv.Neto AS Neto, vedv.Total AS total, vedv.Abono AS Abono, vedv.Saldo AS Saldo
    FROM VeEncabezado_Doc_Venta vedv 
    INNER JOIN SiTipo_Documento stde ON vedv.Codigo_Tipo_Documento = stde.Codigo_Tipo_Documento
    INNER JOIN SiForma_Pago sfp ON vedv.Codigo_Forma_Pago = sfp.Codigo_Forma_Pago
    INNER JOIN VeClientes vc ON vedv.Rut_Cliente = vc.Rut
    WHERE vedv.Id_Empresa = '" . $_SESSION['id_emp'] . "'
    AND vedv.Fecha_Emision BETWEEN DATE('$startDate') AND DATE('$endDate')
    GROUP BY vedv.Numero_Documento
    ORDER BY period ASC;";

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

    <title>Imprimir Listado Ventas</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- Custom styles for this template -->
    <link href="../EugcomCloud/css/style.css" rel="stylesheet">

    <!-- Bootstrap core CSS -->
    <link href="css/bootstrap.css" rel="stylesheet">

    <!-- Estilos específicos para la impresión -->
    <link href="css/print.css" rel="stylesheet" media="print">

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
            max-height: 200px;
        }

        .zoomable-image:hover {
            transform: scale(2.0);
            z-index: 999;
        }

        .table-responsive {
            max-width: 100%;
        }

        .custom-table {
            width: 100%;
            max-width: none;
        }

        .btn-margin {
            margin-top: 10px;
        }

        td {
            font-size: 15px;
        }

        th {
            font-size: 15px;
            width: 12px;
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

            table {
                width: 100%;
                border-collapse: collapse;
            }

            th,
            td {
                border: 1px solid #dee2e6;
                padding: 8px;
                text-align: center;
            }

            th {
                background-color: #f8f9fa;
            }
        }
    </style>
</head>

</html>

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
                        <a href="impresion.php" class="list-group-item list-group-item-action sidebar-active"><span data-feather="printer"></span> Impresion Listado Ventas</a>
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

        <!-- /#sidebar-wrapper -->
        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light  border-bottom">
                <button class="toggler rounded" type="button" id="menu-toggle" aria-expanded="false">
                    <span data-feather="menu"></span>
                </button>
                <div class="col-md-12 text-center">
                    <h3 class="try">Impresion Listado Ventas</h3>
                </div>
            </nav>

            <!-- Page Content -->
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
                                    <a href="impresion.php" class="btn btn-lg btn-block btn-primary" style="border-radius: 0%;">Limpiar Listado</a>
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
                        </form>

                        <!-- Mostrar el reporte generado aquí -->
                        <div class="card-body custom-card"></div>
                    </div>
                    <div class="col-md-12 me-3 justify-content-center text-center">
                        <h4 class="mt-4">Listado Generado</h4>
                        <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($exp_fetched)) : ?>
                            <p>Desde
                                <?php
                                echo date("d/m/Y", strtotime($startDate));
                                echo ' hasta ';
                                echo date("d/m/Y", strtotime($endDate));
                                ?>
                            </p>
                            <div class="table-responsive">
                                <table class="table table-bordered mt-2 me-2" name='TablaDatos' id='TablaDatos'>
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Vendedor</th>
                                            <th>Rut Cliente</th>
                                            <th style="width: 10px">Cliente</th>
                                            <th>Fecha Emision</th>
                                            <th>Fecha Venc.</th>
                                            <th>Tipo Doc.</th>
                                            <th>Num Doc.</th>
                                            <th>Metodo de pago</th>
                                            <th>Neto</th>
                                            <th>Total</th>
                                            <th>Abono</th>
                                            <th>Saldo</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $totalExpenses = 0;
                                        $totalAbono = 0;
                                        $totalSaldo = 0;
                                        $totalNeto = 0;
                                        while ($row = mysqli_fetch_array($exp_fetched)) :
                                        ?>
                                            <tr>
                                                <td style="text-align: left;"><?php echo $row['vendedor'] ?></td>
                                                <td style="text-align: right;"><?php
                                                                                $rut_emp = $row['rut_cliente'];
                                                                                $rut_emp = preg_replace('/[^0-9]/', '', $rut_emp);
                                                                                // Obtener los primeros dígitos (sin el dígito verificador)
                                                                                $rut = substr($rut_emp, 0, -1);
                                                                                // Obtener el dígito verificador
                                                                                $dv = substr($rut_emp, -1);
                                                                                $rut_format =  number_format($rut, 0, '', '.') . '-' . $dv;
                                                                                echo $rut_format; ?></td>
                                                <td style="text-align: left;"><?php echo $row['nom_cliente'] ?></td>
                                                <td><?php echo date("d/m/Y", strtotime($row['period'])); ?></td>
                                                <td><?php echo date("d/m/Y", strtotime($row['venc'])); ?></td>
                                                <td style="text-align: center;"><?php echo $row['cod_corto']; ?></td>
                                                <td style="text-align: right;"><?php echo $row['num_doc']; ?></td>
                                                <td style="text-align: left;"><?php echo $row['metod_pago']; ?></td>
                                                <td style="text-align: right;">$<?php echo number_format($row['Neto'], 0, ',', '.'); ?></td>
                                                <td style="text-align: right;">$<?php echo number_format($row['total'], 0, ',', '.'); ?></td>
                                                <td style="text-align: right;">$<?php echo number_format($row['Abono'], 0, ',', '.'); ?></td>
                                                <td style="text-align: right;">$<?php echo number_format($row['Saldo'], 0, ',', '.'); ?></td>
                                            </tr>
                                        <?php
                                            $totalNeto += $row['Neto'];
                                            $totalExpenses += $row['total'];
                                            $totalAbono += $row['Abono'];
                                            $totalSaldo += $row['Saldo'];
                                        endwhile;
                                        ?>
                                        <tr>
                                            <td colspan="8" style="text-align:right;"><b>Totales:</b></td>
                                            <td style="text-align: right;"><b>$<?php echo number_format($totalNeto, 0, ',', '.'); ?></b></td>
                                            <td style="text-align: right;"><b>$<?php echo number_format($totalExpenses, 0, ',', '.'); ?></b></td>
                                            <td style="text-align: right;"><b>$<?php echo number_format($totalAbono, 0, ',', '.'); ?></b></td>
                                            <td style="text-align: right;"><b>$<?php echo number_format($totalSaldo, 0, ',', '.'); ?></b></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.4.0/exceljs.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.0/FileSaver.min.js"></script>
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
        function excelTable() {
            const date = new Date();
            //Crear el excel
            const workbook = new ExcelJS.Workbook();
            //Crear la hoja dentro del archivo excel
            const worksheet = workbook.addWorksheet('Listado Ventas');

            // Obtener datos de la tabla
            const tabla = document.getElementById('TablaDatos');
            const filas = tabla.querySelectorAll('tbody > tr');
            //Este array servira para identificar el dato de Total Ventas:
            const rowsVal = [];

            // Agregar encabezados
            const encabezados = tabla.querySelectorAll('thead > tr > th');
            const encabezadoKeys = Array.from(encabezados).map(th => th.innerText);
            //Crea las filas en el excel
            worksheet.columns = [{
                    //Vendedor
                    header: encabezadoKeys[0],
                    width: 16
                },
                {
                    //Rut Cliente
                    header: encabezadoKeys[1],
                    width: 13
                },
                {
                    //Cliente
                    header: encabezadoKeys[2],
                    width: 40
                },
                {
                    //Fecha de Emision
                    header: encabezadoKeys[3],
                    width: 12
                },
                {
                    //Fecha Vencimiento
                    header: 'Fecha Vencimiento',
                    width: 12
                },
                {
                    //Tipo de Documento
                    header: 'Tipo de Documento',
                    width: 14
                },
                {
                    //Numero de documento
                    header: 'Numero de Documento',
                    width: 16
                },
                {
                    //Metodo de Pago
                    header: encabezadoKeys[7],
                    width: 18
                },
                {
                    //Neto
                    header: encabezadoKeys[8],
                    width: 18
                },
                {
                    //Total
                    header: encabezadoKeys[9],
                    width: 18
                },
                {
                    //Abono
                    header: encabezadoKeys[10],
                    width: 18
                },
                {
                    //Saldo
                    header: encabezadoKeys[11],
                    width: 18
                }
            ];


            // Agregar filas de datos
            filas.forEach(fila => {
                const datosFila = Array.from(fila.querySelectorAll('td')).map(td => td.innerText);
                //Buscamos en el array de datos la palabra 'Total de Ventas:'
                if (datosFila[0] == "Totales:") {
                    //Guardamos el valor de la palabra 'Total de Ventas:' en las celdas para que cuadre con el formato de la hoja de calculo
                    rowsVal[8] = datosFila[0];
                    rowsVal[9] = datosFila[1];
                    rowsVal[10] = datosFila[2];
                    rowsVal[11] = datosFila[3];
                    rowsVal[12] = datosFila[4];
                    //Guardamos los datos 
                    worksheet.addRow(rowsVal);
                } else {
                    //Hasta que no lo encuentre solo subira los datos de forma normal
                    worksheet.addRow(datosFila);
                }

            });

            //Descargar el excel
            workbook.xlsx.writeBuffer().then(function(buffer) {
                var blob = new Blob([buffer], {
                    type: 'application/octet-stream'
                });
                saveAs(blob, 'Excel_Listado_Ventas_' + date.toLocaleDateString() + '.xlsx');
            });
        }
    </script>
    <script>
        function printTable() {
            window.print();
        }
    </script>

    <script>
        $(function() {
            $("#start_date").datepicker();
            $("#end_date").datepicker();
        });
    </script>
</body>

</html>
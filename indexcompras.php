<?php
include("sessionCloud.php");
$one_month_ago = date("Y-m-d", strtotime("-1 month"));
$one_week_ago = date("Y-m-d", strtotime("-1 week"));
$tipo_u = false;

$exp_category_dc = mysqli_query($con, "SELECT Ano_Proceso, SUM(Total) AS Total 
FROM `BoEncabezado_Recepcion` 
WHERE Ano_Proceso = YEAR(SYSDATE()) 
AND Id_Empresa = '" . $_SESSION['id_emp'] . "'
LIMIT 10;");

$exp_amt_dc = mysqli_query($con, "SELECT Ano_Proceso, SUM(Total) AS Total 
FROM `BoEncabezado_Recepcion` 
WHERE Ano_Proceso = YEAR(SYSDATE()) 
AND Id_Empresa = '" . $_SESSION['id_emp'] . "'
LIMIT 10;");

$exp_date_line = mysqli_query($con, "SELECT DATE_FORMAT(Fecha_Emision, '%b %d') AS day_month, SUM(Total) AS Total 
FROM BoEncabezado_Recepcion
WHERE Fecha_Emision >= '$one_week_ago' AND Id_Empresa = '" . $_SESSION['id_emp'] . "'
GROUP BY day_month
ORDER BY DATE_FORMAT(Fecha_Emision, '%b %d') ASC;");

$exp_amt_line = mysqli_query($con, "SELECT SUM(Total) AS Total 
FROM BoEncabezado_Recepcion
WHERE Fecha_Emision >= '$one_week_ago' AND Id_Empresa = '" . $_SESSION['id_emp'] . "'
GROUP BY DATE_FORMAT(Fecha_Emision, '%b %d')");

$yearly_expenses_query = "SELECT Ano_Proceso AS year, SUM(Total) AS Total 
FROM BoEncabezado_Recepcion
WHERE Id_Empresa = '" . $_SESSION['id_emp'] . "'
GROUP BY Ano_Proceso
ORDER BY Ano_Proceso ASC";

$monthly_expenses_query = "SELECT DATE_FORMAT(Fecha_Emision, '%m-%Y') AS month_year, SUM(Total) AS Total 
FROM BoEncabezado_Recepcion
WHERE Id_Empresa = '" . $_SESSION['id_emp'] . "' 
AND Fecha_Emision >= DATE_SUB(CURDATE(), INTERVAL 1 YEAR)
GROUP BY month_year
ORDER BY DATE_FORMAT(Fecha_Emision, '%Y') ASC, DATE_FORMAT(Fecha_Emision, '%m') ASC";

$today_expense = mysqli_query($con, "SELECT SUM(Total) AS Total FROM BoEncabezado_Recepcion WHERE Id_Empresa = '" . $_SESSION['id_emp'] . "' AND Fecha_Emision = CURDATE()");
$yesterday_expense = mysqli_query($con, "SELECT SUM(Total) AS Total FROM BoEncabezado_Recepcion WHERE Id_Empresa = '" . $_SESSION['id_emp'] . "' AND Fecha_Emision = DATE_SUB(CURDATE(), INTERVAL 1 DAY)");
$this_week_expense = mysqli_query($con, "SELECT SUM(Total) AS Total FROM BoEncabezado_Recepcion WHERE Id_Empresa = '" . $_SESSION['id_emp'] . "' AND Fecha_Emision >= DATE_SUB(CURDATE(), INTERVAL 1 WEEK)");
$this_month_expense = mysqli_query($con, "SELECT SUM(Total) AS Total FROM BoEncabezado_Recepcion WHERE Id_Empresa = '" . $_SESSION['id_emp'] . "' AND Fecha_Emision >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)");
$this_year_expense = mysqli_query($con, "SELECT SUM(Total) AS Total FROM BoEncabezado_Recepcion WHERE Id_Empresa = '" . $_SESSION['id_emp'] . "' AND Fecha_Emision >= DATE_SUB(CURDATE(), INTERVAL 1 YEAR)");
$total_expense = mysqli_query($con, "SELECT SUM(Total) AS Total FROM BoEncabezado_Recepcion WHERE Id_Empresa = '" . $_SESSION['id_emp'] . "'");


$yearly_expenses_result = mysqli_query($con, $yearly_expenses_query);
$year_labels = array();
$yearly_expense_data = array();
while ($row = mysqli_fetch_assoc($yearly_expenses_result)) {
  $year_labels[] = $row['year'];
  $yearly_expense_data[] = $row['Total'];
}

$monthly_expenses_result = mysqli_query($con, $monthly_expenses_query);
$monthly_labels = array();
$monthly_expense_data = array();
while ($row = mysqli_fetch_assoc($monthly_expenses_result)) {
  $monthly_labels[] = $row['month_year'];
  $monthly_expense_data[] = $row['Total'];
}

$row_today = mysqli_fetch_assoc($today_expense);
$today_expense_amount = '0' + $row_today['Total'];

$row_yesterday = mysqli_fetch_assoc($yesterday_expense);
$yesterday_expense_amount = '0' + $row_yesterday['Total'];

$row_this_week = mysqli_fetch_assoc($this_week_expense);
$this_week_expense_amount = '0' + $row_this_week['Total'];

$row_this_month = mysqli_fetch_assoc($this_month_expense);
$this_month_expense_amount = '0' + $row_this_month['Total'];

$row_this_year = mysqli_fetch_assoc($this_year_expense);
$this_year_expense_amount = '0' + $row_this_year['Total'];

$row_total = mysqli_fetch_assoc($total_expense);
$total_expense_amount = '0' + $row_total['Total'];

?>
<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">


  <title>Inicio Compras</title>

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
            <a href="indexcompras.php" class="list-group-item list-group-item-action sidebar-active"><span data-feather="home"></span> Inicio Compras</a>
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
            <a href="permiso.php" class="list-group-item list-group-item-action"><span data-feather="file"></span> Solicito Permiso</a>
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
            <h4 class="mt-4">Reporte Completo Compras</h4>
          </div>
        </div>

        <div class="row justify-content-center">

          <div class="container-fluid">
            <div class="row">
              <div class="col-md-4">
                <div class="card text-center">
                  <div class="card-body">
                    <h5 class="card-title">Compras de Hoy</h5>
                    <p class="card-text">$<?php echo number_format($today_expense_amount, 0, ',', '.'); ?></p>

                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="card text-center">
                  <div class="card-body">
                    <h5 class="card-title">Compras de Ayer</h5>
                    <p class="card-text">$<?php echo number_format($yesterday_expense_amount, 0, ',', '.'); ?></p>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="card text-center">
                  <div class="card-body">
                    <h5 class="card-title">Ultimos 7 Dias</h5>
                    <p class="card-text">$<?php echo number_format($this_week_expense_amount, 0, ',', '.'); ?></p>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="card text-center">
                  <div class="card-body">
                    <h5 class="card-title">Ultimos 30 Dias</h5>
                    <p class="card-text">$<?php echo number_format($this_month_expense_amount, 0, ',', '.'); ?></p>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="card text-center">
                  <div class="card-body">
                    <h5 class="card-title">Compras Anuales</h5>
                    <p class="card-text">$<?php echo number_format($this_year_expense_amount, 0, ',', '.'); ?></p>
                  </div>
                </div>
              </div>

              <div class="col-md-4">
                <div class="card text-center">
                  <div class="card-body">
                    <h5 class="card-title">Compra Total</h5>
                    <p class="card-text">$<?php echo number_format($total_expense_amount, 0, ',', '.'); ?></p>
                  </div>
                </div>
              </div>

            </div>
          </div>
          <div class="container-fluid">
            <div class="row justify-content-center">
              <!-- Daily Compras Chart -->
              <div class="col-md-6">
                <div class="card">
                  <div class="card-header">
                    <h5 class="card-title text-center">Compras Diarias</h5>
                  </div>
                  <div class="card-body">
                    <canvas id="expense_line" height="200"></canvas>
                  </div>
                </div>
              </div>
              <!-- Expense Category Chart -->
              <!-- <div class="col-md-6">
                  <div class="card">
                    <div class="card-header">
                      <h5 class="card-title text-center">Ventas Categoria</h5>
                    </div>
                    <div class="card-body">
                      <canvas id="expense_category_pie" height="200"></canvas>
                    </div>
                  </div>
                </div> -->
              <!-- Monthly Ventas Chart -->
              <div class="col-md-6">
                <div class="card">
                  <div class="card-header">
                    <h5 class="card-title text-center">Compras Mensuales</h5>
                  </div>
                  <div class="card-body">
                    <canvas id="monthly_expense_line" height="200"></canvas>
                  </div>
                </div>
              </div>
              <!-- anual Ventas Chart -->
              <div class="col-md-8">
                <div class="card">
                  <div class="card-header">
                    <h5 class="card-title text-center">Compras Anuales</h5>
                  </div>
                  <div class="card-body">
                    <canvas id="expense_anual_line" height="200"></canvas>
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
    });
  </script>
  <script>
    feather.replace()
  </script>
  <script>
    /*var ctx = document.getElementById('expense_category_pie').getContext('2d');


    incluir etiquetas php en un futuro
    var categories = [

      while ($a = mysqli_fetch_array($exp_category_dc)) {
        echo '"' . $a['Ano_Proceso'] . '",';
      }
      
    ];
    
    
    var Ventas = [
       while ($b = mysqli_fetch_array($exp_amt_dc)) {
        echo '"' . $b['Total'] . '",';
      } 
    ];
    var colors = [
      '#6f42c1',
      '#dc3545',
      '#28a745',
      '#007bff',
      '#ffc107',
      '#20c997',
      '#17a2b8',
      '#fd7e14',
      '#e83e8c',
      '#6610f2'
    ];

    var dataset = {
      labels: categories,
      datasets: [{
        label: 'Categorias con más Ventas (Último Mes)',
        data: Ventas,
        backgroundColor: colors,
        borderWidth: 1
      }]
    };

    var opciones = {
      scales: {
        y:{
          beginAtZero: true,
        }
      }
    };

    var myChart = new Chart(ctx, {
      type: 'bar',
      data: dataset,
      options: opciones
    }); */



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

    var anualLine = document.getElementById('expense_anual_line').getContext('2d');
    var anualChartData = {
      labels: [<?php echo '"' . implode('","', $year_labels) . '"'; ?>],
      datasets: [{
        label: 'Compras Totales Anuales',
        data: [<?php echo implode(',', $yearly_expense_data); ?>],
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
              maxRotation: 45,
              minRotation: 45
            }
          }
        }
      }
    });

    var monthlyLine = document.getElementById('monthly_expense_line').getContext('2d');
    var monthlyChartData = {
      labels: [<?php echo '"' . implode('","', $monthly_labels) . '"'; ?>],
      datasets: [{
        label: 'Compras Mensuales (último Año)',
        data: [<?php echo implode(',', $monthly_expense_data); ?>],
        borderColor: [
          '#fd7e14'
        ],
        backgroundColor: [
          '#fd7e14'
        ],
        fill: false,
        borderWidth: 2
      }]
    };
    var monthlyExpenseChart = new Chart(monthlyLine, {
      type: 'line',
      data: monthlyChartData,
      options: {
        scales: {
          x: {
            beginAtZero: true,
            ticks: {
              autoSkip: false,
              maxRotation: 45,
              minRotation: 45
            }
          }
        }
      }
    });


    var line = document.getElementById('expense_line').getContext('2d');

    var dlabel = [
      <?php
      while ($c = mysqli_fetch_array($exp_date_line)) {
        echo '"' . $c['day_month'] . '",';
      }
      ?>
    ];

    var dgasto = [
      <?php while ($d = mysqli_fetch_array($exp_amt_line)) {
        echo '"' . $d['Total'] . '",';
      }
      ?>
    ];

    var datasetsese = {
      labels: dlabel,
      datasets: [{
        label: 'Compras por dia (Última Semana)',
        data: dgasto,
        borderColor: [
          '#adb5bd'
        ],
        backgroundColor: [
          '#6f42c1',
          '#dc3545',
          '#28a745',
          '#007bff',
          '#ffc107',
          '#20c997',
          '#17a2b8',
          '#fd7e14',
          '#e83e8c',
          '#6610f2'
        ],
        fill: false,
        tension: 0.4,
        borderWidth: 1
      }]
    }

    var dailyExpenseChart = new Chart(line, {
      type: 'bar',
      data: datasetsese,
      option: {
        scales: {
          x: {
            beginAtZero: true,
          }
        }
      }


    });
  </script>
</body>

</html>
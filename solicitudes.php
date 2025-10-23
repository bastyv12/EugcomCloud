<?php
include("sessionCloud.php");

$filtroEstado = isset($_GET['estado']) ? $_GET['estado'] : 'none';
$tipoSolicitud = isset($_GET['tipoSolicitud']) ? $_GET['tipoSolicitud'] : '1';

$whereEC = "";
switch ($filtroEstado) {
    case 'none':
        $whereEC = "AND Estado >= 0";
        break;
    case '1':
        $whereEC = "AND Estado = 1";
        break;
    case '2':
        $whereEC = "AND Estado = 0";
        break;
}

$whereTSC = "";
switch ($tipoSolicitud) {
    case '1':
        $whereTSC = "AND Tipo_Solicitud = 1";
        break;
    case '2':
        $whereTSC = "AND Tipo_Solicitud = 2";
        break;
}


if (!empty($filtroEstado) || !empty($tipoSolicitud)) {
    $solicitudes = mysqli_query($con, "SELECT * FROM Solicitudes WHERE Id_Usuario = '$userid' AND Id_Empresa = '$id_empres' $whereEC $whereTSC ORDER BY Fecha_Solicitud DESC");
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">


    <title>Inicio</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- ChartJS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    <!-- Custom styles for this template -->
    <link href="css/style.css" rel="stylesheet">
    <!-- Bootstrap core CSS -->
    <link href="css/bootstrap.css" rel="stylesheet">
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
                        <a href="recursos_humanos.php" class="list-group-item list-group-item-action "><span data-feather="book-open"></span> Liquidaciones de sueldo</a>
                        <a href="solicitar_dias.php" class="list-group-item list-group-item-action"><span data-feather="calendar"></span> Solicitar Vacaciones</a>
                        <a href="permiso.php" class="list-group-item list-group-item-action"><span data-feather="file"></span> Solicitar Permiso</a>
                        <a href="solicitudes.php" class="list-group-item list-group-item-action sidebar-active"><span data-feather="file"></span> Mis Solicitudes</a>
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
                    <h3 class="try">Mis Solicitudes</h3>
                </div>

            </nav>
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="container-fluid">
                        <div class="row mt-3">
                            <form action="" method="GET">
                                <div class="form-row ms-2">
                                    <div class="form-group col-md-4">
                                        <label for="tipoSolicitud">Tipo de Solicitud:</label>
                                        <select class="form-control" id="tipoSolicitud" name="tipoSolicitud" onchange="this.form.submit()">
                                            <option value="1" <?php if ($tipoSolicitud == 1) echo 'selected'; ?>>Permiso</option>
                                            <option value="2" <?php if ($tipoSolicitud == 2) echo 'selected'; ?>>Vacaciones</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="estado">Estado de la Solicitud:</label>
                                        <select class="form-control" id="estado" name="estado" onchange="this.form.submit()">
                                            <option value="" <?php if ($filtroEstado == 'none') echo 'selected' ?>>Todos</option>
                                            <option value="1" <?php if ($filtroEstado == 1) echo 'selected'; ?>>Aprobado</option>
                                            <option value="2" <?php if ($filtroEstado == 2) echo 'selected'; ?>>Pendiente</option>
                                        </select>
                                    </div>
                                </div>
                            </form>
                            <div class="col-md-12 mt-3">
                                <div class="table-responsive text-left" id="tabla">
                                    <table class="table table-hover table-bordered custom-table">
                                        <thead>
                                            <tr class="text-center">
                                                <th>Tipo de Solicitud</th>
                                                <?php if ($tipoSolicitud == 1) : ?>
                                                    <th>Cargo</th>
                                                    <th>Motivo</th>
                                                    <th>Fecha Inicio</th>
                                                    <th>Fecha Termino</th>
                                                    <th>Horas Solicitadas</th>
                                                    <th>Observaciones</th>
                                                <?php elseif ($tipoSolicitud == 2) : ?>
                                                    <th>Fecha Inicio</th>
                                                    <th>Fecha Termino</th>
                                                    <th>Dias Usados</th>
                                                    <th>Dias Habiles</th>
                                                    <th>Dias Pendientes</th>
                                                    <th>Periodo</th>
                                                <?php endif; ?>
                                                <th>Fecha Solicitud</th>
                                                <th>Estado</th>
                                                <th colspan="2">Opciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if ($tipoSolicitud == 1) :  ?>
                                                <?php while ($row = mysqli_fetch_array($solicitudes)) { ?>

                                                    <tr>
                                                        <td>Permiso</td>
                                                        <td><?= $row['Cargo']; ?></td>
                                                        <td><?= $row['Motivo']; ?></td>
                                                        <td><?= date("d/m/Y H:i", strtotime($row['Fecha_Inicio'])); ?></td>
                                                        <td><?= date("d/m/Y H:i", strtotime($row['Fecha_Termino'])); ?></td>
                                                        <td><?= date("H:i", strtotime($row['Horas_Solicitadas'])); ?></td>
                                                        <td><?= $row['Observaciones']; ?></td>
                                                        <td><?= date("d/m/Y H:i", strtotime($row['Fecha_Solicitud'])); ?></td>
                                                        <td><?= ($row['Estado'] == 1) ? 'Aprobado' : 'Pendiente'; ?></td>
                                                        <?php if ($row['Estado'] == 1) : ?>
                                                            <td colspan="2"><a class="btn btn-primary" href="http://www.ventascloud.cl/EugcomCloud/funcionesASYNC.php?id=<?= $row['Id']?>">Descargar Permiso</a></td>
                                                        <?php else : ?>
                                                            <td><button class="btn btn-success" onclick="subirFirma(<?= $row['Id'] ?>)">Subir Permiso</button></td>
                                                            <td><button class="btn btn-danger" onclick="Eliminar(<?= $row['Id'] ?>)">Eliminar</button></td>
                                                        <?php endif; ?>
                                                    </tr>
                                                <?php } ?>
                                            <?php elseif ($tipoSolicitud == 2) : ?>
                                                <?php while ($row = mysqli_fetch_array($solicitudes)) { ?>

                                                    <tr>
                                                        <td>Vacaciones</td>
                                                        <td><?= date("d/m/Y", strtotime($row['Fecha_Inicio'])); ?></td>
                                                        <td><?= date("d/m/Y", strtotime($row['Fecha_Termino'])); ?></td>
                                                        <td><?= $row['Dias_Usados']; ?></td>
                                                        <td><?= $row['Dias_Habiles']; ?></td>
                                                        <td><?= $row['Dias_Pendientes']; ?></td>
                                                        <td><?= $row['Periodo']; ?></td>
                                                        <td><?= date("d/m/Y H:i", strtotime($row['Fecha_Solicitud'])); ?></td>
                                                        <td><?= ($row['Estado'] == 1) ? 'Aprobado' : 'Pendiente'; ?></td>
                                                        <?php if ($row['Estado'] == 1) : ?>
                                                            <td colspan="2"><a class="btn btn-primary" href="http://www.ventascloud.cl/EugcomCloud/funcionesASYNC.php?id=<?= $row['Id']?>">Descargar solicitud</a></td>
                                                        <?php else : ?>
                                                            <td><button class="btn btn-success" onclick="subirFirma(<?= $row['Id'] ?>)">Subir Solicitud</button></td>
                                                            <td><button class="btn btn-danger" onclick="Eliminar(<?= $row['Id'] ?>)">Eliminar</button></td>
                                                        <?php endif; ?>
                                                    </tr>
                                                <?php } ?>
                                            <?php endif; ?>

                                        </tbody>
                                    </table>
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
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

            <!-- Bootstrap core JavaScript -->
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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

                //Funcion eliminar
                function Eliminar(Id) {
                    // Muestra una alerta de confirmación antes de realizar la eliminación
                    Swal.fire({
                        title: "¿Seguro que desea eliminar esta solicitud?",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: 'Enviar',
                        confirmButtonColor: '#dc3545',
                        cancelButtonText: 'Cancelar',
                        showLoaderOnConfirm: true,
                        reverseButtons: true
                    }).then((result) => {
                        console.log(result.isConfirmed);
                        if (result.isConfirmed) {
                            // Al Aceptar la eliminacion se pasara a ejecutar la funcion de eliminar 
                            $.ajax({
                                url: 'funcionesASYNC.php',
                                type: 'POST', // 
                                data: {
                                    funcion: 'eliminar',
                                    id_solicitud: Id // Datos adicionales que puedes enviar, si es necesario
                                }
                            }).done(function(response) {
                                // Esta función se ejecuta cuando la solicitud AJAX se completa con éxito
                                Swal.fire({
                                    title: "Solicitud Eliminada",
                                    icon: "success",
                                    confirmButtonText: "Ok",
                                    confirmButtonColor: '#28a745'
                                }).then(() => {
                                    window.location.href = 'solicitudes.php';
                                });
                            }).fail(function(jqXHR, textStatus, errorThrown) {
                                // Esta función se ejecuta si hay algún error en la solicitud AJAX
                                console.error('Error en la solicitud AJAX:', textStatus, errorThrown);
                                // Puedes manejar el error aquí si es necesario
                                Swal.fire({
                                    title: "Error al eliminar solicitud intente nuevamente",
                                    body: "Si el error persiste comunicarse con la empresa",
                                    icon: "Error",
                                    confirmButtonText: "Ok",
                                    confirmButtonColor: '#28a745'
                                }).then(() => {
                                    window.location.href = 'solicitudes.php';
                                });
                            })
                        }
                    });
                }

                //Funcion Subir Solicitud Firmada
                function subirFirma(Id) {
                    Swal.fire({
                        title: 'Suba su solicitud firmada',
                        input: 'file',
                        inputAttributes: {
                            accept: 'image/*'
                        },
                        showCancelButton: true,
                        confirmButtonText: 'Subir',
                        cancelButtonText: 'Cancelar',
                        showLoaderOnConfirm: true,
                        reverseButtons: true,
                        preConfirm: (file) => {
                            return new Promise((resolve, reject) => {
                                const Toast = Swal.mixin({
                                    toast: true,
                                    position: "top-end",
                                    showConfirmButton: false,
                                    timer: 3000,
                                    timerProgressBar: true,
                                    didOpen: (toast) => {
                                        toast.onmouseenter = Swal.stopTimer;
                                        toast.onmouseleave = Swal.resumeTimer;
                                    }
                                });
                                if (!file) {
                                    Toast.fire({
                                        icon: 'error',
                                        title: 'No se ha seleccionado ningún archivo.'
                                    });
                                    return
                                }

                                const filesize = file.size / 1024 / 2024 //tamaño en mb
                                const validImageType = ['image/jpeg','image/jpg'];
                                if (!validImageType.includes(file.type)) {
                                    Toast.fire({
                                        icon: 'error',
                                        title: 'Tipo de archivo no permitivo'
                                    });
                                    return
                                }

                                if (filesize > 3) {
                                    Toast.fire({
                                        icon: 'error',
                                        title: 'El tamaño del archivo excede el limite permitido (3MB)'
                                    });
                                    return
                                }
                                resolve(file);
                            });
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const file = result.value;
                            const formData = new FormData();

                            formData.append('fileToUpload', file);
                            formData.append('funcion', 'subirFirma');
                            formData.append('Id', Id);

                            fetch('funcionesASYNC.php', {
                                    method: 'POST',
                                    body: formData
                                }).then(response => {

                                    // Verifica el tipo de contenido de la respuesta
                                    const contentType = response.headers.get('content-type');
                                    if (contentType && contentType.includes('application/json')) {
                                        return response.json(); // Parsear JSON si el tipo de contenido es JSON
                                    } else {
                                        return response.text().then(text => {
                                            throw new Error('La respuesta del servidor no es JSON. Respuesta: ' + text);
                                        });
                                    }
                                })
                                .then(data => {
                                    if (data.success) {
                                        Swal.fire({
                                            title: 'Éxito',
                                            text: 'Imagen subida correctamente',
                                            icon: 'success'
                                        }).then(()=>{
                                            window.location.href = 'solicitudes.php';
                                        });
                                    } else {
                                        console.log(data);
                                        Swal.fire({
                                            title: 'Error 1',
                                            text: data.error,
                                            icon: 'error'
                                        });
                                    }
                                })
                        }
                    }).catch((error) => {
                        Swal.fire({
                            icon: 'error 3',
                            title: error.message,
                            text: error,
                        });
                    });
                }

            </script>
</body>

</html>
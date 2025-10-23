<?php
include("sessionCloud.php");
$rutalert = "";
$nombre = "";
$useralert = "";
$correoalert = "";
$holdlert = "";
$correousuario = "";
$rutusuario = "";
$tipouser = "";
$tipoholding = "";
$accion = "";
$alert = 0;
// Variables para el formulario
if (isset($_POST['add'])) {
    $rutusuario = $_POST['rutusuario'];
    $nombre = $_POST['nombre'];
    $correousuario = $_POST['correousuario'];
    $tipoholding = $_POST['holding'];
    $accion = $_POST['accion'];

    $pass = false;

    $existe = mysqli_query($con, "SELECT * FROM SiUsuarios WHERE Rut = '$rutusuario'");
    $expenses = "INSERT INTO SiUsuarios ( Rut, Correo, Nombre, Estado)
                                VALUES ( '$rutusuario','$correousuario', '$nombre', 1);";

    if (!valida_rut($rutusuario)) {
        $rutalert = "<label for='rutusuario' class='col-sm-8 col-form-label text-danger'>Rut Invalido</label>";
        $pass = true;
        $rutusuario = "";
    }
    if (!filter_var($correousuario, FILTER_VALIDATE_EMAIL)) {
        $correoalert = "<label for='rutusuario' class='col-sm-10 col-form-label text-danger'>Correo Invalido</label>";
        $pass = true;
        $correousuario = "";
    }

    if($pass == false && $accion == 1){
        if ($con->query($expenses) === TRUE ) {
            $holding_query = "INSERT INTO SiUsuarioEmpresa (Id_Usuario, Codigo_Empresa)
            VALUES ((SELECT Id_Usuario FROM SiUsuarios WHERE Rut = '$rutusuario'), '$tipoholding')";
            if($con->query($holding_query) === TRUE){
                foreach ($_POST['usuario1'] as $modulo) {

                    $modulo = "INSERT INTO Permisos_Usuario (Id_Usuario, Modulo, Estado)
                    VALUES((SELECT Id_Usuario FROM SiUsuarios WHERE Rut = '$rutusuario' ) , '$modulo', '1')";

                    if($con->query($modulo) === TRUE){
                        $alert = 1;
                    }else{
                        die('Error en la consulta: ' . mysqli_error($conn));
                        $useralert = "<label class='col-sm-8 col-form-label text-danger'><b>Error al crear usuario</b></label>";
                    }
                    
                }
                
            }
        }
    }else if($pass == false && $accion == 2){
        $id_userM = mysqli_query($con,"SELECT Id_Usuario FROM SiUsuarios WHERE Rut = '$rutusuario'");
        if(mysqli_num_rows($id_userM) === 1){
            $del_mod = "DELETE FROM Permisos_Usuario WHERE Id_Usuario = (SELECT Id_Usuario FROM SiUsuarios WHERE Rut = '$rutusuario')";
            if($con->query($del_mod) === TRUE){
                $up_emp = "UPDATE SiUsuarioEmpresa SET Codigo_Empresa = '$tipoholding' WHERE Id_Usuario = (SELECT Id_Usuario FROM SiUsuarios WHERE Rut = '$rutusuario')";
                if($con->query($up_emp) === TRUE){
                    foreach ($_POST['usuario1'] as $modulo) {

                        $modulo = "INSERT INTO Permisos_Usuario (Id_Usuario, Modulo, Estado)
                        VALUES((SELECT Id_Usuario FROM SiUsuarios WHERE Rut = '$rutusuario') , '$modulo', '1')";

                        if($con->query($modulo) === TRUE){
                            $alert = 2;
                        }else{
                            die('Error en la consulta: ' . mysqli_error($conn));
                            $useralert = "<label class='col-sm-8 col-form-label text-danger'><b>Error al crear usuario</b></label>";
                        }
                        
                    }
                }
            }
        }
    }
}
$usuarios = $con->query("SELECT u.Id_Usuario AS Id, u.Rut AS Rut ,u.Correo AS Correo, sue.Codigo_empresa AS C_Empresa FROM SiUsuarios u JOIN SiUsuarioEmpresa sue ON (sue.Id_Usuario = u.Id_Usuario) WHERE u.Rut != '' GROUP BY u.Id_Usuario ORDER BY Id ASC;");
$mod_usuarios = $con->query("SELECT Id_Usuario, Modulo, Estado FROM Permisos_Usuario ORDER BY Id_Usuario ASC;");

function valida_rut($rut)
{
    if (strlen($rut) == 10) {
        $rut = preg_replace('/[^k0-9]/i', '', $rut);
        $dv  = substr($rut, -1);
        $numero = substr($rut, 0, strlen($rut) - 1);
        $i = 2;
        $suma = 0;
        foreach (array_reverse(str_split($numero)) as $v) {
            if ($i == 8)
                $i = 2;

            $suma += $v * $i;
            ++$i;
        }

        $dvr = 11 - ($suma % 11);

        if ($dvr == 11)
            $dvr = 0;
        if ($dvr == 10)
            $dvr = 'K';

        if ($dvr == strtoupper($dv))
            return true;
        else
            return false;
    } else {
        return false;
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Meta tags y títulos -->

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title> Agregar Usuario </title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap core CSS -->
    <link href="css/bootstrap.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/style.css" rel="stylesheet">

    <!-- Feather JS para los iconos -->
    <script src="js/feather.min.js"></script>

    <!-- SweetAlert -->
    <link href="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></link>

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
    </style>
</head>

<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div class="border-right" id="sidebar-wrapper">
            <div class="user">
                <img class="img img-fluid rounded-circle" src="<?= $jpg_emp = (file_exists('uploads/'.$_SESSION['rut_emp'].'.jpg')) ? 'uploads/'.$_SESSION['rut_emp'].'.jpg' : 'uploads/0.jpg'; ?>" width="120">
                <h5>Super Usuario Eugcom</h5>
                <p><?php echo $usercorreo ?></p>
                <!-- superusuario -->
            </div>
            <!-- Boton collapse Usuarios -->
            <button class="btn btn-success" type="button" data-toggle="collapse" data-target="#collapseusuarios" aria-expanded="false" aria-controls="collapseExample"> Usuarios</button>
            <div class="collapse show" id="collapseusuarios">
                <div class="list-group list-group-flush">
                    <a href="crear_usuarios.php" class="list-group-item list-group-item-action sidebar-active"><span data-feather="user"></span> Agregar Usuarios</a>
                    <!-- <a href="listado_usuario.php" class="list-group-item list-group-item-action"><span data-feather="file-text"></span> Listado Usuarios</a> -->
                </div>
            </div>
            <hr>
            <!-- Boton Collapse de Configuracion -->
            <button class="btn btn-success" type="button" data-toggle="collapse" data-target="#collapseconfig" aria-expanded="false" aria-controls="collapseExample"> Configuraciones</button>
            <div class="collpase show" id="collapseconfig">
                <div class="list-group list-group-flush">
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
                    <h3 class="try"> Agregar Usuario</h3>
                </div>
                <hr>
            </nav>

            <!-- Formulario de agregar usuario -->
            <div class="container-fluid">
                <div class="card mt-4">

                    <form action="" method="post">
                        <div class="card-body">
                            <!-- Campos del formulario -->

                            <div class="form-row">
                            <div class="form-group col-md-3">
                                    <label for="nombre" class="col-sm-10 col-form-label"><b>Nombre</b></label>
                                    <input type="text" class="form-control" id="nombre" value="<?php echo $nombre ?>" name="nombre" placeholder="Ingrese el nombre del usuario" required>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="rutusuario" class="col-sm-10 col-form-label"><b>Rut</b></label>
                                    <input type="text" class="form-control" id="rutusuario" value="<?php echo $rutusuario ?>" name="rutusuario" placeholder="Ej 12345678-9" required>
                                    <?php echo $rutalert ?>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="correousuario" class="col-sm-10 col-form-label"><b>Correo Electronico</b></label>
                                    <input type="text" class="form-control" id="correousuario" value="<?php echo $correousuario ?>" name="correousuario" placeholder="Correo" required>
                                    <?php echo $correoalert ?>
                                </div>
                            </div>
                            <div class="form-row">                                
                                <div class="form-group col-md-4">
                                    <label for="holding" class="col-sm-10 col-form-label"><b>Codigo Holding</b></label>
                                    <select id="holding" name="holding" class="form-control">
                                        <?php
                                        $query = "SELECT Codigo_Empresa FROM SiEmpresa GROUP BY Codigo_Empresa ORDER BY Codigo_Empresa ASC";
                                        $result = mysqli_query($con, $query);
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            $id_holding = $row['Codigo_Empresa'];
                                            echo "
                                            <option value=\"$id_holding\" $tipoh>$id_holding</option>
                                            ";
                                        }
                                        ?>
                                    </select>
                                    <?php echo $holdlert; ?>
                                </div>
                                
                                <div class="form-group col-md-6">
                                    <label for="usuario1" class="col-sm-12 col-form-label"><b>Modulos del Usuario</b></label>
                                    <div class="form-row ms-4">
                                        <div class='form-group col-md-3'>
                                            <input class='form-check-input' type='checkbox' id='Ventas' name='usuario1[]' value="1">
                                            <label class='form-check-label' for='Ventas'>Ventas</label>
                                        </div>
                                        <div class='form-group col-md-3'>
                                            <input class='form-check-input' type='checkbox' id='Compras' name='usuario1[]' value="2">
                                            <label class='form-check-label' for='Compras'>Compras</label>
                                        </div>
                                        <div class='form-group col-md-3'>
                                            <input class='form-check-input' type='checkbox' id='Liquidaciones' name='usuario1[]' value="3">
                                            <label class='form-check-label' for='Liquidaciones'>R.R.H.H.</label>
                                        </div>
                                        <div class='form-group col-md-3'>
                                            <input class='form-check-input' type='checkbox' id='Inventario' name='usuario1[]' value="4">
                                            <label class='form-check-label' for='Inventario'>Inventario</label>
                                        </div>
                                    </div>
                                    
                                </div>
                                
                            </div>
                            

                            <!-- Botón para agregar -->
                            <button type="submit" class="btn btn-success" name="add" id="add"></button>
                            <input hidden id="accion" name="accion" value="">
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="js/jquery.slim.min.js"></script>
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
        var usuariosbd = [<?php 
        while($row = mysqli_fetch_array($usuarios)){
            echo '{ "Id": "' .$row['Id']. '", "Rut": "' . $row['Rut'] . '", "Correo": "' . $row['Correo'] . '", "C_Empresa": "' . $row['C_Empresa'] . '" },';
        } ?>];

        //Array modulos
        var mod_users = [<?php 
        while($row = mysqli_fetch_array($mod_usuarios)){
            echo '{ "Id": "'.$row['Id_Usuario'].'","Modulo": "' . $row['Modulo'].'" },';
        }?>];

        var user = document.getElementById('rutusuario');
        document.getElementById('add').textContent = 'Agregar';

        user.addEventListener('change',function(e){
            var rut = e.target.value;
            console.log(usuariosbd);
            console.log(mod_users);
            if(usuariosbd.find(u => u.Rut === rut)){
                document.getElementById('add').textContent = 'Actualizar';
                document.getElementById('accion').value = "2";
                document.getElementById('correousuario').value = usuariosbd.find(u => u.Rut === rut).Correo;
                document.getElementById('holding').value = usuariosbd.find(u => u.Rut === rut).C_Empresa;
                
                var modulos = mod_users.filter(u => u.Id === usuariosbd.find(u => u.Rut === rut).Id);
                modulos.forEach(m => {
                    if(m.Modulo == "1"){
                        document.getElementById('Ventas').checked = true;  
                    }
                    if(m.Modulo == "2"){
                        document.getElementById('Compras').checked = true;
                    }
                    if(m.Modulo == "3"){
                        document.getElementById('Liquidaciones').checked = true;
                    }if(m.Modulo == "4"){
                        document.getElementById('Inventario').checked = true;
                    }

                });
            }else{
                document.getElementById('correousuario').value = "";
                document.getElementById('holding').value = 1;
                document.getElementById('Ventas').checked = false;
                document.getElementById('Compras').checked = false;
                document.getElementById('Liquidaciones').checked = false;
                document.getElementById('add').textContent = 'Agregar';
                document.getElementById('accion').value = "1";
            }
        });
    </script>            
    <!-- Validaciones -->
    <?php if ($alert == 1) : ?>
        <script>
            swal({
            text: "Usuario Registrado Correctamente",
            icon: "success",
            button: true
            }).then(() => {
                window.location.href="crear_usuarios.php"
            });
        </script>
    <?php elseif ($alert == 2) : ?>
        <script>
            swal({
            text: "Usuario Modificado Correctamente",
            icon: "success",
            button: true
            }).then(() => {
                window.location.href="crear_usuarios.php"
            });
            
        </script>
    <?php endif;?>
    
</body>

</html>
<?php
include("config.php");
session_start();
if(!isset($_SESSION["correo"])){
    header("Location: login.php");
    exit();
}

$name_empresa = "";
$sess_correo = $_SESSION["correo"];
$sess_empresa = isset($_SESSION["emp_sel"]) ? $_SESSION["emp_sel"] : "No seleccionada"; // Agrega esta línea para obtener el nombre de la empresa seleccionada

$sqlE="SELECT Id_Empresa, Razon_Social, Rut
FROM SiEmpresa
WHERE Id_Empresa = '$sess_empresa'";
$resultE = $con->query($sqlE);
if($resultE->num_rows > 0){
    while($row = $resultE->fetch_assoc()){
        $name_empresa = $row["Razon_Social"];
        $id_empres = $row["Id_Empresa"];
        $_SESSION['Empresa'] = $name_empresa;
        $_SESSION['id_emp'] = $id_empres;
        $_SESSION['rut_emp'] = $row['Rut'];
    }
}

$sql = "SELECT Id_Usuario, Correo, Rut
FROM SiUsuarios 
WHERE Correo = '$sess_correo'";

$result = $con->query($sql);

if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
        $userid=$row["Id_Usuario"];
        $usercorreo= $row["Correo"];
        $rut_user= $row["Rut"];
    }
}

$sqlM = "SELECT Modulo FROM Permisos_Usuario WHERE Id_Usuario = '$userid'"; 
$resultM = $con->query($sqlM);
$Modulos = array();

if ($resultM->num_rows > 0){
    while($row = $resultM->fetch_assoc()){
        $Modulos[] = $row['Modulo'];
    }
}


$sql = "SELECT Rut 
FROM SiEmpresa
WHERE Id_Empresa = '$sess_empresa'"; //sacar el rut y que se muestre dependiendo de la empresa guardada en $sess_empresa
$result = $con->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc(); // obtener array
    $rut_empresa = $row["Rut"]; // poner 'rut_empresa' en una variable
    
    // Eliminar cualquier caracter que no sea número
    $rut_empresa = preg_replace('/[^0-9]/', '', $rut_empresa);

    // Obtener los primeros dígitos (sin el dígito verificador)
    $rut = substr($rut_empresa, 0, -1);

    // Obtener el dígito verificador
    $dv = substr($rut_empresa, -1);

    // Formatear el RUT con puntos y guión
    $formatted_rut = number_format($rut, 0, '', '.') . '-' . $dv;
}
?>
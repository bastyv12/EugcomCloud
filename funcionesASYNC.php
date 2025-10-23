<?php
include('sessionCloud.php');
header('Content-Type: application/json');

if (isset($_POST['funcion']) && $_POST['funcion'] == 'eliminar') {
    $sql = "DELETE FROM Solicitudes WHERE Id_Usuario = '$userid' AND Id = " . $_POST['id_solicitud'] . "";

    if (mysqli_query($con, $sql)) {
        echo "<script>window.location.href = 'solicitudes.php'</script>";
    }
}

if (isset($_FILES['fileToUpload']) && $_FILES['fileToUpload']['error'] == UPLOAD_ERR_OK && $_POST['funcion'] == 'subirFirma') {
    
    $response = array('success' => false);

    $file = $_FILES['fileToUpload']['tmp_name'];
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($_FILES['fileToUpload']['name'], PATHINFO_EXTENSION));

    $imagen = addslashes(file_get_contents($_FILES['fileToUpload']['tmp_name']));

    $nombre_img = $_POST['Id'].'_'.$rut_user.'.'.$imageFileType;

    $ruta_imagen = 'D:/AppServ/www/EugcomCloud/uploads/Solicitudes/'. $nombre_img;
    // Verificar si es una imagen real
    $check = getimagesize($file);
    if ($check === false) {
        $response['error'] = 'El archivo no es una imagen.';
        $uploadOk = 0;
    }

    // Intentar subir el archivo
    if ($uploadOk && move_uploaded_file($file, $ruta_imagen)) {
        $subirFirma = "UPDATE Solicitudes SET Permiso_Firmado = '$imagen' , Estado = '1' WHERE Id_Usuario = '$userid' AND Id = ".$_POST['Id']."";
        if(mysqli_query($con,$subirFirma)){
            $response['success'] = true;
        }else{
            $response['error'] = 'Error al ejecutar la consulta SQL: '. $sqlG .' '.mysqli_error($con);
        }
    } else {
        $response['error'] = 'Error que 2';
    }
    echo json_encode($response);
} else {
    $response['error'] = 'No se ha enviado ningún archivo.';
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Consulta para obtener el archivo por su ID (usando sentencia preparada)
    $stmt = $con->prepare("SELECT Permiso_Firmado FROM Solicitudes WHERE Id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->store_result();

    $nombre_img = $id.'_'.$rut_user.'.jpeg' ;
    // Obtener resultados
    if ($stmt->num_rows > 0) {
        // Vincular resultado
        $stmt->bind_result($imagen_blob);
        $stmt->fetch();
        // Establecer encabezados para la descarga
        header("Content-type: imagen/jpeg");
        header("Content-Disposition: attachment; filename=\"$nombre_img\"");

        // Imprimir los datos binarios del archivo
        echo $imagen_blob;
        exit;
    } else {
        echo "Archivo no encontrado.";
    }

} else {
    echo "ID de archivo no proporcionado.";
}
?>
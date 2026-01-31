<?php
include '../Modelo/db_connection.php';

if(isset($_POST['CodUsu'])) {
    $CodUsu = $_POST['CodUsu'];
    $NomUsu = $_POST['NomUsu'];
    $ApeUsu = $_POST['ApeUsu'];
    $TelUsu = $_POST['TelUsu'];
    $CorUsu = $_POST['CorUsu'];
    $ConUsu = $_POST['ConUsu'];
    $EstUsu = $_POST['EstUsu'];
    $CodRol = $_POST['CodRol'];

    $sql = "UPDATE usuario SET NomUsu='$NomUsu', ApeUsu='$ApeUsu', TelUsu='$TelUsu', CorUsu='$CorUsu', ConUsu='$ConUsu', EstUsu='$EstUsu', CodRol=$CodRol WHERE CodUsu=$CodUsu";

    if ($conn->query($sql) === TRUE) {
        header("Location: ../Vistas/usuario.php");
        exit();
    } else {
        echo "Error al actualizar usuario: " . $conn->error;
    }
}

?>

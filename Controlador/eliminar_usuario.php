<?php
include '../Modelo/db_connection.php';

if(isset($_GET['CodUsu'])) {
    $CodUsu = $_GET['CodUsu'];

    $sql = "DELETE FROM usuario WHERE CodUsu = $CodUsu";

    if ($conn->query($sql) === TRUE) {
        header("Location: ../Vistas/usuario.php");
    } else {
        echo "Error al eliminar usuario: " . $conn->error;
    }
}

$conn->close();
?>

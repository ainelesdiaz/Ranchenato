<?php
include '../Modelo/db_connection.php';

if (isset($_GET['CodDom'])) {
    $CodDom = $_GET['CodDom'];

    $sql_delete = "DELETE FROM domicilio WHERE CodDom = $CodDom";

    if ($conn->query($sql_delete) === TRUE) {
        header("Location: ../Vistas/domicilio.php");
        exit();
    } else {
        echo "Error al eliminar domicilio: " . $conn->error;
    }
} else {
    echo "ID de domicilio no especificado.";
}

$conn->close();
?>

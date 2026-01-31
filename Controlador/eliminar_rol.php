<?php
include '../Modelo/db_connection.php';

if (isset($_GET['CodRol'])) {
    $CodRol = $_GET['CodRol'];

    $sql = "DELETE FROM rol WHERE CodRol = $CodRol";

    if ($conn->query($sql) === TRUE) {
        header("Location: ../Vistas/roles.php");
        exit();
    } else {
        echo "Error al eliminar rol: " . $conn->error;
    }
}

$conn->close();
?>

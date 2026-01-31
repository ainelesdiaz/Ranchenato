<?php
include '../Modelo/db_connection.php';

if (isset($_GET['CodEmp'])) {
    $CodEmp = $_GET['CodEmp'];

    $sql_delete = "DELETE FROM empleado WHERE CodEmp = $CodEmp";

    if ($conn->query($sql_delete) === TRUE) {
        header("Location: ../Vistas/empleados.php");
        exit();
    } else {
        echo "Error al eliminar empleado: " . $conn->error;
    }
} else {
    echo "ID de empleado no especificado.";
}

$conn->close();
?>

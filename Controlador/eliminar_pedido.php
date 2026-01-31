<?php
include '../Modelo/db_connection.php';

if (isset($_GET['CodPed'])) {
    $CodPed = $_GET['CodPed'];

    $sql_delete = "DELETE FROM Pedido WHERE CodPed = $CodPed";

    if ($conn->query($sql_delete) === TRUE) {
        header("Location: ../Vistas/pedidos.php");
        exit();
    } else {
        echo "Error al eliminar pedido: " . $conn->error;
    }
} else {
    echo "ID de pedido no especificado.";
}

$conn->close();
?>

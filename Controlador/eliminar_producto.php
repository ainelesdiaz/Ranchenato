<?php
include '../Modelo/db_connection.php';

if (isset($_GET['CodPro'])) {
    $CodPro = $_GET['CodPro'];

    $sql_delete = "DELETE FROM Producto WHERE CodPro = $CodPro";

    if ($conn->query($sql_delete) === TRUE) {
        header("Location: ../Vistas/productos.php");
        exit();
    } else {
        echo "Error al eliminar producto: " . $conn->error;
    }
} else {
    echo "ID de producto no especificado.";
}

$conn->close();
?>

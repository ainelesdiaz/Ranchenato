<?php
include '../Modelo/db_connection.php';

if (isset($_POST['CodPed'])) {
    $CodPed = $_POST['CodPed'];
    $FecPed = $_POST['FecPed'];
    $TotPed = $_POST['TotPed'];
    $EstPed = $_POST['EstPed'];
    $CodUsu = $_POST['CodUsu'];

    $sql_update = "UPDATE Pedido SET FecPed=?, TotPed=?, EstPed=?, CodUsu=? WHERE CodPed=?";
    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param("sdsii", $FecPed, $TotPed, $EstPed, $CodUsu, $CodPed);

    if ($stmt->execute()) {
        header("Location: ../Vistas/pedidos.php");
        exit();
    } else {
        echo "Error al actualizar el pedido: " . $conn->error;
    }
} else {
    header("Location: ../Vistas/pedidos.php");
    exit();
}

$stmt->close();
$conn->close();
?>

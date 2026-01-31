<?php
include '../Modelo/db_connection.php';

if (isset($_POST['guardar'])) {
    $CodEmp = $_POST['CodEmp'];
    $DocEmp = $_POST['DocEmp'];
    $NomEmp = $_POST['NomEmp'];
    $ApeEmp = $_POST['ApeEmp'];
    $DirEmp = $_POST['DirEmp'];
    $TelEmp = $_POST['TelEmp'];
    $ConEmp = $_POST['ConEmp'];
    $CodRol = $_POST['CodRol'];

    $sql_update = "UPDATE empleado SET DocEmp='$DocEmp', NomEmp='$NomEmp', ApeEmp='$ApeEmp', DirEmp='$DirEmp', TelEmp='$TelEmp', ConEmp='$ConEmp', CodRol='$CodRol' WHERE CodEmp=$CodEmp";

    if ($conn->query($sql_update) === TRUE) {
        header("Location: ../Vistas/empleados.php");
        exit();
    } else {
        echo "Error al actualizar empleado: " . $conn->error;
    }
} else {
    header("Location: ../Vistas/empleados.php");
    exit();
}

$conn->close();
?>

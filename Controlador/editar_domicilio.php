<?php
session_start();

if (!isset($_SESSION["CodUsu"])) {
    header("Location: login.php");
    exit();
}

include '../Modelo/db_connection.php';
$CodUsu = $_SESSION["CodUsu"];
$sql = "SELECT CorUsu FROM usuario WHERE CodUsu = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $CodUsu);
$stmt->execute();
$stmt->bind_result($usuario);
$stmt->fetch();
$stmt->close();

include "../Modelo/db_connection.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['actualizar'])) {
    $CodDom = $_POST['CodDom'];
    $EstDom = $_POST['EstDom'];
    $DesDom = $_POST['DesDom'];
    $DirDom = $_POST['DirDom'];
    $CodPed = $_POST['CodPed'];
    $CodEmp = $_POST['CodEmp'];

    $sql_update = "UPDATE domicilio SET EstDom = '$EstDom', DesDom = '$DesDom', DirDom = '$DirDom', CodPed = '$CodPed', CodEmp = '$CodEmp' WHERE CodDom = $CodDom";
    
    if ($conn->query($sql_update) === TRUE) {
        header("Location: domicilio.php");
        exit();
    } else {
        echo "Error al actualizar domicilio: " . $conn->error;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['CodDom'])) {
    $CodDom = $_GET['CodDom'];
    
    $sql_select = "SELECT * FROM domicilio WHERE CodDom = $CodDom";
    $result = $conn->query($sql_select);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "No se encontró el domicilio con el código " . $CodDom;
    }
}

$sql_pedidos = "SELECT CodPed FROM Pedido";
$result_pedidos = $conn->query($sql_pedidos);

$sql_empleados = "SELECT CodEmp FROM empleado";
$result_empleados = $conn->query($sql_empleados);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Domicilio</title>
    <style>
        body {
            font-family: 'Gill Sans', 'Gill Sans MT', 'Trebuchet MS', sans-serif;
            margin: 0;
            padding: 0;
            background: #DFCFC7;
            color: white;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background-color: rgba(0, 0, 0, 0.7);
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            border-right: 1px solid white;
            backdrop-filter: blur(15px);
        }

        .sidebar h2 {
            margin-bottom: 20px;
            text-align: center;
        }

        .table-links {
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 100%;
        }

        .table-links a {
            padding: 15px;
            background-color: #333;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            text-align: center;
            transition: background-color 0.3s ease, transform 0.3s ease;
            font-size: 16px;
            font-weight: bold;
        }

        .table-links a:hover {
            background-color: #444;
            transform: translateY(-5px);
        }

        .logout-btn {
            margin-top: auto;
            text-align: center;
            width: 100%;
        }

        .logout-btn button {
            padding: 10px 20px;
            background-color: #555;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.3s ease;
            width: 100%;
        }

        .logout-btn button:hover {
            background-color: #666;
            transform: translateY(-5px);
        }

        .content {
            flex-grow: 1;
            padding: 20px;
        }

        .regresar {
            display: block;
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #ccc;
            text-decoration: none;
        }

        .regresar:hover {
            color: white;
        }

        .container-edit {
            width: 80%;
            margin: 20px auto;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(15px);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        form {
            max-width: 500px;
            margin: 0 auto;
        }

        label, input, select {
            display: block;
            margin-bottom: 15px;
            width: 100%;
            box-sizing: border-box;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[type="submit"] {
            background-color: #333;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #444;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
        <h2>Bienvenido, <?php echo $usuario; ?></h2>
            <div class="table-links">
                <a href="../Vistas/usuario.php">Usuarios</a>
                <a href="../Vistas/roles.php">Roles</a>
                <a href="../Vistas/empleados.php">Empleados</a>
                <a href="../Vistas/productos.php">Productos</a>
                <a href="../Vistas/pedidos.php">Pedidos</a>
                <a href="../Vistas/domicilio.php">Domicilios</a>
            </div>
            <div class="logout-btn">
                <form action="../Controlador/logout.php" method="post">
                    <button type="submit">Cerrar Sesión</button>
                </form>
            </div>
        </div>
        <div class="content">
            <h2>Editar Domicilio</h2>
            <form action="" method="POST">
                <input type="hidden" name="CodDom" value="<?php echo $row['CodDom']; ?>">
                <label for="EstDom">Estado:</label>
                <input type="text" id="EstDom" name="EstDom" value="<?php echo $row['EstDom']; ?>" required>
                <label for="DesDom">Descripción:</label>
                <input type="text" id="DesDom" name="DesDom" value="<?php echo $row['DesDom']; ?>" required>
                <label for="DirDom">Dirección:</label>
                <input type="text" id="DirDom" name="DirDom" value="<?php echo $row['DirDom']; ?>" required>
                <label for="CodPed">Código Pedido:</label>
                <select id="CodPed" name="CodPed" required>
                    <?php
                    if ($result_pedidos->num_rows > 0) {
                        while($row_pedido = $result_pedidos->fetch_assoc()) {
                            if ($row_pedido['CodPed'] == $row['CodPed']) {
                                echo "<option value='".$row_pedido['CodPed']."' selected>".$row_pedido['CodPed']."</option>";
                            } else {
                                echo "<option value='".$row_pedido['CodPed']."'>".$row_pedido['CodPed']."</option>";
                            }
                        }
                    }
                    ?>
                </select>
                <label for="CodEmp">Código Empleado:</label>
                <select id="CodEmp" name="CodEmp" required>
                    <?php
                    if ($result_empleados->num_rows > 0) {
                        while($row_empleado = $result_empleados->fetch_assoc()) {
                            if ($row_empleado['CodEmp'] == $row['CodEmp']) {
                                echo "<option value='".$row_empleado['CodEmp']."' selected>".$row_empleado['CodEmp']."</option>";
                            } else {
                                echo "<option value='".$row_empleado['CodEmp']."'>".$row_empleado['CodEmp']."</option>";
                            }
                        }
                    }
                    ?>
                </select>
                <input type="submit" name="actualizar" value="Actualizar Domicilio">
            </form>
            <a href="../Vistas/domicilio.php" class="regresar">Regresar</a>
        </div>
    </div>
</body>
</html>
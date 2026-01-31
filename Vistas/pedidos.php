<?php
session_start();

// Verificar si el usuario no ha iniciado sesión
if (!isset($_SESSION["CodUsu"])) {
    header("Location: login.php");
    exit();
}

// Obtener el nombre de usuario de la sesión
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

// Manejar la adición de un nuevo pedido
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['agregar'])) {
    $FecPed = $_POST['FecPed'];
    $TotPed = $_POST['TotPed'];
    $EstPed = $_POST['EstPed'];
    $CodUsu = $_POST['CodUsu'];

    $sql_insert = "INSERT INTO Pedido (FecPed, TotPed, EstPed, CodUsu) 
                   VALUES ('$FecPed', '$TotPed', '$EstPed', '$CodUsu')";
    
    if ($conn->query($sql_insert) === TRUE) {
        header("Location: pedidos.php");
        exit();
    } else {
        echo "Error al agregar pedido: " . $conn->error;
    }
}

// Consultar los pedidos existentes
$sql = "SELECT pedido.CodPed, pedido.FecPed, pedido.TotPed, pedido.EstPed, usuario.NomUsu 
        FROM Pedido 
        INNER JOIN usuario ON pedido.CodUsu = usuario.CodUsu";
$result = $conn->query($sql);

$sql_usuarios = "SELECT CodUsu, NomUsu FROM usuario";
$result_usuarios = $conn->query($sql_usuarios);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Pedidos</title>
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
            backdrop-filter: blur(15px);
            border-right: 1px solid white;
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
            background-color: rgba(0, 0, 0, 0.5);
            border-radius: 10px;
            margin: 20px;
            backdrop-filter: blur(15px);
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

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            color: black;
            border-radius: 10px;
            overflow: hidden;
        }

        table, th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        .btn {
            padding: 6px 12px;
            text-decoration: none;
            background-color: #333;
            color: white;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #444;
        }

        .btn-delete {
            background-color: red;
        }

        .btn-delete:hover {
            background-color: darkred;
        }

        .a {
            display: inline-block;
            padding: 10px 20px;
            background-color: #333;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            margin: 20px;
            transition: background-color 0.3s;
            text-align: center;
        }

        .a:hover {
            background-color: #444;
        }

        form {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin-bottom: 20px;
        }

        form input[type="text"],
        form input[type="number"],
        form input[type="date"],
        form select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-right: 10px;
            margin-bottom: 10px;
            width: 200px;
        }

        form input[type="submit"] {
            background-color: #333;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        form input[type="submit"]:hover {
            background-color: #444;
        }
    </style>
</head>
<body>
    <div  class="container">
        <div class="sidebar">
            <h2>Bienvenido, <?php echo $usuario; ?></h2>
            <div class="table-links">
                <a href="usuario.php">Usuarios</a>
                <a href="roles.php">Roles</a>
                <a href="empleados.php">Empleados</a>
                <a href="productos.php">Productos</a>
                <a href="pedidos.php">Pedidos</a>
                <a href="domicilio.php">Domicilios</a>
            </div>
            <div class="logout-btn">
                <form action="../Controlador/logout.php" method="post">
                    <button type="submit">Cerrar Sesión</button>
                </form>
            </div>
        </div>
        <div class="content">
        
            <h2>Lista de Pedidos</h2>

            <table>
                <tr>
                    <th>Código</th>
                    <th>Fecha</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Usuario</th>
                    <th>Acciones</th>
                </tr>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>".$row["CodPed"]."</td>";
                        echo "<td>".$row["FecPed"]."</td>";
                        echo "<td>".$row["TotPed"]."</td>";
                        echo "<td>".$row["EstPed"]."</td>";
                        echo "<td>".$row["NomUsu"]."</td>";
                        echo "<td>
                                <a href='../Controlador/editar_pedido.php?CodPed=".$row["CodPed"]."' class='btn'>Editar</a>
                                <a href='../Controlador/eliminar_pedido.php?CodPed=".$row["CodPed"]."' class='btn btn-delete'>Eliminar</a>
                            </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No se encontraron pedidos.</td></tr>";
                }
                $conn->close();
                ?>
            </table>
            <br>
            <form action="" method="post">
                <input type="date" name="FecPed" required>
                <input type="number" name="TotPed" placeholder="Total Pedido" step="0.01" required>
                <input type="text" name="EstPed" placeholder="Estado Pedido" required>
                <select name="CodUsu" required>
                    <?php
                    if ($result_usuarios->num_rows > 0) {
                        while($row_usuario = $result_usuarios->fetch_assoc()) {
                            echo "<option value='".$row_usuario['CodUsu']."'>".$row_usuario['NomUsu']."</option>";
                        }
                    }
                    ?>
                </select>
                <input type="submit" name="agregar" value="Agregar Pedido">
            </form>
            <br>
            <a href="../Vistas/home_admin.php" class="a">Regresar</a>
        </div>
    </div>
</body>
</html>


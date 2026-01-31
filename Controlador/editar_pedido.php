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
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración</title>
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
        input[type="number"],
        input[type="date"],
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
            <div class="container-edit">
                <h2>Editar Pedido</h2>

                <?php
                include '../Modelo/db_connection.php';

                if(isset($_GET['CodPed'])) {
                    $CodPed = $_GET['CodPed'];
                    
                    $sql = "SELECT * FROM Pedido WHERE CodPed = $CodPed";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                ?>

                <form action="../Controlador/actualizar_pedido.php" method="post">
                    <input type="hidden" name="CodPed" value="<?php echo $row['CodPed']; ?>">
                    <label for="FecPed">Fecha:</label>
                    <input type="date" id="FecPed" name="FecPed" value="<?php echo $row['FecPed']; ?>" required>

                    <label for="TotPed">Total:</label>
                    <input type="number" id="TotPed" name="TotPed" value="<?php echo $row['TotPed']; ?>" step="0.01" required>

                    <label for="EstPed">Estado:</label>
                    <input type="text" id="EstPed" name="EstPed" value="<?php echo $row['EstPed']; ?>" required>

                    <label for="CodUsu">Usuario:</label>
                    <select id="CodUsu" name="CodUsu" required>
                        <?php
                        $sql_usuarios = "SELECT CodUsu, NomUsu FROM usuario";
                        $result_usuarios = $conn->query($sql_usuarios);
                        if ($result_usuarios->num_rows > 0) {
                            while ($row_usuario = $result_usuarios->fetch_assoc()) {
                                $selected = $row_usuario['CodUsu'] == $row['CodUsu'] ? 'selected' : '';
                                echo "<option value='" . $row_usuario['CodUsu'] . "' $selected>" . $row_usuario['NomUsu'] . "</option>";
                            }
                        }
                        ?>
                    </select>

                    <input type="submit" class="a" value="Guardar Cambios">
                </form>
                <br>
                <a href="../Vistas/pedidos.php" class="regresar">Regresar</a>
                <?php
                } else {
                    echo "No se encontró el pedido con el código " . $CodPed;
                }
            } else {
                echo "ID de pedido no especificado.";
            }
            $conn->close();
            ?>
        </div>
    </div>
</div>
</body>
</html>


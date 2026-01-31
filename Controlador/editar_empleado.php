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
                <h2>Editar Empleado</h2>

                <?php
                include '../Modelo/db_connection.php';

                if(isset($_GET['CodEmp'])) {
                    $CodEmp = $_GET['CodEmp'];
                    
                    $sql = "SELECT * FROM empleado WHERE CodEmp = $CodEmp";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                ?>

                <form action="../Controlador/actualizar_empleado.php" method="post">
                    <input type="hidden" name="CodEmp" value="<?php echo $row['CodEmp']; ?>">
                    <label for="DocEmp">Documento:</label>
                    <input type="text" id="DocEmp" name="DocEmp" value="<?php echo $row['DocEmp']; ?>" required>

                    <label for="NomEmp">Nombre:</label>
                    <input type="text" id="NomEmp" name="NomEmp" value="<?php echo $row['NomEmp']; ?>" required>

                    <label for="ApeEmp">Apellido:</label>
                    <input type="text" id="ApeEmp" name="ApeEmp" value="<?php echo $row['ApeEmp']; ?>" required>

                    <label for="DirEmp">Dirección:</label>
                    <input type="text" id="DirEmp" name="DirEmp" value="<?php echo $row['DirEmp']; ?>" required>

                    <label for="TelEmp">Teléfono:</label>
                    <input type="text" id="TelEmp" name="TelEmp" value="<?php echo $row['TelEmp']; ?>" required>

                    <label for="ConEmp">Contraseña:</label>
                    <input type="password" id="ConEmp" name="ConEmp" value="<?php echo $row['ConEmp']; ?>" required>

                    <label for="CodRol">Rol:</label>
                    <select id="CodRol" name="CodRol" required>
                        <?php
                        $sql_roles = "SELECT * FROM rol";
                        $result_roles = $conn->query($sql_roles);
                        while ($row_rol = $result_roles->fetch_assoc()) {
                            if ($row_rol['CodRol'] == $row['CodRol']) {
                                echo "<option value='".$row_rol['CodRol']."' selected>".$row_rol['NomRol']."</option>";
                            } else {
                                echo "<option value='".$row_rol['CodRol']."'>".$row_rol['NomRol']."</option>";
                            }
                        }
                        ?>
                    </select>

                    <input type="submit" name="guardar" class="a" value="Guardar Cambios">
                </form>
                <a href="../Vistas/empleados.php" class="regresar">Regresar</a>
                <?php
                } else {
                    echo "No se encontró el empleado con el código " . $CodEmp;
                }
                }

                $conn->close();
                ?>
            </div>
        </div>
    </div>
    </body>
</html>


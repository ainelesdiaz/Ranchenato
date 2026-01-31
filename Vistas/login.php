<?php
session_start();
include '../Modelo/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $CorUsu = $_POST['CorUsu'];
    $ConUsu = $_POST['ConUsu'];

    $sql = "SELECT CodUsu, NomUsu, ApeUsu, ConUsu, CodRol, EstUsu FROM usuario WHERE CorUsu = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $CorUsu);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($CodUsu, $NomUsu, $ApeUsu, $stored_password, $CodRol, $EstUsu);
        $stmt->fetch();

        if ($EstUsu == 'inactivo') {
            echo "Error de iniciar sesión: cuenta inhabilitada.";
        } elseif ($ConUsu == $stored_password) {
            $_SESSION['CodUsu'] = $CodUsu;
            $_SESSION['NomUsu'] = $NomUsu;
            $_SESSION['ApeUsu'] = $ApeUsu;
            $_SESSION['CodRol'] = $CodRol;

            if ($CodRol == '2') {
                header("Location: home_admin.php");
            } else {
                header("Location: ../index.php");
            }
            exit();
        } else {
            echo "Contraseña incorrecta.";
        }
    } else {
        echo "Correo no registrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 10px;
            font-family: 'Gill Sans', 'Gill Sans MT','Trebuchet MS', sans-serif;
            background: url(../Vistas/Imagenes/fondobeige.jpg);
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            
        }
        .logo {
            display: flex;
            align-items: center;
            margin-right: 10px;
        }
        a {
            text-decoration: none;
        }
        nav {
            padding-right: 10px;
        }
        .link {
            border: 1px #540F17 solid;
            padding: 10px;
            border-radius: 10px;
            filter: opacity(50%);
        }
        .link:hover {
            filter: opacity(100%);
        }
        form {
            width: 400px;
            background: #540F17;
            border: 0.5px #540F17 solid;
            margin: auto;
            margin-top: 100px;
            padding: 20px;
            border-radius: 10px;
            color: #FDF5E5;
        }
        .input {
            width: 95%;
            background: transparent;
            padding: 10px;
            border-radius: 2px;
            border: none;
            border-bottom: 2px solid #FDF5E5;
            color: #FDF5E5;
        }
        .input::placeholder {
            color: #FDF5E5;
            filter: opacity(70%);
        }
        .boton {
            width: 30%;
            background: transparent;
            border-radius: 10px;
            padding: 10px;
            border: 1px solid #FDF5E5;
            filter: opacity(100%);
            color: #FDF5E5;
        }
        .boton:hover {
            filter: opacity(50%);
        }
        .link2:hover {
            color: red;
        }
    </style>
    <title>Login</title>
</head>
<body>
    <header>
        <a href="../index.php" class="logo" style="color: white;">
            <img width="100px" style="padding: 15px; border-radius: 100%;" src="../Vistas/Imagenes/logofinal.jpg" alt="logo">
            <h2 class="nombre">Ranchenato</h2>
        </a>
        <nav class="links">
            <a style="color: white;" href="" class="link">Contacto</a>
            &nbsp;
            <a style="color: white;" href="" class="link">Catalogo</a>
            &nbsp;
            <?php if(isset($_SESSION['NomUsu']) && isset($_SESSION['ApeUsu'])): ?>
                <a style="color: white;" href="../Controlador/logout.php" class="link">Cerrar sesión</a>
            <?php else: ?>
                <a style="color: white;" href="login.php" class="link">Iniciar sesión</a>
            <?php endif; ?>
            &nbsp;
        </nav>
    </header>

    <br>

    <div class="contenido">
        <form action="" method="POST">
            <center><h1>LOGIN</h1></center>
            <input type="email" name="CorUsu" placeholder="INGRESE CORREO" class="input" required>
            <br><br>
            <input type="password" name="ConUsu" placeholder="INGRESE CONTRASEÑA" class="input" required>
            <br><br>
            <center><button type="submit" class="boton">Ingresar</button></center>
            <p>¿No tienes cuenta? <a href="../Vistas/register.php" class="link2">Registrarse</a></p>
        </form>
    </div>
</body>
</html>

<?php
session_start();
include '../Modelo/db_connection.php';

if (!isset($_SESSION['CodUsu'])) {
    header("Location: ../Vistas/login.php");
    exit();
}

$CodUsu = $_SESSION['CodUsu'];
$sql = "SELECT NomUsu, ApeUsu, CorUsu, EstUsu FROM usuario WHERE CodUsu = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $CodUsu);
$stmt->execute();
$stmt->bind_result($NomUsu, $ApeUsu, $CorUsu, $EstUsu);
$stmt->fetch();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $NomUsu = $_POST['NomUsu'];
    $ApeUsu = $_POST['ApeUsu'];
    $CorUsu = $_POST['CorUsu'];

    $update_sql = "UPDATE usuario SET NomUsu = ?, ApeUsu = ?, CorUsu = ? WHERE CodUsu = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("sssi", $NomUsu, $ApeUsu, $CorUsu, $CodUsu);
    if ($update_stmt->execute()) {
        $_SESSION['NomUsu'] = $NomUsu;
        $_SESSION['ApeUsu'] = $ApeUsu;
        $update_message = "Información actualizada correctamente.";
    } else {
        $update_error = "Error al actualizar la información.";
    }
    $update_stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['change_password'])) {
    $new_password = $_POST['new_password'];

    $update_password_sql = "UPDATE usuario SET ConUsu = ? WHERE CodUsu = ?";
    $update_password_stmt = $conn->prepare($update_password_sql);
    $update_password_stmt->bind_param("si", $new_password, $CodUsu);
    if ($update_password_stmt->execute()) {
        $password_message = "Contraseña actualizada correctamente.";
    } else {
        $password_error = "Error al actualizar la contraseña.";
    }
    $update_password_stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['disable'])) {
    $disable_sql = "UPDATE usuario SET EstUsu = 'inactivo' WHERE CodUsu = ?";
    $disable_stmt = $conn->prepare($disable_sql);
    $disable_stmt->bind_param("i", $CodUsu);
    if ($disable_stmt->execute()) {
        session_destroy();
        header("Location: ../index.php");
        exit();
    } else {
        $disable_error = "Error al inhabilitar la cuenta.";
    }
    $disable_stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    $delete_sql = "DELETE FROM usuario WHERE CodUsu = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("i", $CodUsu);
    if ($delete_stmt->execute()) {
        session_destroy();
        header("Location: ../index.php");
        exit();
    } else {
        $delete_error = "Error al eliminar la cuenta.";
    }
    $delete_stmt->close();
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
            font-family: 'Gill Sans', 'Gill Sans MT', 'Trebuchet MS', sans-serif;
            background: #DFCFC7;
            display: flex;
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 10px;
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
            backdrop-filter: blur(15px);
            border: 1px white solid;
            padding: 10px;
            border-radius: 10px;
            filter: opacity(50%);
        }
        .link:hover {
            filter: opacity(100%);
        }
        .menu {
            width: 200px;
            padding: 10px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            height: 100vh;
            position: fixed;
        }
        .menu a {
            display: block;
            color: white;
            padding: 10px;
            margin-bottom:
            5px;
            border-radius: 5px;
        }
        .menu a:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        .content {
            margin-left: 220px;
            padding: 20px;
            color: white;
            width: 80%;
        }
        .form-container {
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(15px);
            border: 0.5px white solid;
            padding: 20px;
            border-radius: 10px;
            color: white;
        }
        .input {
            width: 95%;
            background: transparent;
            padding: 10px;
            border-radius: 2px;
            border: none;
            border-bottom: 2px solid white;
            color: white;
        }
        .input::placeholder {
            color: white;
            filter: opacity(70%);
        }
        .button {
            background: transparent;
            border-radius: 10px;
            padding: 10px;
            border: 1px solid white;
            filter: opacity(100%);
            color: white;
        }
        .button:hover {
            filter: opacity(50%);
        }
        .terms {
            margin-top: 20px;
            border: 1px solid white;
            padding: 10px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.1);
        }
    </style>
    <title>Mi Cuenta</title>
</head>
<body>
    <div class="menu">
        <h2>Mi Cuenta</h2>
        <a href="?section=info">Información de la Cuenta</a>
        <a href="?section=edit">Editar Cuenta</a>
        <a href="?section=disable">Inhabilitar Cuenta</a>
        <a href="?section=delete">Eliminar Cuenta</a>
        <a href="logout.php">Cerrar Sesión</a>
    </div>
    <div class="content">
        <?php
        if (isset($_GET['section']) && $_GET['section'] == 'edit') {
        ?>
        <div class="form-container">
            <h1>Editar Información</h1>
            <form action="" method="POST">
                <label for="NomUsu">Nombre:</label>
                <input type="text" id="NomUsu" name="NomUsu" value="<?php echo $NomUsu; ?>" class="input" required>
                <br><br>
                <label for="ApeUsu">Apellido:</label>
                <input type="text" id="ApeUsu" name="ApeUsu" value="<?php echo $ApeUsu; ?>" class="input" required>
                <br><br>
                <label for="CorUsu">Correo:</label>
                <input type="email" id="CorUsu" name="CorUsu" value="<?php echo $CorUsu; ?>" class="input" required>
                <br><br>
                <label for="ConUsu">Contraseña:</label>
                <input type="password" id="ConUsu" name="ConUsu" class="input" required>
                <br><br>
                <button type="submit" name="update" class="button">Actualizar</button>
            </form>
            <?php if (isset($update_message)) { ?>
                <p><?php echo $update_message; ?></p>
            <?php } ?>
            <?php if (isset($update_error)) { ?>
                <p><?php echo $update_error; ?></p>
            <?php } ?>
        </div>
        <?php
        } elseif (isset($_GET['section']) && $_GET['section'] == 'disable') {
        ?>
        <div class="form-container">
            <h1>Inhabilitar Cuenta</h1>
            <form action="" method="POST">
                <p>¿Estás seguro de que deseas inhabilitar tu cuenta? Esta acción te impedirá iniciar sesión.</p>
                <p>Además, tendrás que contactar a un asesor para activar de nuevo tu cuenta.</p>
                <button type="submit" name="disable" class="button">Inhabilitar Cuenta</button>
            </form>
            <?php if (isset($disable_error)) { ?>
                <p><?php echo $disable_error; ?></p>
            <?php } ?>
        </div>
        <?php
        } elseif (isset($_GET['section']) && $_GET['section'] == 'delete') {
        ?>
        <div class="form-container">
            <h1>Eliminar Cuenta</h1>
            <form action="" method="POST">
                <p>¿Estás seguro de que deseas eliminar tu cuenta? Esta acción no se puede deshacer.</p>
                <button type="submit" name="delete" class="button">Eliminar Cuenta</button>
            </form>
            <?php if (isset($delete_error)) { ?>
                <p><?php echo $delete_error; ?></p>
            <?php } ?>
        </div>
        <?php
        } elseif (isset($_GET['section']) && $_GET['section'] == 'terms') {
        ?>
        <div class="form-container">
            <h1>Términos y Condiciones</h1>
            <div class="terms">
                <p>Aquí van los términos y condiciones del servicio.</p>
                <p>Bienvenido a nuestro sitio web. Si continúas navegando y utilizando este sitio, aceptas cumplir y estar sujeto a los siguientes términos y condiciones de uso, que junto con nuestra política de privacidad rigen nuestra relación contigo en relación con este sitio web. Si no estás de acuerdo con alguna parte de estos términos y condiciones, por favor no utilices nuestro sitio web.</p>
                <p>El término "nosotros" se refiere al propietario del sitio web cuya información de contacto se encuentra disponible en la sección correspondiente de este sitio web.</p>
                <p>El uso de este sitio web está sujeto a las siguientes condiciones de uso:</p>
                <ul>
                    <li>El contenido de las páginas de este sitio web es solo para tu información general y uso. Está sujeto a cambios sin previo aviso.</li>
                    <br>
                    <li>Ni nosotros ni ningún tercero proporcionamos garantía alguna en cuanto a la exactitud, puntualidad, rendimiento, integridad o idoneidad de la información y los materiales encontrados u ofrecidos en este sitio web para un propósito particular. Reconoces que dicha información y materiales pueden contener inexactitudes o errores y que excluimos expresamente la responsabilidad por tales inexactitudes o errores en la máxima medida permitida por la ley.</li>
                    <br>
                    <li>Tu uso de cualquier información o material en este sitio web es bajo tu propio riesgo, y no seremos responsables. Es tu responsabilidad asegurarte de que cualquier producto, servicio o información disponible a través de este sitio web satisfaga tus necesidades específicas.</li>
                    <br>
                    <li>Este sitio web contiene material que nos pertenece o que tenemos licencia para su uso. Este material incluye, entre otros, el diseño, la disposición, el aspecto, la apariencia y los gráficos. Queda prohibida la reproducción no autorizada de este material, que está sujeto a las leyes de propiedad intelectual.</li>
                    <br>
                    <li>Todas las marcas registradas reproducidas en este sitio web, que no son propiedad o están autorizadas por el operador, son reconocidas en el sitio web.</li>
                    <br>
                    <li>El uso no autorizado de este sitio web puede dar lugar a una reclamación por daños y perjuicios y/o ser un delito penal.</li>
                    <br>
                    <li>De vez en cuando, este sitio web también puede incluir enlaces a otros sitios web. Estos enlaces se proporcionan para tu conveniencia para proporcionar más información. No significa que respaldemos los sitios web. No tenemos responsabilidad por el contenido de los sitios web enlazados.</li>
                    <br>
                    <li>Tu uso de este sitio web y cualquier disputa que surja de dicho uso del sitio web está sujeto a las leyes de Colombia.</li>
                </ul>
                <p>El uso de este sitio web y cualquier disputa que surja de dicho uso del sitio web está sujeto a las leyes de Colombia.</p>
            </div>
        </div>
        <?php
        } else {
        ?>
        <div class="form-container">
            <h1>Información de la Cuenta</h1>
            <p><strong>Nombre:</strong> <?php echo $NomUsu; ?></p>
            <p><strong>Apellido:</strong> <?php echo $ApeUsu; ?></p>
            <p><strong>Correo:</strong> <?php echo $CorUsu; ?></p>
            <p><strong>Estado:</strong> <?php echo $EstUsu; ?></p>
            <a href="?section=terms" color:white;>Ver Términos y Condiciones</a>
        </div>
        <?php
        }
        ?>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>

        body{
            margin: 10px;
            font-family: 'Gill Sans', 'Gill Sans MT','Trebuchet MS', sans-serif;

            background: url(../Vistas/Imagenes/background.jpg);
        }

        header{
            display: flex;
            justify-content: space-between;
            align-items: center;

        }
        .logo{
            display: flex;
            align-items: center;
            margin-right: 10px;
        }

        a{
            text-decoration: none;
        }
        nav{
            padding-right: 10px;
        }

        .link{
            
            backdrop-filter: blur(15px);
            border: 1px white solid;

            padding: 10px;
            border-radius: 10px;
            filter: opacity(50%);

        }

        .link:hover{
            
            filter: opacity(100%);

        }

        /* END BANNER */

        /* FORM */

        form{
            width: 400px;
            
            backdrop-filter: blur(15px);
            border: 2px white solid;

            margin: auto;
            margin-top: 100px;
            padding: 20px;
            border-radius: 10px;
            color: white;
        }

        .input{
            width: 95%;
            
            background: transparent;
            padding: 10px;
            border-radius: 2px;
            border-color: black;
            color: white;
            border: none;
            border-bottom: 2px solid white;
        }

        .input::placeholder{
            color: white;
            filter: opacity(70%);
        }
        .boton{
            width: 30%;

            background: transparent;
            border-radius: 10px;
            padding: 10px;
            border: 1px solid white;

            filter: opacity(100%);
            color: white;
        }

        .boton:hover{
            filter: opacity(50%);
        }

        .link2:hover{
            color: red;
        }
    </style>
    <title>Register</title>
</head>
<body>
    <header>
        <a href="../index.php" class="logo" style="color: white;">
            <img width="100px" style="padding: 15px; border-radius: 100%;" src="../Vistas/Imagenes/logo.jpg" alt="logo">
            <h2 class="nombre" >Ranchenato</h2>
        </a>
        <nav class="links">
            <a style="color: white;" href="" class="link">Contacto</a>
            &nbsp;
            <a style="color: white;" href="" class="link">Catalogo</a>
            &nbsp;
            <a style="color: white;" href="login.php" class="link">Mi cuenta</a>
            &nbsp;
        </nav>
    </header>

    <br>

    <div class="contenido">
    <form action="" method="POST">
        <center><h1>REGISTER</h1></center>
        <input type="text" name="NomUsu" placeholder="INGRESE NOMBRE" class="input" required>
        <br><br>
        <input type="text" name="ApeUsu" placeholder="INGRESE APELLIDO" class="input" required>
        <br><br>
        <input type="text" name="TelUsu" placeholder="INGRESE NUMERO DE CELULAR" class="input" required>
        <br><br>
        <input type="email" name="CorUsu" placeholder="INGRESE CORREO" class="input" required>
        <br><br>
        <input type="password" name="ConUsu" placeholder="INGRESE CONTRASEÑA" class="input" required>
        <p>¿Ya tienes cuenta? <a href="login.php" class="link2">Login</a></p>
        <center><button type="submit" class="boton">Ingresar</button></center>

        <?php
        include '../Modelo/db_connection.php';

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $NomUsu = $_POST['NomUsu'];
            $ApeUsu = $_POST['ApeUsu'];
            $TelUsu = $_POST['TelUsu'];
            $CorUsu = $_POST['CorUsu'];
            $ConUsu = $_POST['ConUsu'];

            $CodRol = '1'; 
            $EstUsu = 'Activo';  

            $sql = "INSERT INTO usuario (NomUsu, ApeUsu, TelUsu, CorUsu, ConUsu, EstUsu, CodRol) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssss", $NomUsu, $ApeUsu, $TelUsu, $CorUsu, $ConUsu, $EstUsu, $CodRol);

            if ($stmt->execute()) {
                echo "Registro exitoso!";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }

            $stmt->close();
            $conn->close();
        }
        ?>


    </form>
    </div>
</body>
</html>
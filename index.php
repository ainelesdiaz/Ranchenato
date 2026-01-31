<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>

        body{
            margin: 10px;
            font-family: 'Gill Sans', 'Gill Sans MT','Trebuchet MS', sans-serif;
            background: #1A120D;
        }

        header{
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 10px;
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

        .img{
            border-radius: 50px;
        }

        /* Catalogo */

        .container{
            position: relative;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr 1fr;
            gap: 1em;
            width: 700px;
            height: 500px;
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
            transition: all 400ms;
            padding-left: 290px;
        }
        .box{
            position: relative;
            background: var(--img) center center;
            background-size: cover;
            transition: all 400ms;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-grow: 1;
            flex-basis: 200;
        }
        .box::after{
            content: attr(data-text);
            position: absolute;
            bottom: 20px;
            background: #000;
            color: #fff;
            padding: 10px 10px 10px 14px;
            letter-spacing: 4px;
            text-transform: uppercase;
            transform: translateY(60px);
            opacity: 0;
            transition: all 400ms;
        }

        .container:hover .box{
            filter: grayscale(100%) opacity(24%);
        }

        .box:hover::after{
            transform: translateY(0);
            opacity: 1;
            transition-delay: 400ms;
        }

        .container .box:hover{
            filter: grayscale(0%) opacity(100%);
        }

        .box:nth-child(odd){
            transform: translateY(-16px);
        }

        .box:nth-child(even){
            transform: translateY(16);
        }

    </style>
    <title>Ranchenato</title>
</head>
<body>
    <header>
        <a href="index.php" class="logo" style="color: white;">
            <img width="100px" style="padding: 15px; border-radius: 100%;" src="./Vistas/Imagenes/logo.jpg" alt="logo">
            <h2 class="nombre">Ranchenato</h2>
        </a>
        <nav class="links">
            <?php if(isset($_SESSION['NomUsu']) && isset($_SESSION['ApeUsu'])): ?>
                <p style="color: white;">Bienvenid@, <a href="./Controlador/micuenta.php" style="color: white;"><?php echo $_SESSION['NomUsu'] . ' ' . $_SESSION['ApeUsu']; ?></a> | <a href="./Controlador/logout.php" style="color: white;">Cerrar sesión</a></p>
            <?php else: ?>
                <a style="color: white;" href="" class="link">Contacto</a>
                &nbsp;
                <a style="color: white;" href="" class="link">Catálogo</a>
                &nbsp;
                <a style="color: white;" href="./Vistas/login.php" class="link">Iniciar sesión</a>
                &nbsp;
            <?php endif; ?>
        </nav>
    </header>
    <center><h1 style="color: white;">CATÁLOGO</h1></center>
    <br>
    <div class="container">
        <div class="box box-1" data-text="Vinos">
            <a href=""><img src="./Vistas/Imagenes/vino.jpg" width="250px" class="img"></a>
        </div>
        <div class="box box-2" data-text="Whisky">
            <a href=""><img src="./Vistas/Imagenes/whisky.jpg" width="250px" class="img"></a>
        </div>
        <div class="box box-3" data-text="Vodka">
            <a href=""><img src="./Vistas/Imagenes/vodka.jpg" width="250px" class="img"></a>
        </div>
        <div class="box box-4" data-text="Ron">
            <a href=""><img src="./Vistas/Imagenes/ron.jpg" width="250px" class="img"></a>
        </div>
        <div class="box box-5" data-text="Tequila">
            <a href=""><img src="./Vistas/Imagenes/tequila.jpg" width="250px" class="img"></a>
        </div>
    </div>
</body>
</html>

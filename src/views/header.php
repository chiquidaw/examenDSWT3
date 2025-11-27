<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <h1 class="site-title">Talleres</h1>
            <nav class="navbar">
                <div class="nav-left">
                    <a href="/">Inicio</a>
                    <a href="workshopList.php">Talleres</a>
                    <a href="userList.php">Usuarios</a>
                </div>
                <div class="nav-right">
                    <?php if ($user) {
                        printf('<span class="user-name">Hola, %s</span>', $user->getUsername()); 
                        echo '<a href="logout.php">Cerrar sesión</a>';
                    } else {
                        echo '<span class="user-name">Hola, Amigo</span>';
                        echo '<li><a href="login.php">Login</a></li>';
                    }
                    ?> 
                </div>
            </nav>
        </div>
    </header>

    <main class="content container">
        <section class="session">
            <h2 class="session-title"><?= $titulo ?></h2>
            <div class="session-body">
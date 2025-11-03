<?php
session_start();

// --- Cierre de sesión ---
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// --- Datos de usuarios simulados ---
$usuarios = [
    "adriel" => ["password" => "1234", "rol" => "Administrador"],
    "user" => ["password" => "abcd", "rol" => "Usuario"]
];

// --- Variables ---
$error = "";
$mensaje = "";

// --- Proceso de login ---
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = strtolower(trim($_POST["usuario"] ?? ""));
    $password = trim($_POST["password"] ?? "");

    if (isset($usuarios[$usuario]) && $usuarios[$usuario]["password"] === $password) {
        $_SESSION["usuario"] = $usuario;
        $_SESSION["rol"] = $usuarios[$usuario]["rol"];
        $_SESSION["inicio"] = date("Y-m-d H:i:s");
        header("Location: login.php");
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login - Sistema PHP</title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        background: #0d1117;
        color: #c9d1d9;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100vh;
        margin: 0;
    }
    .container {
        background: #161b22;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 0 15px rgba(255, 255, 255, 0.05);
        width: 340px;
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #58a6ff;
    }
    input[type="text"], input[type="password"] {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border: none;
        border-radius: 6px;
        background: #21262d;
        color: #fff;
    }
    button {
        width: 100%;
        padding: 10px;
        border: none;
        background: #238636;
        color: white;
        border-radius: 6px;
        cursor: pointer;
        transition: background 0.2s;
    }
    button:hover { background: #2ea043; }
    .error { color: #f85149; text-align: center; }
    .logout {
        display: inline-block;
        background: #da3633;
        padding: 8px 14px;
        border-radius: 6px;
        color: white;
        text-decoration: none;
        margin-top: 10px;
    }
</style>
</head>
<body>

<div class="container">
<?php if (!isset($_SESSION["usuario"])): ?>
    <h2>Iniciar sesión</h2>
    <?php if ($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
    <form method="POST" action="">
        <input type="text" name="usuario" placeholder="Usuario" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Entrar</button>
    </form>
<?php else: ?>
    <h2>Bienvenido, <?= htmlspecialchars($_SESSION["usuario"]) ?> 👋</h2>
    <p><strong>Rol:</strong> <?= $_SESSION["rol"] ?></p>
    <p><strong>Sesión iniciada el:</strong> <?= $_SESSION["inicio"] ?></p>
    <p>Este es tu panel privado. Aquí podrías ver tus configuraciones o reportes personales.</p>
    <a class="logout" href="?logout=1">Cerrar sesión</a>
<?php endif; ?>
</div>

</body>
</html>

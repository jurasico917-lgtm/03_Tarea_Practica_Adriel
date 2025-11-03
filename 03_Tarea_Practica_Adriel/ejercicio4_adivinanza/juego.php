<?php
session_start();
if(!isset($_SESSION['numero'])){
    $_SESSION['numero'] = rand(1,10);
}
$mensaje = "";
if($_SERVER['REQUEST_METHOD']=='POST'){
    $intento = $_POST['intento'];
    if($intento == $_SESSION['numero']){
        $mensaje = "🎉 ¡Correcto! Era el número ".$_SESSION['numero'];
        unset($_SESSION['numero']);
    } else {
        $mensaje = "❌ Incorrecto. Intenta otra vez.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Juego de Adivinanzas</title>
<style>
body {
    background: #edf2f7;
    font-family: 'Segoe UI', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
form {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    text-align: center;
}
input {
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    width: 80px;
    margin-top: 10px;
}
button {
    margin-top: 10px;
    padding: 8px 16px;
    border: none;
    background: #2b2d42;
    color: white;
    border-radius: 6px;
}
</style>
</head>
<body>
<form method="POST">
<h2>🔢 Adivina el número (1–10)</h2>
<input type="number" name="intento" required>
<br><button type="submit">Intentar</button>
<p><?php echo $mensaje; ?></p>
</form>
</body>
</html>

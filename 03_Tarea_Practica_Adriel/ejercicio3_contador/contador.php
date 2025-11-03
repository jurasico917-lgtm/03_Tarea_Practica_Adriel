<?php
$archivo = "visitas.txt";
if(!file_exists($archivo)) file_put_contents($archivo, "0");
$visitas = (int)file_get_contents($archivo);
$visitas++;
file_put_contents($archivo, $visitas);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Contador de Visitas</title>
<style>
body {
    background: #fafafa;
    font-family: 'Segoe UI', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
div {
    background: white;
    padding: 30px 60px;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    text-align: center;
}
h2 { color: #2b2d42; }
</style>
</head>
<body>
<div>
<h2>👁️ Contador de Visitas</h2>
<p>Total de visitas: <strong><?php echo $visitas; ?></strong></p>
</div>
</body>
</html>

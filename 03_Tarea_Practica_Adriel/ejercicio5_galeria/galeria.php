<?php
$dir = "img";
$imagenes = glob($dir . "/*.{jpg,png,jpeg,webp}", GLOB_BRACE);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Galería</title>
<style>
body {
    background: #f8fafc;
    font-family: 'Segoe UI', sans-serif;
    text-align: center;
    padding: 40px;
}
.galeria {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 20px;
    margin-top: 30px;
}
img {
    width: 100%;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.1);
    transition: 0.3s;
}
img:hover {
    transform: scale(1.05);
}
</style>
</head>
<body>
<h2>🖼️ Galería de Imágenes</h2>
<div class="galeria">
<?php foreach($imagenes as $img): ?>
<img src="<?php echo $img; ?>" alt="">
<?php endforeach; ?>
</div>
</body>
</html>

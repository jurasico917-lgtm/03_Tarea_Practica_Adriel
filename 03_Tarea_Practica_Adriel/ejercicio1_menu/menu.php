<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Menú Desplegable</title>
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    background: linear-gradient(135deg, #f6f7fb, #e9eef5);
}
nav {
    background-color: #2b2d42;
    color: white;
    display: flex;
    justify-content: center;
    padding: 14px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
ul {
    list-style: none;
    display: flex;
    gap: 40px;
}
li {
    position: relative;
    cursor: pointer;
}
.submenu {
    display: none;
    position: absolute;
    top: 35px;
    background: white;
    color: #333;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    border-radius: 8px;
    overflow: hidden;
}
.submenu li {
    padding: 10px 20px;
    transition: 0.3s;
}
.submenu li:hover {
    background: #f3f3f3;
}
li:hover > .submenu {
    display: block;
}
</style>
</head>
<body>
<nav>
<ul>
    <li>Productos
        <ul class="submenu">
            <li>Teclados</li>
            <li>Mouse</li>
            <li>Auriculares</li>
        </ul>
    </li>
    <li>Servicios
        <ul class="submenu">
            <li>Soporte</li>
            <li>Garantías</li>
        </ul>
    </li>
    <li>Contacto</li>
</ul>
</nav>
</body>
</html>

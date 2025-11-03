<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Formulario de Contacto</title>
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(120deg, #dfe9f3, #ffffff);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
form {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    width: 340px;
}
input, textarea {
    width: 100%;
    margin-top: 10px;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
}
button {
    margin-top: 15px;
    width: 100%;
    background: #2b2d42;
    color: white;
    border: none;
    padding: 10px;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
}
button:hover {
    background: #3a3d5a;
}
</style>
<script>
function validar(){
    let nombre=document.getElementById("nombre").value.trim();
    let correo=document.getElementById("correo").value.trim();
    let mensaje=document.getElementById("mensaje").value.trim();
    if(!nombre||!correo||!mensaje){
        alert("Por favor completa todos los campos.");
        return false;
    }
    alert("Formulario enviado correctamente ✅");
    return true;
}
</script>
</head>
<body>
<form onsubmit="return validar()">
<h2>Contacto</h2>
<input type="text" id="nombre" placeholder="Nombre">
<input type="email" id="correo" placeholder="Correo">
<textarea id="mensaje" placeholder="Mensaje" rows="4"></textarea>
<button type="submit">Enviar</button>
</form>
</body>
</html>

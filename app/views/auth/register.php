<!DOCTYPE html>
<html>
<head>
    <title>Registro</title>
</head>
<body>

<h2>Registro</h2>

<form method="POST" action="/register-post">
    <input type="text" name="name" placeholder="Nombre" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Contraseña" required><br><br>
    <button type="submit">Registrarse</button>
</form>

<p>Ya tienes cuenta? <a href="/login">Login</a></p>

</body>
</html>

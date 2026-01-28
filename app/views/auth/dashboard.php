<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Dashboard</h2>

<p>Bienvenido, <strong><?= $_SESSION['user']['name'] ?></strong></p>
<p>Rol: <?= $_SESSION['user']['role'] ?></p>

<a href="/logout">Cerrar sesión</a>

</body>
</html>

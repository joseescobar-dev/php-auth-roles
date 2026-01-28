# PHP Auth Roles

Sistema de autenticación desarrollado en PHP puro, sin frameworks, aplicando buenas prácticas de seguridad y estructura MVC básica.

## 🚀 Funcionalidades

- Registro de usuarios
- Login con sesiones
- Hash de contraseñas
- Roles (admin / user)
- Protección de rutas
- Middleware manual
- MySQL con PDO

## 🛠️ Tecnologías

- PHP 8+
- MySQL
- PDO
- HTML básico
- Git

## ⚙️ Instalación

1. Crear base de datos y tabla `users`
2. Configurar `app/config/database.php`
3. Levantar servidor:
   ```bash
   php -S localhost:8000 -t public

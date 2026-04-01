# 🔐 CifraToken

Sistema web de **cifrado, almacenamiento y recuperación de texto mediante token**, desarrollado con PHP 8, MySQL 8 y Bootstrap 5.

## ✨ Funcionalidades

- **Registro e inicio de sesión** con contraseñas hasheadas (bcrypt)
- **Cifrado AES-256-CBC** con IV aleatorio por cada texto
- **Token único SHA-256** de 64 caracteres para recuperar el texto
- **Descifrado por token** — solo el propietario puede descifrar sus textos
- **Historial personal** de intentos de descifrado (exitosos y fallidos) con fecha y hora
- Interfaz **responsive** con Bootstrap 5

## 🗂️ Estructura del proyecto

```
decifrar_token/
├── index.php               ← Punto de entrada
├── schema.sql              ← Base de datos MySQL
├── config/db.php           ← Conexión PDO + clave AES
├── auth/
│   ├── login.php
│   ├── register.php
│   └── logout.php
├── app/
│   ├── encrypt.php         ← Cifrar texto → genera token
│   ├── decrypt.php         ← Descifrar con token
│   └── history.php         ← Historial personal
├── includes/
│   ├── auth_guard.php
│   ├── header.php
│   ├── navbar.php
│   └── footer.php
├── assets/css/style.css
└── docs/index.html         ← Documentación del proyecto
```

## 🚀 Instalación

### Requisitos
- PHP 8.0+ con extensiones `pdo_mysql` y `openssl`
- MySQL 8.0+

### Pasos

```bash
# 1. Clonar el repositorio
git clone https://github.com/[tu-usuario]/cifratoken
cd cifratoken

# 2. Crear la base de datos
sudo mysql -u root < schema.sql

# 3. Configurar credenciales en config/db.php
#    Editar DB_USER, DB_PASS y ENCRYPTION_KEY

# 4. Iniciar el servidor
sudo php -S localhost:80
```

Abre **http://localhost** en tu navegador.

## 🔒 Seguridad

| Amenaza OWASP | Medida |
|---|---|
| Inyección SQL | PDO con prepared statements |
| XSS | `htmlspecialchars()` en todas las salidas |
| Fallos criptográficos | AES-256-CBC + bcrypt |
| Control de acceso | Guard de autenticación + filtro por `usuario_id` |
| Fijación de sesión | `session_regenerate_id(true)` post-login |

## 🛠️ Tecnologías

- **Backend**: PHP 8.3, OpenSSL, PDO
- **Frontend**: Bootstrap 5.3, Bootstrap Icons, JavaScript ES6
- **Base de datos**: MySQL 8.0 (InnoDB, UTF8MB4)
- **Criptografía**: AES-256-CBC, SHA-256, bcrypt

## 📄 Documentación

La documentación completa del proyecto (requerimientos, diagrama de clases, arquitectura) está disponible en:

```
http://localhost/docs/index.html
```

## 👤 Autor

**[ Tu nombre ]** — Abril 2026

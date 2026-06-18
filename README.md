# 🌸 Proyecto BLOOM — Guía de instalación

## Requisitos
- **XAMPP** instalado y activo (Apache + MySQL)
- **VS Code** (o cualquier editor)
- Navegador moderno

---

## ⚡ Instalación paso a paso

### 1. Copiar el proyecto a XAMPP
Copia la carpeta `bloom/` dentro de:
```
C:\xampp\htdocs\bloom\        ← Windows
/Applications/XAMPP/htdocs/bloom/   ← Mac
/opt/lampp/htdocs/bloom/      ← Linux
```

### 2. Iniciar XAMPP
Abre el **Panel de Control de XAMPP** e inicia:
- ✅ **Apache**
- ✅ **MySQL**

### 3. Crear la base de datos
1. Abre tu navegador y ve a: `http://localhost/phpmyadmin`
2. Haz clic en **"Nueva"** (panel izquierdo)
3. Escribe el nombre `bloom_db` y haz clic en **Crear**
4. Selecciona la base `bloom_db` → pestaña **SQL**
5. Copia y pega el contenido de `bloom_db.sql` y haz clic en **Continuar**

   > O en la pestaña **Importar**, selecciona el archivo `bloom_db.sql` directamente.

### 4. Abrir la app
Ve a: **`http://localhost/bloom/`**

---

## 🔑 Usuario de prueba
| Campo | Valor |
|-------|-------|
| Correo | `mari@bloom.com` |
| Contraseña | `bloom2024` |

---

## 📁 Estructura del proyecto
```
bloom/
├── index.php          ← Pantalla de login + dashboard
├── api.php            ← Endpoint AJAX (login/registro/logout)
├── bloom_db.sql       ← Base de datos (importar en phpMyAdmin)
├── config/
│   └── db.php         ← Configuración de conexión MySQL
├── includes/
│   └── auth.php       ← Funciones de autenticación (PHP Sessions)
└── README.md          ← Esta guía
```

---

## 🗄️ Tablas en la base de datos
| Tabla | Descripción |
|-------|-------------|
| `usuarios` | Datos de registro (nombre, email, contraseña hasheada) |
| `sesiones` | Tokens de sesión activos |
| `log_accesos` | Historial de logins, fallos y registros |

> Las contraseñas se guardan con **bcrypt (cost 12)** — nunca en texto plano.

---

## 🌐 Configurar acceso social (Google / Facebook)
Los botones de Google y Facebook están incluidos visualmente. Para activarlos:

### Google
1. Ve a [console.cloud.google.com](https://console.cloud.google.com)
2. Crea un proyecto → Credenciales → **ID de cliente OAuth 2.0**
3. URI de redireccionamiento: `http://localhost/bloom/oauth/google.php`
4. Agrega tu `CLIENT_ID` y `CLIENT_SECRET` en `config/db.php`

### Facebook
1. Ve a [developers.facebook.com](https://developers.facebook.com)
2. Crea una app → Agregar producto → **Facebook Login**
3. URI válida: `http://localhost/bloom/oauth/facebook.php`
4. Agrega tu `APP_ID` y `APP_SECRET` en `config/db.php`

---

## ⚙️ Ajustar credenciales de MySQL
Si cambiaste el usuario/contraseña de MySQL en XAMPP, edita `config/db.php`:
```php
define('DB_USER', 'root');   // tu usuario
define('DB_PASS', '');       // tu contraseña
```

---

## 🔒 Seguridad implementada
- ✅ Contraseñas con `password_hash()` bcrypt cost 12
- ✅ Consultas con PDO + prepared statements (sin SQL injection)
- ✅ Validación de email y longitud mínima de contraseña
- ✅ Log de intentos de login fallidos
- ✅ Sessions de PHP con `session_start()`

---

_Proyecto BLOOM — Sistema de monitoreo ambiental con ESP32_ 🌿

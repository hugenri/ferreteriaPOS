<div align="center">
  <h1>Sistema de punto de venta</h1>
  <p>
    <strong>Sistema de gestión integral para ferretería con Punto de Venta (POS)</strong>
  </p>
  <p>
    Sistema web desarrollado bajo arquitectura MVC que permite administrar ventas, compras, inventario, clientes, proveedores, productos y usuarios, funcionando como un completo Punto de Venta.
  </p>
</div>

## Características

- **Punto de Venta (POS)** — Interfaz ágil para registrar ventas con cálculo automático de IVA y generación de tickets/facturas.
- **Gestión de productos** — Alta, baja, modificación y consulta de productos con códigos, presentaciones y subcategorías.
- **Categorías y subcategorías** — Organización jerárquica del catálogo de productos.
- **Presentaciones** — Manejo de múltiples presentaciones por producto (pieza, kilo, caja, etc.).
- **Inventario** — Control de existencias con movimientos de entrada y salida.
- **Compras** — Registro de órdenes de compra a proveedores.
- **Ventas** — Historial completo de ventas con desglose de impuestos.
- **Clientes** — Catálogo de clientes con historial de compras.
- **Proveedores** — Gestión de proveedores y órdenes de compra asociadas.
- **Usuarios y roles** — Administración de usuarios del sistema con diferentes niveles de acceso.
- **Caja** — Control de apertura/cierre de caja y movimientos financieros.
- **Reportes** — Generación de reportes en PDF (TCPDF) y Excel (PhpSpreadsheet).
- **Dashboard** — Panel principal con indicadores clave y gráficos resumen.
- **Autenticación** — Sistema de login con reCAPTCHA y manejo de sesiones.
- **Notificaciones por correo** — Envío de correos mediante PHPMailer.

## Tecnologías utilizadas

| Tecnología | Versión |
|------------|---------|
| PHP | 8.3.11 |
| MySQL | 8.0.30 |
| Apache | 2.4.x |
| Composer | 2.x |
| Bootstrap | 5.x |
| TCPDF | ^6.7 |
| PhpSpreadsheet | ^4.0 |
| PHPMailer | ^6.11 |
| HTML5 | — |
| CSS3 | — |
| JavaScript | — |

## Requisitos del sistema

- PHP 8.3.11 o superior
- MySQL 8.0.30 o superior
- Servidor web Apache o Nginx
- Composer
- Extensiones PHP requeridas:
  - `mysqli`
  - `pdo_mysql`
  - `mbstring`
  - `gd`
  - `openssl`
  - `zip` (para PhpSpreadsheet)
  - `xml` (para PhpSpreadsheet)
- [Laragon](https://laragon.org/) (recomendado para entorno Windows) o XAMPP/WAMP

## Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/hugenri/ferreteriaPOS.git
cd ferreteríaPOS
```

### 2. Instalar dependencias de Composer

```bash
composer install
```

### 3. Configurar el entorno

Duplica el archivo `.env.example` y renómbralo como `.env`:

```bash
copy .env.example .env
```

Edita el archivo `.env` con los datos de tu entorno:

```env
URL=http://localhost/ferreteriaPOS/
EMAIL=tu-correo@gmail.com
EMAIL_PASSWORD=tu-contraseña
RECAPTCHA_PUBLIC_KEY=
RECAPTCHA_PRIVATE_KEY=

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tlapaleria_db
DB_USERNAME=root
DB_PASSWORD=
CHARSET=utf8mb4

IVA=16
APP_TIMEZONE=America/Mexico_City
```

### 4. Importar la base de datos

Ejecuta el archivo SQL incluido en el proyecto:

```bash
mysql -u root -p < DB/base_datos.sql
```

O impórtalo desde phpMyAdmin, Laragon o tu herramienta de administración MySQL favorita usando el archivo `DB/base_datos.sql`.

### 5. Configurar el servidor web

#### Apache (con `.htaccess`)

El proyecto ya incluye un archivo `.htaccess` para la reescritura de URLs. Asegúrate de que `mod_rewrite` esté habilitado:

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-d
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-l
RewriteRule ^(.*)$ index.php?url=$1 [L,QSA]
```

#### Nginx

Si usas Nginx, agrega la siguiente regla de reescritura:

```nginx
location / {
    try_files $uri $uri/ /index.php?url=$uri&$args;
}
```

### 6. Acceder al sistema

Abre tu navegador y visita la URL configurada (ej. `http://localhost/ferreteriaPOS/`).

## Estructura del proyecto

```
ferreteriaPOS/
├── DB/
│   └── base_datos.sql          # Esquema de la base de datos
├── public/
│   ├── css/                    # Archivos CSS
│   ├── images/                 # Imágenes del sistema
│   └── js/                     # Archivos JavaScript
├── src/
│   ├── controllers/            # Controladores del sistema
│   ├── core/                   # Núcleo del framework MVC
│   │   ├── baseModel.php
│   │   ├── Conexion_DB.php
│   │   ├── controller.php
│   │   ├── dotEnv.php
│   │   ├── reCaptcha.php
│   │   ├── requestValidator.php
│   │   ├── router.php
│   │   ├── seguridad.php
│   │   ├── session.php
│   │   └── viewController.php
│   ├── exceptions/             # Excepciones personalizadas
│   ├── models/                 # Modelos de datos
│   ├── services/               # Servicios adicionales
│   ├── utils/                  # Utilidades
│   └── views/                  # Vistas (HTML/PHP)
├── vendor/                     # Dependencias (Composer)
├── .env                        # Configuración del entorno
├── .env.example                # Plantilla de configuración
├── .htaccess                   # Reescribir URLs (Apache)
├── composer.json
├── composer.lock
├── index.php                   # Punto de entrada (Front Controller)
└── LICENSE                     # GNU GPL v3
```

## Licencia

Distribuido bajo la licencia **GNU General Public License v3.0**. Consulta el archivo `LICENSE` para más información.

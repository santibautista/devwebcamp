🎟️ DevWebCamp - Sistema de Gestión de Conferencias

DevWebCamp es una plataforma web desarrollada en PHP puro utilizando arquitectura MVC (Modelo-Vista-Controlador) para la organización y gestión de conferencias y eventos tecnológicos. Permite el registro de usuarios, la gestión de ponentes, la creación de cronogramas dinámicos, la venta de boletos y un panel de administración completo.

💻 Stack Tecnológico

- Backend: PHP 8.2+ con arquitectura MVC personalizada
- Base de Datos: MySQL / MariaDB
- Frontend: HTML, SCSS/SASS, JavaScript (Vanilla)
- Build Tools: Gulp para compilación de assets
- Librerías: PHPMailer (envío de emails), Intervention Image (manipulación de imágenes), Dotenv (variables de entorno)
- Dependencias: Composer para PHP, npm para Node.js

✨ Funcionalidades Principales

- **Panel de Administración**: Gestión completa de ponentes, eventos, categorías, días y horarios.
- **Registro y Autenticación**: Sistema de usuarios con confirmación de cuenta vía email.
- **Cronograma Dinámico**: Visualización de eventos filtrados por día, hora y categoría (conferencias/workshops).
- **Compra de Boletos**: Tres tipos de pases (Presencial, Virtual, Gratis) con integración de pagos.
- **Generación de Gafetes**: Los usuarios pueden visualizar su pase con un código único tras la compra.
- **API REST**: Endpoints para eventos, ponentes y regalos.
- **Gestión de Imágenes**: Optimización y conversión de imágenes (WebP, AVIF).

📦 Instalación y Configuración Local

Sigue estos pasos para ejecutar el proyecto en tu entorno local:

1. **Clonar el repositorio**
   ```bash
   git clone https://github.com/santibautista/devwebcamp.git
   cd devwebcamp
   ```

2. **Instalar dependencias de PHP**
   ```bash
   composer install
   ```

3. **Instalar dependencias de Node.js**
   ```bash
   npm install
   ```

4. **Configurar la base de datos**
   - Crea una base de datos MySQL/MariaDB.
   - Importa el esquema desde `includes/database.php` o ejecuta las migraciones si existen.
   - Configura las variables de entorno en un archivo `.env` (basado en `.env.example` si existe).

5. **Compilar assets**
   ```bash
   npm run dev
   ```
   Esto ejecutará Gulp para compilar SCSS a CSS, minificar JS y optimizar imágenes.

6. **Servidor local**
   - Configura un servidor web (Apache/Nginx) apuntando a la carpeta `public/`.
   - O usa PHP built-in server:
     ```bash
     php -S localhost:8000 -t public/
     ```

🚀 Uso

- Accede al sitio web en `http://localhost:8000`
- Para el panel de admin, ve a `/admin` (requiere autenticación).
- Registra usuarios y gestiona eventos desde el admin.

👤 Autor

Proyecto desarrollado como parte de la formación en Desarrollo Web Completo por Santiago Bautista - [GitHub](https://github.com/santibautista)
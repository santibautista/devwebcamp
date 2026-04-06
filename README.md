🎟️ DevWebCamp - Sistema de Gestión de Conferencias

DevWebCamp es una plataforma integral para la organización de eventos y conferencias tecnológicas. Permite el registro de usuarios, la gestión de ponentes, la creación de cronogramas dinámicos y la venta de boletos mediante integración con pasarelas de pago.

💻 Stack Tecnológico

Backend: Laravel 11 / PHP 8.2+

Base de Datos: MySQL / MariaDB

Frontend: Blade Templates / SASS / JavaScript (Vanilla)

Pagos: Integración con PayPal API

Imágenes: Cloudinary SDK (Gestión de assets en la nube)

Entorno: WSL2 / Docker (Laravel Sail)

✨ Funcionalidades Principales

Panel de Administración: Gestión completa de Ponentes, Eventos y Categorías.

Registro y Autenticación: Sistema de usuarios con confirmación de cuenta vía Email.

Cronograma Dinámico: Visualización de eventos filtrados por día y hora.

Compra de Boletos: Tres tipos de pases (Presencial, Virtual, Gratis) con validación de pago.

Generación de Gafetes: Los usuarios pueden visualizar su pase con un código único tras la compra.

📦 Instalación y Configuración Local

Sigue estos pasos para correr el proyecto en tu entorno local:

1. Clonar el repositorio

git clone [https://github.com/santibautista/devwebcamp-laravel.git](https://github.com/santibautista/devwebcamp-laravel.git)
cd devwebcamp-laravel


2. Instalar dependencias

composer install
npm install


3. Configurar variables de entorno

Copia el archivo .env.example a .env y configura tus credenciales:

cp .env.example .env
php artisan key:generate


4. Base de Datos y Migraciones

Crea una base de datos local y ejecuta:

php artisan migrate --seed


Nota: El seeder cargará datos de prueba para categorías y ponentes.

5. Compilación de Assets y Servidor

npm run dev
php artisan serve



👤 Autor

Proyecto desarrollado como parte de mi formación Full Stack por Santi - GitHub
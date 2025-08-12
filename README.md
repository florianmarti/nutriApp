Plataforma de Nutrición y Seguimiento de Pacientes
Descripción del Proyecto
Este proyecto es una plataforma web personalizada, desarrollada con Laravel, para facilitar el seguimiento de pacientes por parte de médicos nutricionistas. La aplicación permite a los profesionales de la salud gestionar a sus pacientes de manera segura y eficiente, así como visualizar y descargar archivos relacionados con su progreso.

El desarrollo se enfoca en la usabilidad, la seguridad y la escalabilidad, con el objetivo de soportar hasta 100 usuarios activos de manera óptima.

Funcionalidades Clave
Sistema de Autenticación de Usuarios: Acceso seguro para cada médico mediante un sistema de login y registro.

Gestión de Pacientes: Los médicos pueden crear, ver y gestionar a sus pacientes.

Carga de Archivos: Posibilidad de subir documentos PDF e imágenes para el seguimiento de cada paciente (pendiente de implementación).

Visualización y Descarga de Archivos: Los médicos pueden ver y descargar los archivos, sin permisos de edición o eliminación (pendiente de implementación).

Requisitos del Sistema
Para ejecutar este proyecto de manera local, asegúrate de tener instalados los siguientes componentes:

PHP: Versión 8.1 o superior

Composer: Gestor de dependencias de PHP

Node.js y npm: Para la compilación de los assets de frontend

Base de Datos: MySQL o PostgreSQL

Git: Sistema de control de versiones

Instalación del Proyecto
Sigue estos pasos para poner el proyecto en marcha:

Clonar el repositorio:

Bash

git clone https://github.com/tu-usuario/nutricion-plataforma.git
cd nutricion-plataforma
Instalar dependencias de PHP:

Bash

composer install
Configurar el entorno:
Copia el archivo de variables de entorno y genera una clave de aplicación:

Bash

cp .env.example .env
php artisan key:generate
Abre el archivo .env y configura la conexión a tu base de datos.

Ejecutar migraciones de la base de datos:

Bash

php artisan migrate
Instalar y compilar dependencias de frontend:

Bash

npm install
npm run dev
Iniciar el servidor de desarrollo:

Bash

php artisan serve
Flujo de Trabajo y Buenas Prácticas
Hemos iniciado este proyecto siguiendo un flujo de trabajo profesional, utilizando Git para el control de versiones y creando commits descriptivos.

Ramas: Por ahora, estamos trabajando en la rama main, pero en un futuro se podrían implementar ramas de características (feature/) para un desarrollo más organizado.

Commits: Cada commit refleja una funcionalidad o corrección específica, siguiendo la convención:

feat: Nueva funcionalidad

fix: Corrección de un error

docs: Cambios en la documentación

refactor: Refactorización de código

Licencia
Este proyecto está bajo la licencia MIT.

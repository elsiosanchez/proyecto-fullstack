# Proyecto Full-Stack (Vue 3 / Nuxt 3 + PHP)

Este es un proyecto web full-stack con un frontend moderno basado en Nuxt 3 (Vue 3) y un backend robusto en PHP 8 orientado a objetos.

El proyecto está completamente contenedorizado con Docker y Docker Compose para un fácil despliegue y desarrollo.

## Stack Tecnológico

- **Frontend**:
  - Nuxt 3 (Vue 3 con Composition API)
  - Nuxt UI para componentes y estilos
  - Tailwind CSS
  - Pinia para gestión de estado
  - Axios para peticiones HTTP

- **Backend**:
  - PHP 8.2 (FPM)
  - API RESTful con arquitectura MVC
  - Autenticación con JWT

- **Base de Datos**:
  - Soporte para MySQL 8.0 y PostgreSQL 15
  - PDO para abstracción

- **Servidor**:
  - Nginx como reverse proxy para la API de PHP

- **Contenedorización**:
  - Docker & Docker Compose

## Requisitos Previos

- Docker
- Docker Compose

## Instrucciones de Instalación

1.  **Clonar el repositorio**

    ```bash
    git clone <URL_DEL_REPOSITORIO>
    cd proyecto-fullstack
    ```

2.  **Configurar las variables de entorno**

    Copia el archivo de ejemplo `.env.example` y renómbralo a `.env`. Puedes ajustar las variables si es necesario, aunque los valores por defecto están diseñados para funcionar directamente con Docker Compose.

    ```bash
    cp .env.example .env
    ```

    Puedes cambiar la base de datos a `postgres` modificando la variable `DB_CONNECTION` en el archivo `.env`.

3.  **Levantar los contenedores**

    Este comando construirá las imágenes y levantará todos los servicios en segundo plano. Las bases de datos se inicializarán automáticamente con las migraciones y los datos de prueba (seeders).

    ```bash
    docker-compose up -d --build
    ```

4.  **Acceder a la aplicación**

    -   **Frontend**: La aplicación estará disponible en [http://localhost:3000](http://localhost:3000)
    -   **Backend API**: La API será accesible a través de [http://localhost:8000/api](http://localhost:8000/api)

## Credenciales de Acceso

Hay varios usuarios de prueba. Puedes usar el administrador por defecto:

-   **Email**: `admin@test.com`
-   **Contraseña**: `admin123`

## Estructura del Proyecto

```
/proyecto-fullstack
  /frontend         # Código del Frontend (Nuxt 3)
  /backend          # Código del Backend (PHP API)
  /database         # Migraciones y seeds de la BD
  - docker-compose.yml
  - .env.example
  - README.md
```

## Endpoints de la API

- `POST /api/auth/login`: Iniciar sesión.
- `GET /api/users`: Listar usuarios (protegido).
- `GET /api/publicaciones`: Listar publicaciones (protegido).
- `GET /api/tickets`: Listar tickets (protegido).

## Solución de Problemas Comunes

-   **Error de permisos en `vendor` o `node_modules`**: Si encuentras problemas de permisos, asegúrate de que Docker tenga los permisos correctos para escribir en los volúmenes. A veces, ejecutar `sudo docker-compose up -d` puede ser necesario, aunque no es lo ideal.
-   **Puertos ocupados**: Si los puertos `3000`, `8000`, `3306` o `5432` ya están en uso en tu máquina, puedes cambiarlos en el archivo `docker-compose.yml`.
-   **Instalación de dependencias**: Si las dependencias no se instalan correctamente, puedes entrar a los contenedores y hacerlo manualmente:
    -   Backend: `docker-compose exec backend composer install`
    -   Frontend: `docker-compose exec frontend npm install`

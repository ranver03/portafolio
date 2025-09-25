# 🚀 Portfolio Rafael Velásquez – Setup Dual: Sail & Artisan Serve

¡Bienvenido/a a mi portafolio! Aquí, mi intención es que conozcas un poco de mi trabajo. Este portafolio presenta una muestra práctica de las habilidades que he adquirido en los proyectos en los que he trabajado, es una recopilación de funcionalidades, te invito a explorar el código que hay detrás de cada una de ellas. Espero que a través de este recorrido, puedas apreciar mi pasión por la programación y mi dedicación para construir soluciones robustas y funcionales.

-----

Este proyecto está diseñado para funcionar sin fricciones en dos entornos distintos:

  * **Modo Docker/Sail**: Ideal para desarrollo completo con MySQL.
  * **Modo Local (Artisan Serve)**: Perfecto para pruebas rápidas con SQLite, sin necesidad de contenedores.

-----

## 🧭 Requisitos

  * PHP ≥ 8.1
  * Composer
  * Opcional: Docker + Laravel Sail

-----

## 📥 Clonar el repositorio

Primero, clona el proyecto en tu máquina local:

  ```bash
  git clone https://github.com/tu-usuario/tu-repositorio.git
  cd tu-repositorio
   ```
-----

## ⚙️ Configuración del entorno

1.  **Copia el archivo de ejemplo:**

    ```bash
    cp .env.example .env
    ```

2.  **Genera la clave de la aplicación:**

    ```bash
    php artisan key:generate
    ```

3.  **Instala dependencias:**

    ```bash
    composer install
    ```

-----

## 🧪 Modo 1: Artisan Serve (SQLite)

Ideal para entrevistas o pruebas locales rápidas.

```bash
php artisan serve
```

Este modo usa SQLite automáticamente gracias a la siguiente lógica en `config/database.php`:

```php
'default' => env('SAIL') === 'true' ? 'mysql' : 'sqlite',
```

No necesitas configurar MySQL ni Docker. Laravel usará el archivo `database/database.sqlite` como base de datos.

-----

## 🐳 Modo 2: Laravel Sail (Docker + MySQL)

Para entornos más completos requiere que instales **[Laravel Sail](https://laravel.com/docs/12.x/sail)**. Luego ejecuta:

```bash
./vendor/bin/sail up
```

Este modo requiere que en tu `.env` esté definido:

```env
SAIL=true
DB_CONNECTION=mysql
```

Laravel detectará `SAIL=true` y usará MySQL como conexión predeterminada.

-----

## 🧩 ¿Cómo funciona la lógica dual?

| Variable .env   | Conexión usada | Comando recomendado         |
| :-------------- | :------------- | :-------------------------- |
| `SAIL=true`     | MySQL          | `./vendor/bin/sail up`      |
| No definida     | SQLite         | `php artisan serve`         |

-----

## 📁 Base de datos SQLite

Si usas Artisan Serve, asegúrate de tener el archivo:

```bash
touch database/database.sqlite
```

-----

## 🛠️ Ya para comenzar ejecuta

  * **Migraciones:**

    ```bash
    php artisan migrate
    ```

  * **Y dirigete en tu navegador a :**

    ```bash
      http://localhost:8082
    ```
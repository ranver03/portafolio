# 🚀 Laravel Portfolio App – Setup Dual: Sail & Artisan Serve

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

Para entornos más completos:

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

## 🛠️ Comandos útiles

  * **Migraciones:**

    ```bash
    php artisan migrate
    ```

  * **Ver conexión activa:**

    ```bash
    php artisan tinker
    >>> config('database.default')
    ```
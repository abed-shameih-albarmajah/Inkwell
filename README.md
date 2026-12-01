# Inkwell

Inkwell is a Laravel 12 application for managing posts in English and Arabic. Create a post with a title, description, and optional image, then find it by title in the paginated list. The same posts are available through a JSON API.

## Local installation

Install Git, PHP 8.2 or later with PDO SQLite enabled, Composer 2, and Node.js 22.12 or later with npm. Enable PHP's GD extension to run the image-upload tests.

1. Clone the repository and enter the project directory.

   ```sh
   git clone https://github.com/abed-shameih-albarmajah/Inkwell.git
   cd Inkwell
   ```

2. Install the PHP dependencies and create the local configuration and SQLite database. Run these commands from the project root on a fresh clone.

   ```sh
   composer install
   php -r "copy('.env.example', '.env');"
   php artisan key:generate
   php -r "touch('database/database.sqlite');"
   php artisan migrate
   ```

3. Make uploaded images available to the browser and build the frontend assets.

   ```sh
   php artisan storage:link
   npm ci
   npm run build
   ```

4. Start the development server.

   ```sh
   php artisan serve
   ```

   Open [the posts page](http://127.0.0.1:8000/posts) and create your first post. To see frontend edits as you work, run `npm run dev` in a second terminal.

## JSON API

Send `Accept: application/json` to receive JSON responses. For example, to search post titles locally:

```sh
curl -H "Accept: application/json" "http://127.0.0.1:8000/api/posts?search=Laravel"
```

| Method | Path | Action |
| --- | --- | --- |
| GET | `/api/posts` | List ten posts per page. Use `search` to filter by title and `page` to navigate. |
| GET | `/api/posts/{id}` | Read one post. |
| POST | `/api/posts` | Create a post. Use multipart form data to attach an image. |
| PUT or PATCH | `/api/posts/{id}` | Update a post. |
| DELETE | `/api/posts/{id}` | Delete a post and its stored image. |

## Tests

```sh
php artisan test
```

The suite uses an in-memory SQLite database and covers post management through the web interface and API, including search, pagination, validation, and image handling.

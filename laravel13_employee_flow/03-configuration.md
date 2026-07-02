# 03 — Configuration: SQLite and Tailwind

## Goal

Configure SQLite for the database and Tailwind CSS for later UI work.

Backend comes first, but it is okay to install Tailwind early so the asset pipeline is ready.

---

# Part A — SQLite

## Step 1: Open `.env`

Look for the database settings.

Use this:

```env
DB_CONNECTION=sqlite
```

For SQLite, you usually do not need MySQL settings like host, port, username, and password.

## Step 2: Make sure the SQLite file exists

If your installer did not create it, run:

```bash
touch database/database.sqlite
```

## Step 3: Test database connection

Run:

```bash
php artisan migrate
```

If it works, Laravel can connect to SQLite.

---

# Part B — Tailwind CSS

## Step 1: Install Tailwind

```bash
npm install tailwindcss @tailwindcss/vite
```

## Step 2: Update `vite.config.js`

Open:

```txt
vite.config.js
```

Use this:

```js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        tailwindcss(),
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
```

## Step 3: Update `resources/css/app.css`

```css
@import "tailwindcss";

@source "../../vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php";
@source "../../storage/framework/views/*.php";
@source "../**/*.blade.php";
@source "../**/*.js";
```

## Step 4: Run Vite

```bash
npm run dev
```

Keep this running when you start working on Blade views later.

## Do not move on until

- `php artisan migrate` works
- `npm run dev` works
- there are no errors in the terminal

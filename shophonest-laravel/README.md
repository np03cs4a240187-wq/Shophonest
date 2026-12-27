# ShopHonest (Laravel)

Compares prices for the same product across sellers, and shows how far the reviews can be trusted.

## You need

- PHP 8.3 or newer. Check with `php -v`.
- Composer. Check with `composer -V`.

## Run it

Open a terminal in this folder:

```
composer install
copy .env.example .env
php artisan key:generate
php artisan serve
```

Then open http://127.0.0.1:8000. On Mac or Linux, use `cp` in place of `copy`.

## Test it

```
php artisan test
```

## Where things are

| Folder | What it holds |
|---|---|
| `routes/web.php` | The list of page addresses |
| `app/Http/Controllers` | Decides what each page shows |
| `resources/views` | The HTML of each page |
| `resources/views/layouts` | Header, footer and the frame around every page |
| `public` | CSS, images and fonts |
| `tests` | Automatic checks |

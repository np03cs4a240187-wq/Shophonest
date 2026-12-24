# ShopHonest Laravel

The Laravel application runs from the repository root. MariaDB is used directly; XAMPP is not required.

## Requirements

- PHP 8.3 or newer with PDO MySQL
- Composer
- MariaDB
- Python 3 for the optional review-scoring service

## First-time setup

1. Import `database\shophonest.sql` into MariaDB.
2. Run `php C:\tools\composer.phar install`.
3. Copy `.env.example` to `.env` and set `DB_CONNECTION=mysql`, `DB_DATABASE=shophonest`, `DB_USERNAME=root`, and `DB_PASSWORD=` as needed.
4. Run `php artisan key:generate`.

## Run

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

Open `http://127.0.0.1:8000`.

## Before you report any results

The model is trained on a tiny made-up practice file (60 reviews), so its accuracy means nothing yet.
Download `fake reviews dataset.csv` from https://osf.io/tyue9/, put it in `ml_service/data`, and then:

1. Run `py train_model.py` again. The results are saved in `evaluation_report.txt`.
2. Restart `app.py`.
3. Import `shophonest.sql` again so that every review gets a new score. This also deletes the accounts you made.

## If something goes wrong

| What you see | What to do |
|---|---|
| Cannot connect to the database | Start MySQL in XAMPP and import the SQL file |
| Review estimates are unavailable | Run `py app.py`, then refresh the page |
| `model.joblib` not found | Run `py train_model.py` first |
| `py` is not recognised | Use `python` instead of `py` |

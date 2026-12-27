# ShopHonest

ShopHonest compares the same product across sellers by price, star rating and how credible the reviews look.
It is a final year project. The products, sellers, prices and reviews are demo data.

This repository holds two versions of the website. Both use the same MySQL database.

| | Plain PHP website | Laravel version |
|---|---|---|
| Where it is | `shophonest/web` | The main folder (`app`, `resources`, `routes`, `public`) |
| How complete it is | Complete | Partly built |
| What is missing | Real products, prices and reviews (it uses demo data) | Seller ranking, price chart, flagging, admin page, link to the Python service |
| PHP version | 8.0 or newer | 8.4.1 or newer |

Run `php -v` to see your PHP version. The PHP inside XAMPP may be too old for Laravel.

## 1. Set up the database (both versions)

Start MySQL or MariaDB. Then either:

- open phpMyAdmin, choose **Import** and pick `shophonest/database/shophonest.sql`, or
- run this from the main folder:

  ```
  mysql -u root -e "source shophonest/database/shophonest.sql"
  ```

**This deletes any old database called `shophonest`**, including the accounts in it.

The site expects the user `root` with no password. If yours is different, change `shophonest/web/includes/config.php`
for the plain PHP website and `.env` for Laravel.

## 2. Run the plain PHP website

First time only, install the Python packages. The trained model is already included.

```
cd shophonest/ml_service
py -m pip install -r requirements.txt
```

Every time:

1. In `shophonest/ml_service`, run `py app.py` and leave that window open. It scores the reviews.
2. In a second terminal, from the main folder, run:

   ```
   php -S 127.0.0.1:8080 -t shophonest/web
   ```

3. Open http://127.0.0.1:8080

If you use XAMPP, you can skip step 2. Copy `shophonest/web` into `C:\xampp\htdocs`, rename it to `shophonest`,
start Apache and open http://localhost/shophonest

Register an account on the site. **The first account becomes the admin.** Register a second one to try it as a normal user.

## 3. Run the Laravel version

You need [Composer](https://getcomposer.org/download/). First time only, from the main folder:

```
composer install
copy .env.example .env
php artisan key:generate
```

On Mac or Linux, use `cp` instead of `copy`. If Composer is a file such as `C:\tools\composer.phar`, run
`php C:\tools\composer.phar install`.

- `composer install` downloads the libraries into `vendor`.
- `.env` holds your private settings. `key:generate` writes a new secret key into it.

Git ignores both `vendor` and `.env`. Never upload `.env`.

Every time, run this and open http://127.0.0.1:8000

```
php artisan serve
```

The Laravel version can't score reviews yet. It says "Review estimate unavailable" until you have opened a product
once in the plain PHP website with `app.py` running. That saves the scores in the shared database.

## Train and test the model again (optional)

The results to report are already saved in `shophonest/ml_service`, in `evaluation_report.txt` and `evaluation_human_fakes.txt`.
To produce them again, download the datasets as `shophonest/ml_service/data/PUT_DATASET_HERE.txt` explains. Then, in `shophonest/ml_service`:

1. Run `py train_model.py`. It stops if the dataset is missing.
2. Run `py test_on_human_fakes.py`.
3. Restart `app.py`.
4. Import `shophonest.sql` again so that every review gets a new score. This also deletes the accounts you made.

## If something goes wrong

| What you see | What to do |
|---|---|
| Cannot connect to the database | Start MySQL and import the SQL file |
| Review estimates are unavailable | Run `py app.py`, then refresh the plain PHP product page |
| `model.joblib` not found | Download it again from this repository, or train the model again |
| `py` is not recognised | Use `python` instead of `py` |
| `vendor/autoload.php` not found | Run `composer install` |
| No application encryption key | Copy `.env.example` to `.env`, then run `php artisan key:generate` |
| Composer says your PHP version is too old | Laravel needs PHP 8.4.1 or newer. The plain PHP website works with 8.0 |

To explain the code in a viva, read [shophonest/VIVA_NOTES.md](shophonest/VIVA_NOTES.md).

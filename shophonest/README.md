# ShopHonest: plain PHP website

The first complete version, in plain PHP, MySQL and Python. The new Laravel version is in `../shophonest-laravel`.

You need PHP 8 or newer, MySQL or MariaDB, and Python 3. Open a terminal in this folder.

## 1. Set up the database

Start MySQL or MariaDB. Then either:

- open phpMyAdmin, choose **Import** and pick `database/shophonest.sql`, or
- run this from this folder:

  ```
  mysql -u root -e "source database/shophonest.sql"
  ```

**This deletes any old database called `shophonest`**, including the accounts in it.

The site expects the user `root` with no password. If yours is different, change `web/includes/config.php`.

## 2. Run it

First time only, install the Python packages. The trained model is already included.

```
cd ml_service
py -m pip install -r requirements.txt
```

Every time:

1. In `ml_service`, run `py app.py` and leave that window open. It scores the reviews.
2. In a second terminal, from this folder, run:

   ```
   php -S 127.0.0.1:8080 -t web
   ```

3. Open http://127.0.0.1:8080

If you use XAMPP, you can skip step 2. Copy `web` into `C:\xampp\htdocs`, rename it to `shophonest`,
start Apache and open http://localhost/shophonest

Register an account on the site. **The first account becomes the admin.** Register a second one to try it as a normal user.

## Train and test the model again (optional)

The results to report are already saved in `ml_service`, in `evaluation_report.txt` and `evaluation_human_fakes.txt`.
To produce them again, download the datasets as `ml_service/data/PUT_DATASET_HERE.txt` explains. Then, in `ml_service`:

1. Run `py train_model.py`. It stops if the dataset is missing.
2. Run `py test_on_human_fakes.py`.
3. Restart `app.py`.
4. Import `shophonest.sql` again so that every review gets a new score. This also deletes the accounts you made.

## If something goes wrong

| What you see | What to do |
|---|---|
| Cannot connect to the database | Start MySQL and import the SQL file |
| Review estimates are unavailable | Run `py app.py`, then refresh the product page |
| `model.joblib` not found | Download it again from this repository, or train the model again |
| `py` is not recognised | Use `python` instead of `py` |

To explain the code in a viva, read [VIVA_NOTES.md](VIVA_NOTES.md).

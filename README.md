# ShopHonest

ShopHonest compares the same product across sellers by price, star rating and how credible the reviews look.
It is a final year project. The products, sellers, prices and reviews are demo data.

| Folder | What it is |
|---|---|
| [shophonest-laravel](shophonest-laravel/README.md) | The website, in Laravel 13. Its README has the steps to run it. |
| `ml_service` | The Python service that looks for warning signs in reviews. The website doesn't use it yet. |

## Run the Python service

You need Python 3. The trained model is already included. First time only:

```
cd ml_service
py -m pip install -r requirements.txt
```

Every time, run this in `ml_service` and leave the window open:

```
py app.py
```

If `py` is not recognised, use `python` instead.

## Train and test the model again (optional)

The results to report are already saved in `ml_service`, in `evaluation_report.txt` and `evaluation_human_fakes.txt`.
To produce them again, download the datasets as `ml_service/data/PUT_DATASET_HERE.txt` explains. Then, in `ml_service`:

1. Run `py train_model.py`. It stops if the dataset is missing.
2. Run `py test_on_human_fakes.py`.
3. Restart `app.py`.

# ShopHonest viva notes

Read this next to the code. Open each file when it is mentioned.

## The project in 30 seconds

ShopHonest helps a shopper compare the same product across sellers. For each seller it shows the price, the star rating
and an estimate of how credible the reviews look. It then ranks the sellers and shows the points behind the ranking.
It is a decision tool. It does not sell anything.

## What happens when someone opens a product

1. The browser asks for `product.php?id=1`.
2. PHP reads the product, sellers and reviews from MySQL.
3. If some reviews have no score, PHP sends their text to the Python service (`ml_client.php` to `app.py`).
4. Python returns a number from 0 to 1 for each review. PHP saves it in MySQL, so each review is only sent once.
5. `ranking.php` gives every seller points and sorts them.
6. PHP builds the HTML and sends it to the browser. JavaScript draws the chart and the string.

## Which file does what

| File | Job |
|---|---|
| `web/index.php` | Home page |
| `web/search.php` | Search and filters |
| `web/product.php` | Compares the sellers of one product |
| `web/register.php`, `login.php`, `logout.php` | Accounts |
| `web/saved.php`, `save.php` | Shows and stores saved items |
| `web/flag.php`, `admin.php` | Users flag reviews, the admin hides or keeps them |
| `web/includes/functions.php` | Database connection, login helpers, security helpers |
| `web/includes/data.php` | Reads offers, works out the credibility range |
| `web/includes/ranking.php` | The ranking formula |
| `web/includes/ml_client.php` | Talks to Python |
| `ml_service/train_model.py` | Trains and compares the models |
| `ml_service/test_on_human_fakes.py` | Tests the model on fakes written by people |
| `ml_service/app.py` | Flask service that uses the trained model |

If you only have time for three files, learn `ranking.php`, `data.php` and `train_model.py`.

## The ranking, worked out by hand

Himchuli Audio, Balanced ranking (price 40, rating 30, credibility 30). The cheapest price is 4,150.

- Price: 4150 / 4290 = 0.967. Then 0.967 x 40 = **38.7**
- Rating: 4.4 / 5 = 0.88. Then 0.88 x 30 = **26.4**
- Credibility: 72 / 100 = 0.72. Then 0.72 x 30 = **21.6**
- Total: 38.7 + 26.4 + 21.6 = 86.7, shown as **87**

Himchuli Audio comes second. Naya Bazaar Mobile gets 40 + 27.6 + 23.1 = 90.7 and is first.

The price score is the lowest price divided by the seller's price. The literature review uses the same formula (Table 3).

If you train the model again, the credibility part may change. The method stays the same.

## The credibility range

- Credibility = 100 x (1 - average suspicious score).
- Margin = 20 / square root of the number of scored reviews. Five reviews give 9 points each side.
- 65 and up is "Few warning signs", 45 to 64 is "Some", below 45 is "Several".

The margin and the cut-off points are simple rules chosen for this project. They are **not** a statistical confidence interval.
Say this before the examiner does.

## Questions you may get

**Why is the cheapest seller not always first, even with "Price matters most"?**
The price score falls in proportion to the price. For the Tato Steel Kettle, Suruchi Electronics costs NPR 2,290 and the
cheapest seller NPR 2,190, so its price score is only about 4% lower. Its better star rating and credibility make up for that.
A much higher price is harder to make up for.

**What is TF-IDF?**
A way to turn text into numbers. A word gets a high number if it appears often in this review but rarely in the others.
"The" gets a low number because it is everywhere.

**What is Logistic Regression?**
A model that gives each word a weight, adds the weights up and turns the total into a probability from 0 to 1.

**Why Logistic Regression and not SVM?**
It gives a probability, which is needed for the credibility estimate. Linear SVM only gives a yes or no. It is also easy to
explain. The training script still compares both, plus Naive Bayes and a baseline.

**What is the baseline for?**
It always guesses the most common label. If a model can't beat it, the model has learned nothing useful.

**Why split the data into training and test sets?**
To check the model on reviews it has never seen. Testing on the training reviews would be like giving students the exam answers.

**What are precision and recall?**
Precision: of the reviews we called suspicious, how many really were? Recall: of all the suspicious reviews, how many did we find?
Precision matters a lot here, because a mistake means doubting an honest reviewer.

**How accurate is the model?**
92.5% on 7,966 test reviews it had never seen, with a macro F1 of 0.924. The baseline got 50.6%. At the 0.5 limit it
wrongly flags 5.4% of honest reviews. The details are in `ml_service/evaluation_report.txt`.

**Linear SVM scored higher. Why not use it?**
It got 94.3%, but it doesn't give a probability, and the credibility estimate needs one.

**Does it catch fakes written by people?**
Almost never. On hotel reviews that people were paid to invent, it caught 4 of 800. It learned from computer-written fakes, so
it only knows that style. See `ml_service/evaluation_human_fakes.txt`.

**Why does Naya Bazaar Mobile get a good estimate with reviews like "Best product best quality best seller"?**
Those reviews look like adverts to us, but they don't look computer-written to the model. This is the same limit, seen on our own
site, and the reason the estimate is never shown as proof.

**Can it detect fake reviews?**
No, it can't prove a review is fake. It finds writing patterns similar to computer-written reviews. That is why the label says "potentially suspicious".

**Why use Python and PHP together?**
PHP is good for the website and MySQL. Python has the machine learning libraries. They talk using JSON over HTTP.

**What if the Python service stops?**
The site still shows prices and ratings and says that estimates are unavailable. The ranking then uses price and rating only.

**How do you make sure you compare the same product?**
Each exact variant is its own row in `products`, with a UNIQUE rule on brand, model and variant. The Lamo N5 128 GB and 256 GB have different ids.

**Why is there an `offers` table?**
One product has many sellers and one seller has many products. That is a many-to-many relationship, so it needs a table in between.

**How do you stop SQL injection?**
Prepared statements. The SQL has `?` marks and the values are sent separately, so typed text can never become part of the command.

**How do you stop XSS?**
Text is printed through `e()`, which uses `htmlspecialchars`. A `<script>` tag shows as plain text and doesn't run.

**What is the token in the forms?**
CSRF protection. Another website can't send a form in a logged-in user's name, because it doesn't know the token.

**How are passwords stored?**
As a hash from `password_hash()`. `password_verify()` checks a login. The real password is never saved.

**Why are Nepali reviews not scored?**
The model only learned English. A score for Nepali text would be a guess. It needs labelled Nepali reviews, which is future work.

**How do the seller rows slide when I change the ranking?**
Each row has a `view-transition-name`. When the page reloads, the browser matches the names and animates each row to its new
place. That is CSS, not JavaScript. Browsers without this feature just show the new order.

## Weak points to admit

- Products, sellers, prices and reviews are demo data.
- The accuracy only holds for computer-written fakes. The model misses almost all fakes written by people.
- The model only reads the words. It doesn't know who wrote them.
- The weights are design choices. They have not been tested with users yet.
- Making the first account the admin is only acceptable for a demo.

## Practise changing the code

Examiners often ask for a small live change. Try each of these and undo it afterwards.

1. In `ranking.php`, change Balanced to 50, 25, 25. They must add up to 100. Refresh the product page.
2. In `config.php`, change `SUSPICIOUS_LIMIT` to 0.7. Fewer reviews get the pink label.
3. In phpMyAdmin, change one price in `offers`. See how the ranking moves.
4. Stop `app.py`, set every `suspicious_score` to NULL in phpMyAdmin, and refresh. You will see the "unavailable" message.
5. Start `app.py` again and refresh. The scores come back.

If AI help has to be declared at your university, declare it.

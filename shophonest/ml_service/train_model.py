"""Trains the model that looks for warning signs in review text.

Run it once before app.py:  py train_model.py
"""

from pathlib import Path

import joblib
import pandas as pd
from sklearn.dummy import DummyClassifier
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.linear_model import LogisticRegression
from sklearn.metrics import classification_report, confusion_matrix
from sklearn.model_selection import train_test_split
from sklearn.naive_bayes import MultinomialNB
from sklearn.pipeline import make_pipeline
from sklearn.svm import LinearSVC

FOLDER = Path(__file__).parent
REAL_DATA = FOLDER / "data" / "fake reviews dataset.csv"
DEMO_DATA = FOLDER / "data" / "demo_reviews.csv"

if REAL_DATA.exists():
    data_file = REAL_DATA
else:
    data_file = DEMO_DATA
    print("NOTE: using the tiny demo file, so these results mean nothing yet.")
    print("Put 'fake reviews dataset.csv' in the data folder for real results.\n")

reviews = pd.read_csv(data_file)
reviews = reviews.dropna(subset=["text_", "label"])

# If the same review was in both the training and test sets, the model could
# just remember it and the score would look better than it really is.
reviews = reviews.drop_duplicates(subset="text_")

# CG = computer generated (1, suspicious), OR = original human review (0)
texts = reviews["text_"]
labels = (reviews["label"] == "CG").astype(int)

# Keep 20% of the reviews hidden from the model, to test it fairly later.
train_texts, test_texts, train_labels, test_labels = train_test_split(
    texts, labels, test_size=0.2, random_state=42, stratify=labels
)

models = {
    "Baseline (always guesses the most common label)": DummyClassifier(),
    "Naive Bayes": MultinomialNB(),
    "Linear SVM": LinearSVC(),
    "Logistic Regression": LogisticRegression(max_iter=1000),
}

report = f"Data: {data_file.name}, {len(train_texts)} training and {len(test_texts)} test reviews\n"

for name, classifier in models.items():
    # TF-IDF turns text into numbers: a word scores high when it is common in
    # this review but rare in the others. ngram_range=(1, 2) also uses word pairs.
    model = make_pipeline(TfidfVectorizer(ngram_range=(1, 2), min_df=2), classifier)
    model.fit(train_texts, train_labels)
    guesses = model.predict(test_texts)

    report += f"\n{name}\n"
    report += classification_report(
        test_labels, guesses, target_names=["original", "suspicious"], zero_division=0
    )
    report += f"Confusion matrix:\n{confusion_matrix(test_labels, guesses)}\n"

    # The website uses Logistic Regression because it gives a probability,
    # not only a yes or no answer.
    if name == "Logistic Regression":
        joblib.dump(model, FOLDER / "model.joblib")

(FOLDER / "evaluation_report.txt").write_text(report, encoding="utf-8")
print(report)
print("Saved model.joblib and evaluation_report.txt")

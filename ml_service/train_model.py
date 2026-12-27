"""Trains the model that looks for warning signs in review text.

Run it once before app.py:  py train_model.py
The dataset must be in the data folder first. See data/PUT_DATASET_HERE.txt.
"""

from pathlib import Path

import joblib
import pandas as pd
from sklearn.dummy import DummyClassifier
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.linear_model import LogisticRegression
from sklearn.metrics import (
    average_precision_score,
    classification_report,
    confusion_matrix,
    f1_score,
)
from sklearn.model_selection import train_test_split
from sklearn.naive_bayes import MultinomialNB
from sklearn.pipeline import make_pipeline
from sklearn.svm import LinearSVC

FOLDER = Path(__file__).parent
DATA_FILE = FOLDER / "data" / "fake reviews dataset.csv"
LABEL_NAMES = ["original", "suspicious"]


def load_reviews():
    if not DATA_FILE.exists():
        raise SystemExit(f"Dataset not found: {DATA_FILE}\nRead data/PUT_DATASET_HERE.txt first.")

    reviews = pd.read_csv(DATA_FILE).dropna(subset=["text_", "label"])

    # Remove reviews that repeat, or that start with the same 8 words as another
    # one. If near-copies were in both the training and test sets, the model could
    # just remember them and the score would look better than it really is.
    first_words = reviews["text_"].str.lower().str.findall(r"\w+").str[:8].str.join(" ")
    reviews = reviews[~first_words.duplicated()].copy()

    # CG = computer generated (1, suspicious), OR = original human review (0)
    reviews["suspicious"] = (reviews["label"] == "CG").astype(int)
    return reviews


def word_tfidf():
    # TF-IDF turns text into numbers: a word scores high when it is common in
    # this review but rare in the others. ngram_range=(1, 2) also uses word pairs.
    return TfidfVectorizer(ngram_range=(1, 2), min_df=2)


def character_tfidf():
    # The same idea, but with pieces of 2 to 4 letters instead of whole words.
    return TfidfVectorizer(analyzer="char_wb", ngram_range=(2, 4), min_df=5)


def macro_f1(labels, guesses):
    # The average of the F1-scores of the two classes, so both count equally.
    return f1_score(labels, guesses, average="macro")


def main():
    reviews = load_reviews()

    # 60% to learn from, 20% (validation) to choose between models, and 20%
    # (test) that is only used at the end to report the final results.
    train, rest = train_test_split(
        reviews, test_size=0.4, random_state=42, stratify=reviews["suspicious"]
    )
    validation, test = train_test_split(
        rest, test_size=0.5, random_state=42, stratify=rest["suspicious"]
    )

    # A pipeline fits TF-IDF on the training reviews only, so nothing about the
    # validation or test reviews leaks into training.
    models = {
        "Baseline (always guesses the most common label)": make_pipeline(word_tfidf(), DummyClassifier()),
        "Naive Bayes": make_pipeline(word_tfidf(), MultinomialNB()),
        "Linear SVM": make_pipeline(word_tfidf(), LinearSVC()),
        "Logistic Regression, words": make_pipeline(word_tfidf(), LogisticRegression(max_iter=1000)),
        "Logistic Regression, characters": make_pipeline(character_tfidf(), LogisticRegression(max_iter=1000)),
    }

    lines = [f"Data: {DATA_FILE.name}, {len(reviews)} reviews after removing repeats and near-copies"]
    for name, part in [("Training", train), ("Validation", validation), ("Test", test)]:
        count = part["suspicious"].sum()
        lines.append(f"{name}: {len(part)} reviews ({len(part) - count} original, {count} suspicious)")

    lines.append("\n=== Validation macro F1, used to choose the website's model ===")
    validation_scores = {}
    for name, model in models.items():
        print("Training:", name)
        model.fit(train["text_"], train["suspicious"])
        validation_scores[name] = macro_f1(validation["suspicious"], model.predict(validation["text_"]))
        lines.append(f"{validation_scores[name]:.3f}  {name}")

    # The website needs a probability, not only a yes or no answer, so it uses
    # one of the two Logistic Regression models.
    choices = [name for name in models if name.startswith("Logistic Regression")]
    best_name = max(choices, key=validation_scores.get)
    best_model = models[best_name]
    lines.append(f"Chosen for the website: {best_name}")

    lines.append("\n=== Test results ===")
    for name, model in models.items():
        guesses = model.predict(test["text_"])
        lines.append(f"\n{name}")
        lines.append(
            classification_report(
                test["suspicious"], guesses, target_names=LABEL_NAMES, digits=3, zero_division=0
            )
        )
        lines.append("Confusion matrix (rows = true label, columns = guess):")
        lines.append(str(confusion_matrix(test["suspicious"], guesses)))

    lines.append(f"\n=== More detail on the chosen model: {best_name} ===")
    results = test.copy()
    results["score"] = best_model.predict_proba(test["text_"])[:, 1]
    average_precision = average_precision_score(results["suspicious"], results["score"])
    lines.append(f"Average precision (area under the precision-recall curve): {average_precision:.3f}")

    # A higher limit accuses fewer honest reviewers but misses more suspicious reviews.
    lines.append("\nLimit  Honest reviews wrongly flagged  Suspicious reviews found")
    honest = results[results["suspicious"] == 0]
    suspicious = results[results["suspicious"] == 1]
    for limit in [0.5, 0.6, 0.7, 0.8, 0.9]:
        wrongly_flagged = (honest["score"] >= limit).mean()
        found = (suspicious["score"] >= limit).mean()
        lines.append(f"{limit}    {wrongly_flagged:>6.1%}                          {found:>6.1%}")

    lines.append("\nMacro F1 for each product category:")
    for category, group in results.groupby("category"):
        score = macro_f1(group["suspicious"], group["score"] >= 0.5)
        lines.append(f"{score:.3f}  {category} ({len(group)} reviews)")

    lines.append("\nHonest reviews the model was most wrong about:")
    for _, review in honest.nlargest(5, "score").iterrows():
        lines.append(f"{review['score']:.2f}  {' '.join(review['text_'].split())[:150]}")

    report = "\n".join(lines) + "\n"
    (FOLDER / "evaluation_report.txt").write_text(report, encoding="utf-8")
    joblib.dump(best_model, FOLDER / "model.joblib")
    print(report)
    print("Saved model.joblib and evaluation_report.txt")


if __name__ == "__main__":
    main()

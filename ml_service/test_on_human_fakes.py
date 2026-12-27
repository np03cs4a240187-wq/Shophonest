"""Tests the finished model on a different kind of fake: reviews written by people.

The model learned from computer-written product reviews. This checks if it also
works on hotel reviews that people were paid to invent (Ott et al., 2011, 2013).

Run it after train_model.py:  py test_on_human_fakes.py
"""

from pathlib import Path

import joblib
from sklearn.metrics import classification_report, confusion_matrix

FOLDER = Path(__file__).parent
HOTEL_DATA = FOLDER / "data" / "op_spam_v1.4"

texts = []
labels = []
for file in sorted(HOTEL_DATA.rglob("*.txt")):
    # File names start with t (truthful) or d (deceptive), like d_hilton_1.txt
    if file.name.startswith(("t_", "d_")):
        texts.append(file.read_text(encoding="utf-8"))
        labels.append(1 if file.name.startswith("d_") else 0)

if not texts:
    raise SystemExit(f"Hotel reviews not found: {HOTEL_DATA}\nRead data/PUT_DATASET_HERE.txt first.")

model = joblib.load(FOLDER / "model.joblib")
guesses = model.predict(texts)

report = f"Data: {HOTEL_DATA.name}, {len(texts)} hotel reviews the model has never seen\n\n"
report += classification_report(
    labels, guesses, target_names=["truthful", "deceptive"], digits=3, zero_division=0
)
report += "\nConfusion matrix (rows = true label, columns = guess):\n"
report += f"{confusion_matrix(labels, guesses)}\n"

(FOLDER / "evaluation_human_fakes.txt").write_text(report, encoding="utf-8")
print(report)

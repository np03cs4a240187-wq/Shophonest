"""Small web service that lets the PHP website use the Python model.

Run it and leave the window open:  py app.py
"""

from pathlib import Path

import joblib
from flask import Flask, jsonify, request

app = Flask(__name__)
model = joblib.load(Path(__file__).parent / "model.joblib")


@app.post("/predict")
def predict():
    data = request.get_json(silent=True)
    texts = data.get("texts") if isinstance(data, dict) else None

    if not isinstance(texts, list) or not texts or not all(isinstance(t, str) for t in texts):
        return jsonify({"error": "Send a list of review texts"}), 400

    # predict_proba gives two numbers per review: [original, suspicious].
    # We only need the second one.
    probabilities = model.predict_proba(texts)[:, 1]
    return jsonify({"scores": [round(float(p), 4) for p in probabilities]})


if __name__ == "__main__":
    # 127.0.0.1 means only this computer can use the service.
    app.run(host="127.0.0.1", port=5000)

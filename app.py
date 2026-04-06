from flask import Flask, request, jsonify
import pickle
import os

app = Flask(__name__)

MODEL_PATH = os.path.join(os.path.dirname(__file__), "model", "model.pkl")

if not os.path.exists(MODEL_PATH):
    raise FileNotFoundError(f"Modèle introuvable : {MODEL_PATH}. Exécutez train.py d'abord.")

with open(MODEL_PATH, "rb") as f:
    model = pickle.load(f)

@app.route("/predict", methods=["POST"])
def predict():
    data = request.get_json(force=True)

    try:
        orders = int(data.get("orders", 0))
        visits = int(data.get("visits", 0))
        avg_basket = float(data.get("avg_basket", 0.0))
    except (ValueError, TypeError):
        return jsonify({"error": "Données invalides"}), 400

    prediction = model.predict([[orders, visits, avg_basket]])
    return jsonify({
        "predicted_revenue": float(prediction[0])
    })

@app.route("/health", methods=["GET"])
def health():
    return jsonify({"status": "ok"})

if __name__ == "__main__":
    app.run(debug=True, host="127.0.0.1", port=5000)

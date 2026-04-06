import os
import pickle
import pandas as pd
from sklearn.model_selection import train_test_split
from sklearn.linear_model import LinearRegression

BASE_DIR = os.path.dirname(__file__)
MODEL_DIR = os.path.join(BASE_DIR, "model")

# Dataset de démonstration
data = {
    "orders": [1, 2, 5, 10, 7, 3, 8, 12, 4, 6, 9, 11, 15, 18, 20, 2, 14, 16, 13, 17],
    "visits": [5, 10, 20, 50, 30, 15, 40, 60, 18, 22, 45, 55, 70, 68, 80, 12, 66, 72, 58, 75],
    "avg_basket": [50, 80, 100, 200, 150, 90, 180, 220, 85, 110, 190, 210, 240, 230, 250, 65, 215, 235, 205, 245],
    "revenue": [50, 160, 500, 2000, 1050, 270, 1440, 2640, 340, 660, 1710, 2310, 3600, 4140, 5000, 156, 3010, 3760, 2665, 4085]
}

df = pd.DataFrame(data)
X = df[["orders", "visits", "avg_basket"]]
y = df["revenue"]

X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

model = LinearRegression()
model.fit(X_train, y_train)

os.makedirs(MODEL_DIR, exist_ok=True)
model_path = os.path.join(MODEL_DIR, "model.pkl")
with open(model_path, "wb") as f:
    pickle.dump(model, f)

train_score = model.score(X_train, y_train)
test_score = model.score(X_test, y_test)

print("Modèle entraîné et sauvegardé dans :", model_path)
print(f"Score entraînement : {train_score:.4f}")
print(f"Score test : {test_score:.4f}")

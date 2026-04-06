<?php
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $orders = $_POST["orders"];
    $visits = $_POST["visits"];
    $basket = $_POST["basket"];

    $data = array(
        "orders" => (int)$orders,
        "visits" => (int)$visits,
        "avg_basket" => (float)$basket
    );

    $data_json = json_encode($data);

    $ch = curl_init("http://127.0.0.1:5000/predict");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data_json);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json'
    ));

    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        $result = "Erreur API : " . $error;
    } else {
        $response_data = json_decode($response, true);
        if (isset($response_data["predicted_revenue"])) {
            $result = "CA prédit : " . round($response_data["predicted_revenue"], 2) . " MAD";
        } else {
            $result = "Erreur lors de la prédiction";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Analyse Client - Prédiction CA</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            color: #222;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }
        .box {
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 12px 24px rgba(0,0,0,0.12);
            width: 360px;
        }
        h2 {
            margin-top: 0;
            color: #333;
        }
        input {
            width: 100%;
            padding: 12px 14px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #0056d6;
        }
        .result {
            margin-top: 20px;
            padding: 14px;
            background: #f8f9fa;
            border-radius: 10px;
            color: #084298;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="box">
    <h2>Prédiction du CA client</h2>
    <form method="POST">
        <input type="number" name="orders" placeholder="Nombre de commandes" required min="0">
        <input type="number" name="visits" placeholder="Nombre de visites" required min="0">
        <input type="number" step="0.01" name="basket" placeholder="Panier moyen" required min="0">
        <button type="submit">Prédire</button>
    </form>
    <?php if ($result !== "") : ?>
        <div class="result"><?= htmlspecialchars($result) ?></div>
    <?php endif; ?>
</div>
</body>
</html>

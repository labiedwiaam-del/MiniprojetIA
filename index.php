<?php
$result = "";
$predicted = null;
$client_type = "";
$color = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $orders     = $_POST["orders"];
    $visits     = $_POST["visits"];
    $basket     = $_POST["basket"];

    $data = array(
        "orders"     => (int)$orders,
        "visits"     => (int)$visits,
        "avg_basket" => (float)$basket
    );

    $ch = curl_init("http://127.0.0.1:5000/predict");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        $result = "Erreur API : " . $error;
    } else {
        $resp = json_decode($response, true);
        if (isset($resp["predicted_revenue"])) {
            $predicted = round($resp["predicted_revenue"], 2);
            if ($predicted >= 2000) {
                $client_type = "Client Fidèle";
                $color = "#22c55e";
                $icon = "⭐";
            } elseif ($predicted >= 500) {
                $client_type = "Client Régulier";
                $color = "#f59e0b";
                $icon = "🔄";
            } else {
                $client_type = "Client Occasionnel";
                $color = "#ef4444";
                $icon = "👤";
            }
        } else {
            $result = "Erreur lors de la prédiction.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Micro-service IA – Analyse Client</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #0f172a; color: #e2e8f0; min-height: 100vh; }

        header {
            background: linear-gradient(135deg, #1e3a5f, #0f172a);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #1e40af;
        }
        header .brand h1 { font-size: 20px; color: #60a5fa; font-weight: 700; }
        header .brand p { font-size: 12px; color: #94a3b8; margin-top: 2px; }
        header .author { text-align: right; }
        header .author span { display: block; font-size: 13px; color: #94a3b8; }
        header .author strong { font-size: 15px; color: #e2e8f0; }
        .badge {
            display: inline-block; background: #1e40af; color: #93c5fd;
            font-size: 11px; padding: 3px 10px; border-radius: 20px; margin-top: 5px;
        }

        main { max-width: 1100px; margin: 40px auto; padding: 0 20px; }

        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 40px; }
        .stat-card {
            background: #1e293b; border: 1px solid #334155;
            border-radius: 12px; padding: 24px; text-align: center;
        }
        .stat-card .stat-icon { font-size: 32px; margin-bottom: 10px; }
        .stat-card .stat-value { font-size: 28px; font-weight: 700; color: #60a5fa; }
        .stat-card .stat-label { font-size: 13px; color: #94a3b8; margin-top: 4px; }

        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        .card { background: #1e293b; border: 1px solid #334155; border-radius: 16px; padding: 30px; }
        .card h2 { font-size: 16px; color: #60a5fa; margin-bottom: 24px; }

        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 13px; color: #94a3b8; margin-bottom: 6px; }
        .form-group input {
            width: 100%; padding: 12px 16px; background: #0f172a;
            border: 1px solid #334155; border-radius: 8px; color: #e2e8f0; font-size: 14px;
        }
        .form-group input:focus { outline: none; border-color: #3b82f6; }
        .btn {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white; border: none; border-radius: 10px;
            font-size: 15px; font-weight: 600; cursor: pointer; margin-top: 8px;
        }
        .btn:hover { opacity: 0.9; }

        .result-box { text-align: center; padding: 20px 0; }
        .result-ca { font-size: 48px; font-weight: 800; color: #60a5fa; margin: 16px 0 8px; }
        .result-mad { font-size: 18px; color: #94a3b8; }
        .client-badge {
            display: inline-block; padding: 10px 28px;
            border-radius: 30px; font-size: 16px; font-weight: 700; margin-top: 20px;
        }
        .result-empty { color: #475569; font-size: 14px; text-align: center; padding: 40px 0; }
        .error-msg { color: #ef4444; font-size: 13px; text-align: center; padding: 20px 0; }

        .arch { margin-top: 24px; grid-column: span 2; background: #1e293b; border: 1px solid #334155; border-radius: 16px; padding: 30px; }
        .arch h2 { font-size: 16px; color: #60a5fa; margin-bottom: 20px; }
        .arch-flow { display: flex; align-items: center; justify-content: center; gap: 12px; flex-wrap: wrap; }
        .arch-step {
            background: #0f172a; border: 1px solid #334155;
            border-radius: 10px; padding: 14px 20px; text-align: center; min-width: 130px;
        }
        .arch-step .step-icon { font-size: 24px; }
        .arch-step .step-title { font-size: 13px; font-weight: 600; color: #e2e8f0; margin-top: 6px; }
        .arch-step .step-sub { font-size: 11px; color: #64748b; margin-top: 2px; }
        .arch-arrow { font-size: 22px; color: #3b82f6; }

        footer { text-align: center; padding: 30px; color: #475569; font-size: 12px; margin-top: 20px; }
    </style>
</head>
<body>

<header>
    <div class="brand">
        <h1>🤖 Micro-service IA – Analyse Client</h1>
        <p>Prédiction du Chiffre d'Affaires par Machine Learning</p>
    </div>
    <div class="author">
        <span>Réalisé par</span>
        <strong>LABIED WIAAM</strong>
        <div class="badge">Python · Flask · PHP · scikit-learn</div>
    </div>
</header>

<main>

    <div class="stats">
        <div class="stat-card">
            <div class="stat-icon">🧠</div>
            <div class="stat-value">ML</div>
            <div class="stat-label">Régression Linéaire</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">📊</div>
            <div class="stat-value">99%</div>
            <div class="stat-label">Score d'entraînement</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">⚡</div>
            <div class="stat-value">API</div>
            <div class="stat-label">Flask REST · Port 5000</div>
        </div>
    </div>

    <div class="grid">

        <div class="card">
            <h2>📋 Données Client</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Nombre de commandes</label>
                    <input type="number" name="orders" placeholder="ex: 10" min="0"
                        value="<?= isset($_POST['orders']) ? htmlspecialchars($_POST['orders']) : '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Nombre de visites</label>
                    <input type="number" name="visits" placeholder="ex: 50" min="0"
                        value="<?= isset($_POST['visits']) ? htmlspecialchars($_POST['visits']) : '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Panier moyen (MAD)</label>
                    <input type="number" step="0.01" name="basket" placeholder="ex: 200" min="0"
                        value="<?= isset($_POST['basket']) ? htmlspecialchars($_POST['basket']) : '' ?>" required>
                </div>
                <button type="submit" class="btn">🔍 Analyser le client</button>
            </form>
        </div>

        <div class="card">
            <h2>📈 Résultat de la Prédiction</h2>
            <?php if ($predicted !== null): ?>
                <div class="result-box">
                    <div style="color:#94a3b8; font-size:13px;">Chiffre d'Affaires Prédit</div>
                    <div class="result-ca"><?= number_format($predicted, 2) ?></div>
                    <div class="result-mad">MAD</div>
                    <div class="client-badge" style="background:<?= $color ?>22; color:<?= $color ?>; border: 1px solid <?= $color ?>;">
                        <?= $icon ?> <?= $client_type ?>
                    </div>
                    <div style="margin-top:24px; font-size:12px; color:#475569;">
                        Basé sur : <?= htmlspecialchars($_POST['orders']) ?> commandes ·
                        <?= htmlspecialchars($_POST['visits']) ?> visites ·
                        <?= htmlspecialchars($_POST['basket']) ?> MAD panier
                    </div>
                </div>
            <?php elseif ($result !== ""): ?>
                <div class="error-msg">⚠️ <?= htmlspecialchars($result) ?></div>
            <?php else: ?>
                <div class="result-empty">
                    <div style="font-size:48px; margin-bottom:12px;">📊</div>
                    Remplissez le formulaire et cliquez sur<br>
                    <strong style="color:#60a5fa;">Analyser le client</strong><br>
                    pour obtenir une prédiction.
                </div>
            <?php endif; ?>
        </div>

        <div class="arch">
            <h2>🏗️ Architecture du Micro-service</h2>
            <div class="arch-flow">
                <div class="arch-step">
                    <div class="step-icon">🌐</div>
                    <div class="step-title">Frontend</div>
                    <div class="step-sub">PHP · HTML/CSS</div>
                </div>
                <div class="arch-arrow">→</div>
                <div class="arch-step">
                    <div class="step-icon">📡</div>
                    <div class="step-title">API REST</div>
                    <div class="step-sub">HTTP · JSON</div>
                </div>
                <div class="arch-arrow">→</div>
                <div class="arch-step">
                    <div class="step-icon">⚙️</div>
                    <div class="step-title">Flask</div>
                    <div class="step-sub">Python · Port 5000</div>
                </div>
                <div class="arch-arrow">→</div>
                <div class="arch-step">
                    <div class="step-icon">🤖</div>
                    <div class="step-title">Modèle ML</div>
                    <div class="step-sub">scikit-learn · .pkl</div>
                </div>
                <div class="arch-arrow">→</div>
                <div class="arch-step">
                    <div class="step-icon">📊</div>
                    <div class="step-title">Prédiction</div>
                    <div class="step-sub">CA en MAD</div>
                </div>
            </div>
        </div>

    </div>
</main>

<footer>
    LABIED WIAAM · Micro-service IA d'analyse client · Python + Flask + PHP + scikit-learn
</footer>

</body>
</html>

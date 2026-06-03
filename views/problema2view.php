<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema #2 – Suma 1 al 1000</title>
    <link rel="stylesheet" href="../includes/styles.css">
</head>
<body>
<header class="header">
    <div>
        <h1>Problema #2 — Suma del 1 al 1,000</h1>
        <p>Cálculo mediante estructura repetitiva for</p>
    </div>
</header>

<main>
    <div class="card">
        <h2>Resultado</h2>
        <div class="resultado">
            <p>La suma de todos los números del <strong>1</strong> al <strong>1,000</strong> es:</p>
            <p style="font-size:2rem; font-weight:800; color:#2b6cb0; margin-top:10px;">
                <?= number_format($suma) ?>
            </p>
            <p style="color:#718096; margin-top:8px; font-size:0.85rem;">
                Fórmula de Gauss: n(n+1)/2 = 1000 × 1001 / 2 = 500,500
            </p>
        </div>
        <?= Utilidades::enlaceMenu() ?>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>

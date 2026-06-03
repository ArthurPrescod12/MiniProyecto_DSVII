<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema #4 – Pares e Impares</title>
    <link rel="stylesheet" href="../includes/styles.css">
</head>
<body>
<header class="header">
    <div>
        <h1>Problema #4 — Suma de Pares e Impares</h1>
        <p>Números del 1 al 200</p>
    </div>
</header>

<main>
    <div class="card">
        <h2>Resultados (1 – 200)</h2>
        <div class="resultado">
            <p>Suma de números <strong>pares</strong>:
                <strong style="color:#2b6cb0; font-size:1.3rem;">
                    <?= number_format($resultado['sumaPares']) ?>
                </strong>
            </p>
            <p style="margin-top:10px;">Suma de números <strong>impares</strong>:
                <strong style="color:#2c5282; font-size:1.3rem;">
                    <?= number_format($resultado['sumaImpares']) ?>
                </strong>
            </p>
            <p style="margin-top:10px; color:#718096; font-size:0.85rem;">
                Total combinado: <?= number_format($resultado['sumaPares'] + $resultado['sumaImpares']) ?>
                (equivale a la suma del 1 al 200)
            </p>
        </div>
        <?= Utilidades::enlaceMenu() ?>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>

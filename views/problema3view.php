<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema #3 – Múltiplos de 4</title>
    <link rel="stylesheet" href="../includes/styles.css">
</head>
<body>
<header class="header">
    <div>
        <h1>Problema #3 — Múltiplos de 4</h1>
        <p>Genera los N primeros múltiplos de 4</p>
    </div>
</header>

<main>
    <div class="card">
        <h2>Ingresa la cantidad N</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label for="n">Cantidad de múltiplos (N):</label>
                <input type="number" id="n" name="n" min="1"
                       value="<?= isset($_POST['n']) ? (int)$_POST['n'] : '' ?>"
                       placeholder="Ej: 10" required>
            </div>
            <button type="submit" class="btn-primary">Generar</button>
        </form>

        <?php if (!empty($errores)): ?>
            <?php foreach ($errores as $error): ?>
                <div class="alerta-error"><?= $error ?></div>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if ($resultado): ?>
        <div class="resultado">
            <h3>Primeros <?= count($resultado['multiplos']) ?> múltiplos de 4</h3>
            <?php if ($resultado['desbordamiento']): ?>
                <p style="color:#e53e3e; font-weight:600;">Se detectó desbordamiento antes de completar N múltiplos.</p>
            <?php endif; ?>
            <div style="display:flex; flex-wrap:wrap; gap:8px; margin-top:12px;">
                <?php foreach ($resultado['multiplos'] as $idx => $m): ?>
                    <span style="background:#ebf4ff; border:1px solid #bee3f8; padding:4px 10px; border-radius:6px; font-size:0.9rem;">
                        4×<?= $idx+1 ?> = <strong><?= number_format($m) ?></strong>
                    </span>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <?= Utilidades::enlaceMenu() ?>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>

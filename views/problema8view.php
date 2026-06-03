<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema #8 – Estación del Año</title>
    <link rel="stylesheet" href="../includes/styles.css">
</head>
<body>
<header class="header">
    <div>
        <h1>Problema #8 — Estación del Año</h1>
    </div>
</header>

<main>
    <div class="card">
        <h2>¿Qué estación es?</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label for="fecha">Fecha:</label>
                <input type="date" id="fecha" name="fecha"
                       value="<?= isset($_POST['fecha']) ? htmlspecialchars($_POST['fecha'], ENT_QUOTES, 'UTF-8') : '' ?>"
                       required>
            </div>
            <button type="submit" class="btn-primary">Mostrar</button>
        </form>

        <?php if (!empty($errores)): ?>
            <?php foreach ($errores as $error): ?>
                <div class="alerta-error"><?= $error ?></div>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if ($resultado): ?>
        <div class="resultado" style="text-align:center;">
            <p>Fecha ingresada: <strong><?= date('d/m/Y', strtotime($resultado['fecha'])) ?></strong></p>
            <img src="<?= htmlspecialchars($resultado['imagen'], ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($resultado['estacion'], ENT_QUOTES, 'UTF-8') ?>"
                style="max-width:50%; border-radius:12px; margin:12px 0;">
            <p>La estación es: <strong style="font-size:1.5rem;"><?= Utilidades::sanitizarTexto($resultado['estacion']) ?></strong></p>
        </div>
        <?php endif; ?>
        <?= Utilidades::enlaceMenu() ?>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema #1 – Estadísticas</title>
    <link rel="stylesheet" href="../includes/styles.css">
</head>
<body>
<header class="header">
    <div>
        <h1>Problema #1 — Estadísticas de 5 Números</h1>
        <p>Media, desviación estándar, mínimo y máximo</p>
    </div>
</header>

<main>
    <div class="card">
        <h2>Ingresa 5 Números Positivos</h2>
        <form method="POST" action="">
            <?php for ($i = 1; $i <= 5; $i++): ?>
            <div class="form-group">
                <label for="num<?= $i ?>">Número <?= $i ?>:</label>
                <input type="number" step="any" id="num<?= $i ?>" name="num<?= $i ?>"
                       value="<?= isset($numeros) && isset($numeros[$i-1]) ? $numeros[$i-1] : '' ?>"
                       placeholder="Ingrese un número positivo" required>
            </div>
            <?php endfor; ?>
            <button type="submit" class="btn-primary">Calcular</button>
        </form>

        <?php if (!empty($errores)): ?>
            <?php foreach ($errores as $error): ?>
                <div class="alerta-error"><?= $error ?></div>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if ($resultado): ?>
        <div class="resultado">
            <h3>Resultados</h3>
            <p>Números ingresados: <strong><?= implode(', ', $resultado['numeros']) ?></strong></p>
            <p>Media: <strong><?= $resultado['media'] ?></strong></p>
            <p>Desviación estándar: <strong><?= $resultado['desviacion'] ?></strong></p>
            <p>Mínimo: <strong><?= $resultado['minimo'] ?></strong></p>
            <p>Máximo: <strong><?= $resultado['maximo'] ?></strong></p>
        </div>
        <?php endif; ?>

        <?= Utilidades::enlaceMenu() ?>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema #7 – Calculadora Estadística</title>
    <link rel="stylesheet" href="../includes/styles.css">
</head>
<body>
<header class="header">
    <div>
        <h1>Problema #7 — Calculadora de Datos Estadísticos</h1>
        <p>Promedio · Desviación · Mínimo · Máximo</p>
    </div>
</header>

<main>
    <div class="card">
        <h2>Ingresa las Notas</h2>
        <?php if (!isset($_POST['cantidad']) || !empty($errores)): ?>
        <form method="POST" action="">
            <div class="form-group">
                <label for="cantidad">¿Cuántas notas deseas ingresar?:</label>
                <input type="number" id="cantidad" name="cantidad" min="2"
                       value="<?= isset($_POST['cantidad']) ? (int)$_POST['cantidad'] : '' ?>"
                       placeholder="Ej: 5" required>
            </div>
            <button type="submit" class="btn-primary">Continuar</button>
        </form>
        <?php endif; ?>

        <?php if (!empty($errores)): ?>
            <?php foreach ($errores as $error): ?>
                <div class="alerta-error"><?= $error ?></div>
            <?php endforeach; ?>
        <?php endif; ?>
        <?php if (isset($_POST['cantidad']) && Utilidades::validarEnteroPositivo($_POST['cantidad']) && (int)$_POST['cantidad'] >= 2 && $resultado === null): ?>
        <?php $cant = (int)$_POST['cantidad']; ?>
        <form method="POST" action="">
            <input type="hidden" name="cantidad" value="<?= $cant ?>">
            <?php for ($i = 1; $i <= $cant; $i++): ?>
            <div class="form-group">
                <label for="nota<?= $i ?>">Nota <?= $i ?> (0–100):</label>
                <input type="number" step="0.01" id="nota<?= $i ?>" name="nota<?= $i ?>"
                       min="0" max="100"
                       value="<?= isset($_POST["nota{$i}"]) ? htmlspecialchars($_POST["nota{$i}"], ENT_QUOTES, 'UTF-8') : '' ?>"
                       placeholder="0 – 100" required>
            </div>
            <?php endfor; ?>
            <button type="submit" class="btn-primary">Calcular</button>
        </form>
        <?php endif; ?>

        <?php if ($resultado): ?>
        <div class="resultado">
            <h3>Estadísticas de <?= $resultado['cantidad'] ?> notas</h3>
            <p>Promedio: <strong><?= $resultado['promedio'] ?></strong></p>
            <p>Desviación estándar: <strong><?= $resultado['desviacion'] ?></strong></p>
            <p>Nota mínima: <strong><?= $resultado['minimo'] ?></strong></p>
            <p>Nota máxima: <strong><?= $resultado['maximo'] ?></strong></p>
        </div>
        <?php endif; ?>

        <?= Utilidades::enlaceMenu() ?>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema #9 – Potencias</title>
    <link rel="stylesheet" href="../includes/styles.css">
</head>
<body>
<header class="header">
    <div>
        <h1>Problema #9 — Primeras 15 Potencias</h1>
        <p>Ingresa un número del 1 al 9</p>
    </div>
</header>

<main>
    <div class="card">
        <h2>Genera las Potencias</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label for="base">Base (1 – 9):</label>
                <input type="number" id="base" name="base" min="1" max="9"
                       value="<?= isset($_POST['base']) ? (int)$_POST['base'] : '' ?>"
                       placeholder="Ej: 4" required>
            </div>
            <button type="submit" class="btn-primary">Calcular</button>
        </form>

        <?php if (!empty($errores)): ?>
            <?php foreach ($errores as $error): ?>
                <div class="alerta-error"><?= $error ?></div>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if ($resultado): ?>
        <div class="resultado">
            <h3>Primeras 15 potencias de <?= $resultado['base'] ?></h3>
            <table>
                <tr><th>Expresión</th><th>Resultado</th></tr>
                <?php foreach ($resultado['potencias'] as $fila): ?>
                <tr>
                    <td><?= $fila['expresion'] ?></td>
                    <td><?= number_format($fila['resultado']) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
        <?php endif; ?>

        <?= Utilidades::enlaceMenu() ?>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema #6 – Presupuesto Hospitalario</title>
    <link rel="stylesheet" href="../includes/styles.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
</head>
<body>
<header class="header">
    <div>
        <h1>Problema #6 — Presupuesto Hospitalario</h1>
        <p>Ginecología · Traumatología · Pediatría</p>
    </div>
</header>

<main>
    <div class="card">
        <h2>Ingresa el Presupuesto Anual</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label for="presupuesto">Presupuesto total ($):</label>
                <input type="number" step="0.01" id="presupuesto" name="presupuesto"
                       value="<?= isset($_POST['presupuesto']) ? htmlspecialchars($_POST['presupuesto'], ENT_QUOTES, 'UTF-8') : '' ?>"
                       placeholder="Ej: 20000" required>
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
            <h3>Distribución del presupuesto: $<?= number_format($resultado['total'], 2) ?></h3>
            <table>
                <tr><th>Área</th><th>Porcentaje</th><th>Monto</th></tr>
                <?php foreach ($resultado['distribucion'] as $fila): ?>
                <tr>
                    <td><?= Utilidades::sanitizarTexto($fila['area']) ?></td>
                    <td><?= $fila['porcentaje'] ?>%</td>
                    <td>$<?= number_format($fila['monto'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>

            <div class="grafica-container">
                <canvas id="graficaPresupuesto"></canvas>
            </div>
        </div>

        <script>
        const ctx = document.getElementById('graficaPresupuesto').getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: <?= json_encode(array_column($resultado['distribucion'], 'area')) ?>,
                datasets: [{
                    data: <?= json_encode(array_column($resultado['distribucion'], 'monto')) ?>,
                    backgroundColor: ['#4299e1','#f6ad55','#fc8181'],
                }]
            },
            options: {
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: {
                        callbacks: {
                            label: ctx => ' $' + ctx.parsed.toLocaleString('en-US', {minimumFractionDigits:2})
                        }
                    }
                }
            }
        });
        </script>
        <?php endif; ?>

        <?= Utilidades::enlaceMenu() ?>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>

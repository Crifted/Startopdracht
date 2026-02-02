<?php
declare(strict_types=1);

$pageTitle = 'Fout op server';
ob_start();
?>
<section class="card">
    <h2>Oeps, er ging iets mis.</h2>
    <p>Er is een serverfout opgetreden. Probeer het later opnieuw.</p>
    <?php if (!empty($errorMessage)): ?>
        <p class="muted">Details: <?= htmlspecialchars($errorMessage); ?></p>
    <?php endif; ?>
    <a class="link" href="index.php">Terug naar overzicht</a>
</section>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>

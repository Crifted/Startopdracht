<?php
declare(strict_types=1);

$pageTitle = 'Pagina niet gevonden';
ob_start();
?>
<section class="card">
    <h2>404 - Pagina niet gevonden</h2>
    <p>De pagina die je zoekt bestaat niet of is verplaatst.</p>
    <a class="link" href="index.php">Terug naar overzicht</a>
</section>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>

<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? 'Takenplanner';
$message = $_GET['message'] ?? '';
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-content">
            <div class="brand">
                <h1>Takenplanner</h1>
            </div>
            <nav class="nav-actions">
                <a class="nav-link" href="index.php">Overzicht</a>
                <a class="button" href="index.php?action=create">Nieuwe taak</a>
            </nav>
        </div>
    </header>

    <main class="container main-content">
        <?php if ($message): ?>
            <div class="alert success"><?= htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert error"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?= $content ?? ''; ?>
    </main>

    <footer class="site-footer">
        <div class="container footer-content">
            <span>Gemaakt voor jouw planning.</span>
            <span class="muted">Takenplanner · <?= date('Y'); ?></span>
        </div>
    </footer>

    <script src="assets/js/app.js" defer></script>
</body>
</html>

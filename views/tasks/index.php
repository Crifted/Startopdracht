<?php
declare(strict_types=1);

$pageTitle = 'Takenoverzicht';
$taskCount = is_array($tasks) ? count($tasks) : 0;
$openCount = is_array($tasks) ? count(array_filter($tasks, fn($task) => ($task['status'] ?? '') === 'open')) : 0;
$progressCount = is_array($tasks) ? count(array_filter($tasks, fn($task) => ($task['status'] ?? '') === 'in_progress')) : 0;
$doneCount = is_array($tasks) ? count(array_filter($tasks, fn($task) => ($task['status'] ?? '') === 'done')) : 0;
ob_start();
?>
<section class="card hero">
    <div>
        <h2>Welkom terug</h2>
        <p class="muted">Beheer je taken snel, duidelijk en zonder stress.</p>
    </div>
    <div class="hero-actions">
        <a class="button" href="index.php?action=create">Nieuwe taak</a>
        <a class="ghost-button" href="index.php">Alles tonen</a>
    </div>
    <div class="stats">
        <div class="stat">
            <span class="stat-label">Totaal</span>
            <span class="stat-value"><?= $taskCount; ?></span>
        </div>
        <div class="stat">
            <span class="stat-label">Open</span>
            <span class="stat-value"><?= $openCount; ?></span>
        </div>
        <div class="stat">
            <span class="stat-label">Bezig</span>
            <span class="stat-value"><?= $progressCount; ?></span>
        </div>
        <div class="stat">
            <span class="stat-label">Afgerond</span>
            <span class="stat-value"><?= $doneCount; ?></span>
        </div>
    </div>
</section>

<section class="card">
    <h2>Zoeken en filteren</h2>
    <form class="filters" method="get" action="index.php">
        <input type="text" name="q" placeholder="Zoek op titel of omschrijving" value="<?= htmlspecialchars($filters['q'] ?? ''); ?>">
        <select name="status">
            <option value="">Alle statussen</option>
            <option value="open" <?= ($filters['status'] ?? '') === 'open' ? 'selected' : ''; ?>>Open</option>
            <option value="in_progress" <?= ($filters['status'] ?? '') === 'in_progress' ? 'selected' : ''; ?>>Bezig</option>
            <option value="done" <?= ($filters['status'] ?? '') === 'done' ? 'selected' : ''; ?>>Afgerond</option>
        </select>
        <select name="category_id">
            <option value="">Alle categorieën</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id']; ?>" <?= ((string) ($filters['category_id'] ?? '') === (string) $category['id']) ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($category['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filter</button>
        <a class="link" href="index.php">Reset</a>
    </form>
</section>

<section class="card">
    <div class="card-header">
        <h2>Taken</h2>
        <a class="button" href="index.php?action=create">Nieuwe taak</a>
    </div>

    <?php if (!$tasks): ?>
        <p class="empty-state">Geen taken gevonden. Maak je eerste taak aan.</p>
    <?php else: ?>
        <div class="table-wrapper">
            <table class="table">
            <thead>
                <tr>
                    <th>Titel</th>
                    <th>Categorie</th>
                    <th>Status</th>
                    <th>Deadline</th>
                    <th>Acties</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($task['title']); ?></strong>
                            <?php if (!empty($task['description'])): ?>
                                <div class="muted"><?= nl2br(htmlspecialchars($task['description'])); ?></div>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($task['category_name']); ?></td>
                        <td>
                            <span class="status <?= htmlspecialchars($task['status']); ?>">
                                <?= htmlspecialchars(str_replace('_', ' ', $task['status'])); ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($task['due_date']); ?></td>
                        <td class="actions">
                            <a class="link" href="index.php?action=edit&id=<?= (int) $task['id']; ?>">Wijzig</a>
                            <form method="post" action="index.php?action=delete" class="inline-form" onsubmit="return confirm('Taak verwijderen?');">
                                <input type="hidden" name="id" value="<?= (int) $task['id']; ?>">
                                <button type="submit" class="link danger">Verwijder</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>

<?php
declare(strict_types=1);

$pageTitle = 'Taak wijzigen';
ob_start();
?>
<section class="card form-card">
    <h2>Taak wijzigen</h2>
    <p class="muted">Werk je taak bij en houd je planning up-to-date.</p>
    <?php if (!empty($errors)): ?>
        <div class="alert error">Controleer de velden hieronder.</div>
    <?php endif; ?>
    <form id="task-form" class="form-grid" method="post" action="index.php?action=update" novalidate>
        <input type="hidden" name="id" value="<?= (int) ($old['id'] ?? 0); ?>">
        <label>
            Titel *
            <input type="text" name="title" required minlength="3" value="<?= htmlspecialchars($old['title'] ?? ''); ?>">
            <?php if (!empty($errors['title'])): ?>
                <span class="field-error"><?= htmlspecialchars($errors['title']); ?></span>
            <?php endif; ?>
            <span class="field-hint">Maak het kort en duidelijk.</span>
        </label>

        <label>
            Omschrijving
            <textarea name="description" rows="4"><?= htmlspecialchars($old['description'] ?? ''); ?></textarea>
            <span class="field-hint">Optioneel. Voeg extra details toe.</span>
        </label>

        <label>
            Status *
            <select name="status" required>
                <option value="open" <?= ($old['status'] ?? '') === 'open' ? 'selected' : ''; ?>>Open</option>
                <option value="in_progress" <?= ($old['status'] ?? '') === 'in_progress' ? 'selected' : ''; ?>>Bezig</option>
                <option value="done" <?= ($old['status'] ?? '') === 'done' ? 'selected' : ''; ?>>Afgerond</option>
            </select>
            <?php if (!empty($errors['status'])): ?>
                <span class="field-error"><?= htmlspecialchars($errors['status']); ?></span>
            <?php endif; ?>
            <span class="field-hint">Houd je planning realistisch.</span>
        </label>

        <label>
            Deadline *
            <input type="date" name="due_date" required value="<?= htmlspecialchars($old['due_date'] ?? ''); ?>">
            <?php if (!empty($errors['due_date'])): ?>
                <span class="field-error"><?= htmlspecialchars($errors['due_date']); ?></span>
            <?php endif; ?>
            <span class="field-hint">Kies de laatste datum voor afronding.</span>
        </label>

        <label>
            Categorie *
            <select name="category_id" required>
                <option value="">Kies categorie</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id']; ?>" <?= ((string) ($old['category_id'] ?? '') === (string) $category['id']) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($category['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['category_id'])): ?>
                <span class="field-error"><?= htmlspecialchars($errors['category_id']); ?></span>
            <?php endif; ?>
            <span class="field-hint">Gebruik categorieën voor snel filteren.</span>
        </label>

        <div class="form-actions">
            <button type="submit" class="button">Opslaan</button>
            <a class="ghost-button" href="index.php">Annuleren</a>
        </div>
    </form>
</section>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>

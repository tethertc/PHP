<?php
use App\Support\Csrf;

$isEdit = ($mode ?? 'create') === 'edit';
$action = $isEdit ? '/books/' . (int) $book['id'] . '/edit' : '/books';
$cancelUrl = $isEdit ? '/books/' . (int) $book['id'] : '/books';
?>

<div class="card-panel" style="max-width: 600px; margin: 0 auto;">
    <h1 class="page-title" style="margin-bottom: 1.5rem;">
        <?= $isEdit ? 'Редактирование книги' : 'Новая книга' ?>
    </h1>

    <form method="post" action="<?= $action ?>">
        <input type="hidden" name="_csrf" value="<?= e(Csrf::token()) ?>">

        <div class="form-group">
            <label for="isbn">ISBN</label>
            <input id="isbn" type="text" name="isbn" placeholder="Например: 978-5-17-090630-7" value="<?= e((string) ($book['isbn'] ?? '')) ?>">
            <?php if (isset($errors['isbn'])): ?>
                <div class="error-text"><?= e($errors['isbn']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="title">Название книги</label>
            <input id="title" type="text" name="title" placeholder="Например: Война и мир" value="<?= e((string) ($book['title'] ?? '')) ?>">
            <?php if (isset($errors['title'])): ?>
                <div class="error-text"><?= e($errors['title']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="author">Автор</label>
            <input id="author" type="text" name="author" placeholder="Например: Лев Толстой" value="<?= e((string) ($book['author'] ?? '')) ?>">
            <?php if (isset($errors['author'])): ?>
                <div class="error-text"><?= e($errors['author']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="copies">Количество экземпляров</label>
            <input id="copies" type="number" name="copies" min="0" value="<?= e((string) ($book['copies'] ?? '1')) ?>">
            <?php if (isset($errors['copies'])): ?>
                <div class="error-text"><?= e($errors['copies']) ?></div>
            <?php endif; ?>
        </div>

        <div style="display: flex; gap: 0.75rem; margin-top: 1.75rem;">
            <button type="submit" class="btn btn-primary">
                <?= $isEdit ? 'Сохранить изменения' : 'Добавить в каталог' ?>
            </button>
            <a href="<?= $cancelUrl ?>" class="btn btn-secondary">Отмена</a>
        </div>
    </form>
</div>

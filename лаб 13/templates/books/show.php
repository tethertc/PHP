<?php
use App\Support\Csrf;
$copies = (int) $book['copies'];
?>

<div class="card-panel">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem;">
        <div>
            <span style="color: var(--muted); font-size: 0.85rem;">Карточка книги #<?= (int) $book['id'] ?></span>
            <h1 class="page-title" style="margin-top: 0.25rem;"><?= e($book['title']) ?></h1>
        </div>
        <span class="badge <?= $copies === 0 ? 'badge-empty' : '' ?>" style="font-size: 0.9rem; padding: 0.35rem 0.8rem;">
            <?= $copies > 0 ? 'В наличии: ' . $copies . ' экз.' : 'Нет в наличии' ?>
        </span>
    </div>

    <div class="detail-list">
        <div class="detail-label">Автор</div>
        <div class="detail-value"><?= e($book['author']) ?></div>

        <div class="detail-label">ISBN</div>
        <div class="detail-value"><?= e($book['isbn']) ?></div>

        <div class="detail-label">Экземпляров в фонде</div>
        <div class="detail-value"><?= $copies ?></div>
    </div>

    <div class="actions-row">
        <div style="display: flex; gap: 0.75rem;">
            <a href="/books/<?= (int) $book['id'] ?>/edit" class="btn btn-primary">Редактировать</a>
            <a href="/books" class="btn btn-secondary">← Назад к списку</a>
        </div>

        <form method="post" action="/books/<?= (int) $book['id'] ?>/delete" onsubmit="return confirm('Вы уверены, что хотите удалить эту книгу?');">
            <input type="hidden" name="_csrf" value="<?= e(Csrf::token()) ?>">
            <button type="submit" class="btn btn-danger">Удалить книгу</button>
        </form>
    </div>
</div>

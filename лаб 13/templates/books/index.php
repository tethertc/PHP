<div class="page-header">
    <h1 class="page-title">Каталог книг</h1>
    <span style="color: var(--muted); font-size: 0.95rem;">
        Найдено: <strong><?= count($books) ?></strong>
    </span>
</div>

<form method="get" action="/books" class="search-bar">
    <input
        type="text"
        name="author"
        value="<?= e($authorFilter ?? '') ?>"
        placeholder="Введите фамилию или имя автора для фильтрации..."
    >
    <button type="submit" class="btn btn-primary">Найти</button>
    <?php if (($authorFilter ?? '') !== ''): ?>
        <a href="/books" class="btn btn-secondary">Сбросить</a>
    <?php endif; ?>
</form>

<?php if ($books === []): ?>
    <div class="empty-state">
        <p style="font-size: 1.1rem; margin-bottom: 0.5rem;">Книги не найдены</p>
        <p style="margin: 0 0 1.25rem;">Попробуйте изменить фильтр по автору или добавьте новую книгу.</p>
        <a href="/books/create" class="btn btn-primary">+ Добавить первую книгу</a>
    </div>
<?php else: ?>
    <div class="books-grid">
        <?php foreach ($books as $book): ?>
            <?php $copies = (int) $book['copies']; ?>
            <article class="book-card">
                <div>
                    <h2 class="book-title">
                        <a href="/books/<?= (int) $book['id'] ?>"><?= e($book['title']) ?></a>
                    </h2>
                    <div class="book-author"><?= e($book['author']) ?></div>
                </div>
                <div class="book-meta">
                    <span>ISBN: <?= e($book['isbn']) ?></span>
                    <span class="badge <?= $copies === 0 ? 'badge-empty' : '' ?>">
                        <?= $copies > 0 ? $copies . ' экз.' : 'Нет в наличии' ?>
                    </span>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

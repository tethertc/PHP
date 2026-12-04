<?php
use App\Support\Flash;

if (!function_exists('e')) {
    function e(string $value): string {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
$flashes = Flash::consume();
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Библиотека — Каталог книг</title>
    <style>
        :root {
            --bg: #f4f6f9;
            --surface: #ffffff;
            --text: #1e293b;
            --muted: #64748b;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --danger: #dc2626;
            --danger-hover: #b91c1c;
            --border: #e2e8f0;
            --radius: 12px;
            --shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
        }

        * { box-sizing: border-box; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Inter, sans-serif;
            background: var(--bg);
            color: var(--text);
            margin: 0;
            padding: 0;
            line-height: 1.5;
        }

        header {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .nav-inner {
            max-width: 960px;
            margin: 0 auto;
            padding: 0.9rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .brand {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .container {
            max-width: 960px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.55rem 1.1rem;
            border-radius: 8px;
            font-size: 0.92rem;
            font-weight: 500;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-primary {
            background: var(--primary);
            color: #fff;
        }
        .btn-primary:hover { background: var(--primary-hover); }

        .btn-secondary {
            background: var(--surface);
            color: var(--text);
            border-color: var(--border);
        }
        .btn-secondary:hover { background: #f8fafc; }

        .btn-danger {
            background: var(--danger);
            color: #fff;
        }
        .btn-danger:hover { background: var(--danger-hover); }

        .flash {
            padding: 0.9rem 1.2rem;
            border-radius: var(--radius);
            margin-bottom: 1.5rem;
            font-weight: 500;
            border: 1px solid transparent;
        }
        .flash-success {
            background: #ecfdf5;
            color: #065f46;
            border-color: #a7f3d0;
        }
        .flash-error {
            background: #fef2f2;
            color: #991b1b;
            border-color: #fecaca;
        }

        .page-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .page-title {
            margin: 0;
            font-size: 1.75rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .search-bar {
            background: var(--surface);
            padding: 1rem;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-bottom: 1.75rem;
        }

        .search-bar input {
            flex: 1;
            min-width: 220px;
        }

        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.25rem;
        }

        .book-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.35rem;
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .book-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.1);
        }

        .book-title {
            font-size: 1.15rem;
            font-weight: 700;
            margin: 0 0 0.4rem;
        }

        .book-title a {
            color: var(--text);
            text-decoration: none;
        }
        .book-title a:hover { color: var(--primary); }

        .book-author {
            color: var(--muted);
            font-size: 0.95rem;
            margin-bottom: 1rem;
        }

        .book-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            padding-top: 0.85rem;
            border-top: 1px solid var(--border);
            font-size: 0.85rem;
            color: var(--muted);
        }

        .badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            font-weight: 600;
            font-size: 0.8rem;
            background: #eff6ff;
            color: var(--primary);
        }
        .badge-empty {
            background: #fef2f2;
            color: var(--danger);
        }

        .card-panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 2rem;
            box-shadow: var(--shadow);
        }

        .detail-list {
            display: grid;
            grid-template-columns: 180px 1fr;
            gap: 0.85rem 1rem;
            margin: 1.5rem 0;
            padding: 1.25rem 0;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .detail-label { color: var(--muted); font-weight: 500; }
        .detail-value { font-weight: 600; }

        .actions-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .form-group { margin-bottom: 1.25rem; }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.4rem;
            font-size: 0.92rem;
        }

        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 0.6rem 0.85rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.95rem;
            color: var(--text);
            background: #fff;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .error-text {
            color: var(--danger);
            font-size: 0.85rem;
            margin-top: 0.35rem;
            font-weight: 500;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 1.5rem;
            background: var(--surface);
            border-radius: var(--radius);
            border: 1px dashed var(--border);
            color: var(--muted);
        }
    </style>
</head>
<body>
<header>
    <div class="nav-inner">
        <a href="/books" class="brand">📚 Библиотека</a>
        <div class="nav-links">
            <a href="/books" class="btn btn-secondary">Каталог</a>
            <a href="/books/create" class="btn btn-primary">+ Добавить книгу</a>
        </div>
    </div>
</header>

<main class="container">
    <?php foreach ($flashes['success'] ?? [] as $msg): ?>
        <div class="flash flash-success">✓ <?= e($msg) ?></div>
    <?php endforeach; ?>

    <?php foreach ($flashes['error'] ?? [] as $msg): ?>
        <div class="flash flash-error">✕ <?= e($msg) ?></div>
    <?php endforeach; ?>

    <?= $content ?>
</main>
</body>
</html>

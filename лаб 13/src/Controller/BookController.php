<?php
declare(strict_types=1);

namespace App\Controller;

use App\Http\Response;
use App\Repository\BookRepository;
use App\Support\Csrf;
use App\Support\Flash;
use App\Validation\BookValidator;
use App\View\Renderer;

final readonly class BookController
{
    public function __construct(
        private BookRepository $books,
        private Renderer $views,
    ) {}

    public function index(array $query = []): Response
    {
        $authorFilter = trim((string) ($query['author'] ?? ''));
        $items = $this->books->all($authorFilter);

        return Response::html($this->views->render(
            'books/index',
            [
                'books'        => $items,
                'authorFilter' => $authorFilter,
            ]
        ));
    }

    public function show(string $id): Response
    {
        $book = $this->books->find((int) $id);
        if ($book === null) {
            return Response::html($this->views->render('errors/404'), 404);
        }

        return Response::html($this->views->render('books/show', ['book' => $book]));
    }

    public function create(): Response
    {
        return Response::html($this->views->render(
            'books/form',
            [
                'book'   => ['isbn' => '', 'title' => '', 'author' => '', 'copies' => 1],
                'errors' => [],
                'mode'   => 'create',
            ]
        ));
    }

    public function store(array $input): Response
    {
        if (!Csrf::isValid($input['_csrf'] ?? null)) {
            return Response::html($this->views->render('errors/403'), 403);
        }

        [$errors, $data] = BookValidator::validate($input);
        if ($errors !== []) {
            return Response::html($this->views->render(
                'books/form',
                ['book' => $data, 'errors' => $errors, 'mode' => 'create']
            ), 422);
        }

        try {
            $id = $this->books->create($data);
        } catch (\PDOException $e) {
            if ($e->getCode() === '23000') {
                return Response::html($this->views->render(
                    'books/form',
                    [
                        'book'   => $data,
                        'errors' => ['isbn' => 'Книга с таким ISBN уже существует.'],
                        'mode'   => 'create',
                    ]
                ), 422);
            }
            throw $e;
        }

        Flash::success('Книга успешно добавлена в каталог.');
        return Response::redirect('/books/' . $id);
    }

    public function edit(string $id): Response
    {
        $book = $this->books->find((int) $id);
        if ($book === null) {
            return Response::html($this->views->render('errors/404'), 404);
        }

        return Response::html($this->views->render(
            'books/form',
            ['book' => $book, 'errors' => [], 'mode' => 'edit']
        ));
    }

    public function update(string $id, array $input): Response
    {
        $bookId = (int) $id;
        $existing = $this->books->find($bookId);
        if ($existing === null) {
            return Response::html($this->views->render('errors/404'), 404);
        }

        if (!Csrf::isValid($input['_csrf'] ?? null)) {
            return Response::html($this->views->render('errors/403'), 403);
        }

        [$errors, $data] = BookValidator::validate($input);
        if ($errors !== []) {
            $data['id'] = $bookId;
            return Response::html($this->views->render(
                'books/form',
                ['book' => $data, 'errors' => $errors, 'mode' => 'edit']
            ), 422);
        }

        try {
            $this->books->update($bookId, $data);
        } catch (\PDOException $e) {
            if ($e->getCode() === '23000') {
                $data['id'] = $bookId;
                return Response::html($this->views->render(
                    'books/form',
                    [
                        'book'   => $data,
                        'errors' => ['isbn' => 'Другая книга с таким ISBN уже существует.'],
                        'mode'   => 'edit',
                    ]
                ), 422);
            }
            throw $e;
        }

        Flash::success('Данные книги обновлены.');
        return Response::redirect('/books/' . $bookId);
    }

    public function destroy(string $id, array $input): Response
    {
        $bookId = (int) $id;
        $existing = $this->books->find($bookId);
        if ($existing === null) {
            return Response::html($this->views->render('errors/404'), 404);
        }

        if (!Csrf::isValid($input['_csrf'] ?? null)) {
            return Response::html($this->views->render('errors/403'), 403);
        }

        $this->books->delete($bookId);
        Flash::success('Книга удалена из каталога.');
        return Response::redirect('/books');
    }
}

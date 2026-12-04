<?php
declare(strict_types=1);

namespace App\Validation;

final class BookValidator
{
    public static function validate(array $input): array
    {
        $errors = [];

        $isbn      = trim((string) ($input['isbn'] ?? ''));
        $title     = trim((string) ($input['title'] ?? ''));
        $author    = trim((string) ($input['author'] ?? ''));
        $copiesRaw = trim((string) ($input['copies'] ?? ''));

        if ($isbn === '' || mb_strlen($isbn) > 20) {
            $errors['isbn'] = 'Укажите корректный ISBN (от 1 до 20 символов).';
        }

        if ($title === '' || mb_strlen($title) > 180) {
            $errors['title'] = 'Название книги обязательно (до 180 символов).';
        }

        if ($author === '' || mb_strlen($author) > 120) {
            $errors['author'] = 'Укажите автора (от 1 до 120 символов).';
        }

        if ($copiesRaw === '' || filter_var($copiesRaw, FILTER_VALIDATE_INT) === false || (int) $copiesRaw < 0) {
            $errors['copies'] = 'Количество экземпляров должно быть целым числом >= 0.';
        }

        $data = [
            'isbn'   => $isbn,
            'title'  => $title,
            'author' => $author,
            'copies' => $copiesRaw === '' ? '' : (int) $copiesRaw,
        ];

        return [$errors, $data];
    }
}

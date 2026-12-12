<?php

namespace App\Policies;

use App\Models\Book;
use App\Models\User;

class BookPolicy
{
    public function create(User $user): bool
    {
        return $user->can('createBook');
    }

    public function update(User $user, Book $book): bool
    {
        if ($user->can('updateBook')) {
            return true;
        }

        return $user->can('updateOwnBook') && (int) $book->user_id === (int) $user->id;
    }

    public function delete(User $user, Book $book): bool
    {
        return $user->can('deleteBook');
    }
}

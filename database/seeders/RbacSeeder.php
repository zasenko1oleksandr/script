<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $createBook = Permission::findOrCreate('createBook', 'web');
        $updateOwnBook = Permission::findOrCreate('updateOwnBook', 'web');
        $updateBook = Permission::findOrCreate('updateBook', 'web');
        $deleteBook = Permission::findOrCreate('deleteBook', 'web');

        $readerRole = Role::findOrCreate('reader', 'web');
        $readerRole->syncPermissions([
            $createBook,
            $updateOwnBook,
        ]);

        $librarianRole = Role::findOrCreate('librarian', 'web');
        $librarianRole->syncPermissions([
            $createBook,
            $updateOwnBook,
            $updateBook,
        ]);

        $adminRole = Role::findOrCreate('admin', 'web');
        $adminRole->syncPermissions([
            $createBook,
            $updateOwnBook,
            $updateBook,
            $deleteBook,
        ]);

        $reader = User::firstOrCreate(
            ['email' => 'reader.lab9@example.test'],
            [
                'name' => 'Читач Тестовий',
                'password' => Hash::make('password123'),
            ]
        );
        $reader->syncRoles(['reader']);

        $otherReader = User::firstOrCreate(
            ['email' => 'other.reader.lab9@example.test'],
            [
                'name' => 'Інший Читач',
                'password' => Hash::make('password123'),
            ]
        );
        $otherReader->syncRoles(['reader']);

        $librarian = User::firstOrCreate(
            ['email' => 'librarian.lab9@example.test'],
            [
                'name' => 'Бібліотекар Тестовий',
                'password' => Hash::make('password123'),
            ]
        );
        $librarian->syncRoles(['librarian']);

        $admin = User::firstOrCreate(
            ['email' => 'admin.lab9@example.test'],
            [
                'name' => 'Адміністратор Тестовий',
                'password' => Hash::make('password123'),
            ]
        );
        $admin->syncRoles(['admin']);

        $books = Book::orderBy('id')->take(2)->get();
        if ($books->count() >= 1) {
            $books[0]->update(['user_id' => $reader->id]);
        }
        if ($books->count() >= 2) {
            $books[1]->update(['user_id' => $otherReader->id]);
        }
    }
}

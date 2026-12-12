<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Http\Requests\BookRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Queries\BookQuery;
use Illuminate\Support\Facades\Gate;
class BookController extends Controller
{
    public function index(Request $request): View
    {
        $books = BookQuery::getFiltered($request);

        $authors = Author::all();

        return view('books.index', compact('books', 'authors'));
    }

    public function create(): View
    {
        Gate::authorize('create', Book::class);
        $authors = Author::all();
        return view('books.create', compact('authors'));
    }

    public function store(BookRequest $request): RedirectResponse
    {
        Gate::authorize('create', Book::class);
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $book = Book::create($data);
        $book->authors()->sync($request->input('authors', []));
        $book = Book::create($request->safe()->except(['authors']));

        $book->authors()->sync($request->input('authors', []));

        return redirect()->route('books.index');
    }

    public function show(Book $book): View
    {
        return view('books.show', compact('book'));
    }

    public function edit(Book $book): View
    {
        Gate::authorize('update', $book);
        $authors = Author::all();
        return view('books.edit', compact('book', 'authors'));
    }

    public function update(BookRequest $request, Book $book): RedirectResponse
    {
        Gate::authorize('update', $book);
        $book->update($request->safe()->except(['authors']));

        $book->authors()->sync($request->input('authors', []));

        return redirect()->route('books.index');
    }

    public function destroy(Book $book): RedirectResponse
    {
        Gate::authorize('delete', $book);
        $book->delete();
        return redirect()->route('books.index');
    }
}

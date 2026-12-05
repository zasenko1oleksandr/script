@extends('layouts.app')

@section('title', 'Редагувати книгу')

@section('content')
    <div class="container" style="padding: 20px;">
        <h1>Редагувати книгу</h1>

        @if ($errors->any())
            <div style="color: red; margin-bottom: 15px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('books.update', $book->id) }}">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 15px;">
                <label for="title">Назва книги:</label><br>
                <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}" required style="width: 100%; padding: 8px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label for="authors">Автори:</label><br>
                @php
                    $selectedAuthors = old('authors', $book->authors->pluck('author_id')->toArray());
                @endphp
                <select id="authors" name="authors[]" multiple class="form-control" style="width: 100%; padding: 8px; min-height: 100px;">
                    @foreach($authors as $author)
                        <option value="{{ $author->author_id }}"
                            {{ in_array($author->author_id, (array) $selectedAuthors) ? 'selected' : '' }}>
                            {{ $author->name }}
                        </option>
                    @endforeach
                </select>
                <small>Утримуйте Ctrl (Cmd на Mac), щоб обрати або зняти вибір кількох авторів.</small>
            </div>

            <div style="margin-bottom: 15px;">
                <label for="year">Рік видання:</label><br>
                <input type="number" id="year" name="year" value="{{ old('year', $book->year) }}" required style="width: 100%; padding: 8px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label for="pages">Кількість сторінок:</label><br>
                <input type="number" id="pages" name="pages" value="{{ old('pages', $book->pages) }}" required style="width: 100%; padding: 8px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label for="genre">Жанр:</label><br>
                <input type="text" id="genre" name="genre" value="{{ old('genre', $book->genre) }}" required style="width: 100%; padding: 8px;">
            </div>

            <button type="submit" style="padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer;">Оновити</button>
            <a href="{{ route('books.index') }}" style="margin-left: 10px;">Скасувати</a>
        </form>
    </div>
@endsection

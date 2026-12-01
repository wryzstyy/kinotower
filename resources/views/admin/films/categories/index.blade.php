@extends('layouts.admin')

@section('title', 'Жанры фильма')

@section('header', 'Жанры фильма: ' . $film->name)

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('admin.films.categories.create', $film) }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Добавить жанр
        </a>
        <a href="{{ route('admin.films.index') }}" class="btn btn-secondary">К списку фильмов</a>
    </div>

    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th style="width: 80px">ID</th>
                    <th>Жанр</th>
                    <th style="width: 150px">Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>
                            <form action="{{ route('admin.films.categories.destroy', [$film, $category]) }}"
                                  method="POST" onsubmit="return confirm('Удалить жанр у фильма?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">У фильма пока нет жанров.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
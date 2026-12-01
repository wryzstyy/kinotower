@extends('layouts.admin')

@section('title', 'Фильмы')

@section('header', 'Фильмы')

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('admin.films.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Добавить фильм
        </a>
    </div>

    <div class="card-body">
        <form method="GET" action="{{ route('admin.films.index') }}" class="form-row mb-3">
            <div class="col-md-4 mb-2">
                <select name="country_id" class="form-control">
                    <option value="">Все страны</option>
                    @foreach ($countries as $country)
                        <option value="{{ $country->id }}" @selected(request('country_id') == $country->id)>
                            {{ $country->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-2">
                <select name="category_id" class="form-control">
                    <option value="">Все жанры</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-2">
                <button type="submit" class="btn btn-info">Применить</button>
                <a href="{{ route('admin.films.index') }}" class="btn btn-secondary">Сбросить</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Постер</th>
                        <th>Название</th>
                        <th>Страна</th>
                        <th>Жанры</th>
                        <th>Год</th>
                        <th>Мин.</th>
                        <th>Возраст</th>
                        <th>Ссылки</th>
                        <th style="width: 200px">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($films as $film)
                        <tr>
                            <td>{{ $film->id }}</td>
                            <td>
                                @if ($film->link_img)
                                    <img src="{{ $film->link_img }}" alt="{{ $film->name }}" width="60">
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $film->name }}</td>
                            <td>{{ $film->country->name }}</td>
                            <td>{{ $film->categories->pluck('name')->join(', ') ?: '—' }}</td>
                            <td>{{ $film->year_of_issue }}</td>
                            <td>{{ $film->duration }}</td>
                            <td>{{ $film->age }}+</td>
                            <td>
                                <a href="{{ $film->link_video }}" target="_blank">Видео</a>
                                @if ($film->link_kinopoisk)
                                    <br>
                                    <a href="{{ $film->link_kinopoisk }}" target="_blank">Кинопоиск</a>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.films.categories.index', $film) }}" class="btn btn-info btn-sm mb-1">
                                    Жанры
                                </a>

                                <a href="{{ route('admin.films.reviews', $film) }}" class="btn btn-secondary btn-sm mb-1">
                                    Отзывы
                                </a>

                                <a href="{{ route('admin.films.ratings', $film) }}" class="btn btn-primary btn-sm mb-1">
                                    Оценки
                                </a>

                                <a href="{{ route('admin.films.edit', $film) }}" class="btn btn-warning btn-sm mb-1">
                                    Изменить
                                </a>

                                <form action="{{ route('admin.films.destroy', $film) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Удалить фильм?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm mb-1">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">Фильмы не найдены.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-footer">
        {{ $films->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection
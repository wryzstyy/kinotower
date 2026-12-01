@extends('layouts.admin')

@section('title', $film->exists ? 'Изменение фильма' : 'Новый фильм')

@section('header', $film->exists ? 'Изменение фильма' : 'Новый фильм')

@section('content')
<div class="card">
    <form method="POST"
          action="{{ $film->exists ? route('admin.films.update', $film) : route('admin.films.store') }}">
        @csrf
        @if ($film->exists)
            @method('PUT')
        @endif

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-group">
                <label for="name">Название</label>
                <input type="text" name="name" id="name" class="form-control" maxlength="150" required
                       value="{{ old('name', $film->name) }}">
            </div>

            <div class="form-group">
                <label for="country_id">Страна</label>
                <select name="country_id" id="country_id" class="form-control" required>
                    <option value="">Выберите страну</option>
                    @foreach ($countries as $country)
                        <option value="{{ $country->id }}"
                            @selected(old('country_id', $film->country_id) == $country->id)>
                            {{ $country->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="duration">Длительность (мин.)</label>
                <input type="number" name="duration" id="duration" class="form-control"
                       min="1" max="65535" required value="{{ old('duration', $film->duration) }}">
            </div>

            <div class="form-group">
                <label for="year_of_issue">Год выпуска</label>
                <input type="number" name="year_of_issue" id="year_of_issue" class="form-control"
                       min="1901" max="2155" required value="{{ old('year_of_issue', $film->year_of_issue) }}">
            </div>

            <div class="form-group">
                <label for="age">Возрастное ограничение</label>
                <input type="number" name="age" id="age" class="form-control"
                       min="0" max="18" required value="{{ old('age', $film->age) }}">
            </div>

            <div class="form-group">
                <label for="link_img">Ссылка на постер</label>
                <input type="url" name="link_img" id="link_img" class="form-control" maxlength="255"
                       value="{{ old('link_img', $film->link_img) }}">
            </div>

            <div class="form-group">
                <label for="link_kinopoisk">Ссылка на Кинопоиск</label>
                <input type="url" name="link_kinopoisk" id="link_kinopoisk" class="form-control" maxlength="255"
                       value="{{ old('link_kinopoisk', $film->link_kinopoisk) }}">
            </div>

            <div class="form-group">
                <label for="link_video">Ссылка на видео</label>
                <input type="url" name="link_video" id="link_video" class="form-control" maxlength="255" required
                       value="{{ old('link_video', $film->link_video) }}">
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Сохранить</button>
            <a href="{{ route('admin.films.index') }}" class="btn btn-secondary">Отмена</a>
        </div>
    </form>
</div>
@endsection
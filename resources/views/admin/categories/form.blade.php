@extends('layouts.admin')

@section('title', $category->exists ? 'Изменение жанра' : 'Новый жанр')

@section('header', $category->exists ? 'Изменение жанра' : 'Новый жанр')

@section('content')
<div class="card">
    <form method="POST"
          action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if ($category->exists)
            @method('PUT')
        @endif

        <div class="card-body">
            <div class="form-group">
                <label for="name">Название</label>
                <input type="text" name="name" id="name" maxlength="150" required
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $category->name) }}">
                @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="parent_id">Родительский жанр</label>
                <select name="parent_id" id="parent_id"
                        class="form-control @error('parent_id') is-invalid @enderror">
                    <option value="">Без родителя</option>
                    @foreach ($parents as $parent)
                        <option value="{{ $parent->id }}"
                            @selected(old('parent_id', $category->parent_id) == $parent->id)>
                            {{ $parent->name }}
                        </option>
                    @endforeach
                </select>
                @error('parent_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Сохранить</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Отмена</a>
        </div>
    </form>
</div>
@endsection
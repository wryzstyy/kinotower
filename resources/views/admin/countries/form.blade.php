@extends('layouts.admin')

@section('title', $country->exists ? 'Изменение страны' : 'Новая страна')

@section('header', $country->exists ? 'Изменение страны' : 'Новая страна')

@section('content')
<div class="card">
    <form method="POST"
          action="{{ $country->exists ? route('admin.countries.update', $country) : route('admin.countries.store') }}">
        @csrf
        @if ($country->exists)
            @method('PUT')
        @endif

        <div class="card-body">
            <div class="form-group">
                <label for="name">Название</label>
                <input type="text" name="name" id="name" maxlength="50" required
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $country->name) }}">
                @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Сохранить</button>
            <a href="{{ route('admin.countries.index') }}" class="btn btn-secondary">Отмена</a>
        </div>
    </form>
</div>
@endsection
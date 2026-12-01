@extends('layouts.admin')

@section('title', 'Оценки')

@section('header', $film ? 'Оценки фильма: ' . $film->name : 'Все оценки')

@section('content')
<div class="card">
    @if ($film)
        <div class="card-header">
            <a href="{{ route('admin.ratings.index') }}" class="btn btn-primary">Все оценки</a>
            <a href="{{ route('admin.films.index') }}" class="btn btn-secondary">К списку фильмов</a>
            <span class="ml-3">
                Средняя оценка: <b>{{ $average ? number_format($average, 1) : '—' }}</b>
            </span>
        </div>
    @endif

    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Фильм</th>
                    <th>Пользователь</th>
                    <th>Оценка</th>
                    <th>Дата</th>
                    <th style="width: 150px">Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ratings as $rating)
                    <tr>
                        <td>{{ $rating->id }}</td>
                        <td>
                            @if ($rating->film->trashed())
                                {{ $rating->film->name }} (удалён)
                            @else
                                <a href="{{ route('admin.films.ratings', $rating->film) }}">
                                    {{ $rating->film->name }}
                                </a>
                            @endif
                        </td>
                        <td>{{ $rating->user->fio }}</td>
                        <td>{{ $rating->ball }}</td>
                        <td>{{ $rating->created_at?->format('d.m.Y H:i') }}</td>
                        <td>
                            <form action="{{ route('admin.ratings.destroy', $rating) }}" method="POST"
                                  onsubmit="return confirm('Удалить оценку?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Оценок нет.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        {{ $ratings->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection
@extends('layouts.admin')

@section('title', 'Отзывы')

@section('header', $film ? 'Отзывы к фильму: ' . $film->name : 'Все отзывы')

@section('content')
<div class="card">
    @if ($film)
        <div class="card-header">
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-primary">Все отзывы</a>
            <a href="{{ route('admin.films.index') }}" class="btn btn-secondary">К списку фильмов</a>
        </div>
    @endif

    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Фильм</th>
                    <th>Пользователь</th>
                    <th>Отзыв</th>
                    <th>Дата</th>
                    <th>Статус</th>
                    <th style="width: 200px">Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reviews as $review)
                    <tr>
                        <td>{{ $review->id }}</td>
                        <td>
                            @if ($review->film->trashed())
                                {{ $review->film->name }} (удалён)
                            @else
                                <a href="{{ route('admin.films.reviews', $review->film) }}">
                                    {{ $review->film->name }}
                                </a>
                            @endif
                        </td>
                        <td>{{ $review->user->fio }}</td>
                        <td>{{ $review->message }}</td>
                        <td>{{ $review->created_at?->format('d.m.Y H:i') }}</td>
                        <td>
                            @if ($review->is_approved)
                                <span class="badge badge-success">Одобрен</span>
                            @else
                                <span class="badge badge-warning">На проверке</span>
                            @endif
                        </td>
                        <td>
                            @unless ($review->is_approved)
                                <form action="{{ route('admin.reviews.approved', $review) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm">Одобрить</button>
                                </form>
                            @endunless

                            <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST"
                                  class="d-inline" onsubmit="return confirm('Удалить отзыв?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Отзывов нет.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        {{ $reviews->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection
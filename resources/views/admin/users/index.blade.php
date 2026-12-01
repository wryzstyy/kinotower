@extends('layouts.admin')

@section('title', 'Пользователи')

@section('header', 'Пользователи')

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('admin.users.index') }}"
           class="btn {{ $status === 'active' ? 'btn-primary' : 'btn-outline-primary' }}">
            Активные
        </a>
        <a href="{{ route('admin.users.index', ['status' => 'deleted']) }}"
           class="btn {{ $status === 'deleted' ? 'btn-primary' : 'btn-outline-primary' }}">
            Удалённые
        </a>
        <a href="{{ route('admin.users.index', ['status' => 'all']) }}"
           class="btn {{ $status === 'all' ? 'btn-primary' : 'btn-outline-primary' }}">
            Все
        </a>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ФИО</th>
                    <th>Дата рождения</th>
                    <th>Пол</th>
                    <th>Email</th>
                    <th>Зарегистрирован</th>
                    <th>Удалён</th>
                    <th style="width: 160px">Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="{{ $user->trashed() ? 'table-secondary' : '' }}">
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->fio }}</td>
                        <td>{{ $user->birthday?->format('d.m.Y') ?? '—' }}</td>
                        <td>{{ $user->gender->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->created_at?->format('d.m.Y H:i') }}</td>
                        <td>{{ $user->deleted_at?->format('d.m.Y H:i') ?? '—' }}</td>
                        <td>
                            @if ($user->trashed())
                                <form action="{{ route('admin.users.restore', $user) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm">Восстановить</button>
                                </form>
                            @else
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                      onsubmit="return confirm('Удалить пользователя?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Пользователи не найдены.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        {{ $users->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection
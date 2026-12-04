@extends('layouts.app')

@section('title', 'Личный кабинет')

@section('content')
<h2>Личный кабинет</h2>
<p>Добро пожаловать, {{ $user->fio }}!</p>

<h3 class="mt-4">Мои заявки</h3>

@if($applications->isEmpty())
    <p>У вас пока нет заявок.</p>
@else
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Помещение</th>
                <th>Время начала</th>
                <th>Оплата</th>
                <th>Статус</th>
                <th>Отзыв</th>
            </tr>
        </thead>
        <tbody>
            @foreach($applications as $app)
                <tr>
                    <td>{{ $app->room->title }} ({{ $app->room->type }})</td>
                    <td>{{ $app->start_time }}</td>
                    <td>{{ $app->payment_method }}</td>
                    <td>{{ $app->status }}</td>
                    <td>
                        @if($app->review)
                            <span class="badge bg-success">Оставлен</span>
                        @else
                            <form method="POST" action="{{ route('reviews.store', $app) }}" class="d-flex gap-2">
                                @csrf
                                <input type="number" name="rating" min="1" max="5" value="5" class="form-control form-control-sm" style="width:80px" required>
                                <input type="text" name="text" class="form-control form-control-sm" placeholder="Текст отзыва" required>
                                <button type="submit" class="btn btn-sm btn-primary">Отправить</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

<a href="{{ route('applications.create') }}" class="btn btn-primary mt-3">Подать новую заявку</a>
@endsection
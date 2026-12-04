@extends('layouts.app')

@section('title', 'Оформление заявки')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Оформление заявки на бронирование</div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('applications.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Помещение</label>
                        <select name="room_id" class="form-select" required>
                            <option value="">-- Выберите помещение --</option>
                            @foreach($rooms as $room)
                                <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                    {{ $room->title }} ({{ $room->type }}, вмещает {{ $room->capacity }} чел.)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Дата и время начала конференции</label>
                        <input type="datetime-local" name="start_time" class="form-control" value="{{ old('start_time') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Способ оплаты</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="">-- Выберите способ --</option>
                            <option value="Банковская карта">Банковская карта</option>
                            <option value="Онлайн-платёж">Онлайн-платёж</option>
                            <option value="Счёт по реквизитам">Счёт по реквизитам</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Отправить заявку</button>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Отмена</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
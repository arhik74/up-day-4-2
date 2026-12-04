<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Room;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function create()
    {
        $rooms = Room::all();
        return view('applications.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id'        => 'required|exists:rooms,id',
            'start_time'     => 'required|date|after_or_equal:now',
            'payment_method' => 'required|in:Банковская карта,Онлайн-платёж,Счёт по реквизитам',
        ], [
            'start_time.after_or_equal' => 'Дата и время не могут быть в прошлом.',
        ]);

        Application::create([
            'user_id'        => $request->user()->id,
            'room_id'        => $data['room_id'],
            'start_time'     => $data['start_time'],
            'payment_method' => $data['payment_method'],
            'status'         => 'Новая',
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Заявка отправлена на согласование администратору.');
    }
}
@extends('layouts.app')

@section('title', 'Сторінка не знайдена')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md text-center">
        <h1 class="text-2xl font-bold text-red-600 mb-4">404: Сторінка не знайдена</h1>
        <p class="text-gray-700 mb-4">
            {{ $exception->getMessage() ?: 'За вказаним посиланням нічого не знайдено.' }}
        </p>
        <a href="{{ url('/') }}" class="text-blue-600 hover:underline">
            Повернутися на створення шорт лінки
        </a>
    </div>
@endsection

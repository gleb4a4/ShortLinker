@extends('layouts.app')

@section('title', 'Занадто багато запитів')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md text-center">
        <h1 class="text-2xl font-bold text-yellow-600 mb-4">429: Занадто багато запитів</h1>
        <p class="text-gray-700 mb-4">
            {{ $exception->getMessage() ?: 'Ви надіслали забагато запитів. Будь ласка, спробуйте пізніше.' }}
        </p>
        <a href="{{ url('/') }}" class="text-blue-600 hover:underline">
            Повернутися на головну
        </a>
    </div>
@endsection

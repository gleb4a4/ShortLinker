@extends('layouts.app')

@section('title', 'Статистика посилання')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-6 text-center">Статистика посилання</h1>

        <div id="stats" class="hidden">
            <div class="mb-4">
                <p class="text-sm text-gray-600">Оригінальне посилання:</p>
                <a id="originalUrl" href="#" target="_blank" class="text-blue-600 hover:underline break-all"></a>
            </div>
            <div class="mb-4">
                <p class="text-sm text-gray-600">Коротке посилання:</p>
                <a id="shortUrl" href="#" target="_blank" class="text-blue-600 hover:underline break-all"></a>
            </div>
            <div class="mb-4">
                <p class="text-sm text-gray-600">Кількість переходів:</p>
                <span id="clickCount" class="font-medium"></span>
            </div>
            <div class="mb-4">
                <p class="text-sm text-gray-600">Час життя:</p>
                <span id="expiresAt" class="font-medium"></span>
            </div>
            <div>
                <p class="text-sm text-gray-600">Створено:</p>
                <span id="createdAt" class="font-medium"></span>
            </div>
        </div>

        <div id="loading" class="text-gray-500">Завантаження статистики...</div>
        <div id="error" class="mt-4 text-red-600 hidden"></div>
    </div>

    <script>
        const code = "{{ $code }}";

        fetch(`/api/stats/${code}`)
            .then(response => {
                if (!response.ok) {
                    if (response.status === 404) {
                        throw new Error('Посилання не знайдено.');
                    }
                    if (response.status === 410) {
                        throw new Error('Термін дії посилання минув.');
                    }
                    throw new Error('Помилка сервера');
                }
                return response.json();
            })
            .then(data => {
                const { original_url, short_url, click_count, expires_at, created_at } = data.data;
                console.log(data);
                document.getElementById('originalUrl').href = original_url;
                document.getElementById('originalUrl').textContent = original_url;

                document.getElementById('shortUrl').href = short_url;
                document.getElementById('shortUrl').textContent = short_url;

                document.getElementById('clickCount').textContent = click_count;

                document.getElementById('expiresAt').textContent = new Date(expires_at).toLocaleString('ru-RU') || 'Не встановлено';

                document.getElementById('createdAt').textContent = new Date(created_at).toLocaleString('ru-RU');

                document.getElementById('stats').classList.remove('hidden');
                document.getElementById('loading').style.display = 'none';
            })
            .catch(err => {
                document.getElementById('error').textContent = err.message;
                document.getElementById('error').classList.remove('hidden');
                document.getElementById('loading').style.display = 'none';
            });
    </script>
@endsection

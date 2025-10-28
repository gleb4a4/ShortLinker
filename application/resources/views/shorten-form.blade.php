@extends('layouts.app')

@section('title', 'Скорочувач URL')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-6 text-center">Скорочувач URL</h1>

        <form id="shortenForm" class="space-y-4">
            <div>
                <label for="url" class="block text-sm font-medium text-gray-700 mb-1">Повна URL-адреса</label>
                <input
                    type="url"
                    id="url"
                    name="url"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                    placeholder="https://example.com  "
                >
                <div id="url-error" class="text-red-600 text-sm mt-1 hidden"></div>
            </div>

            <div>
                <label for="expires_at" class="block text-sm font-medium text-gray-700 mb-1">Час життя (необов'язково)</label>
                <input
                    type="datetime-local"
                    id="expires_at"
                    name="expires_at"
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                >
                <div id="expires_at-error" class="text-red-600 text-sm mt-1 hidden"></div>
            </div>

            <button
                id="submitButton"
                type="submit"
                class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center"
            >
                <span id="buttonText">Скоротити</span>
            </button>
        </form>

        <div id="message" class="mt-4 p-3 rounded-md hidden"></div>

        <div id="result" class="mt-6 p-4 bg-green-50 border border-green-200 rounded-md hidden">
            <h3 class="font-medium text-green-800 mb-2">Ваше скорочене посилання:</h3>
            <a id="shortUrl" href="#" target="_blank" class="text-blue-600 hover:underline break-all text-lg font-medium"></a>
            <div class="mt-3">
                <a id="statsUrl" href="#" target="_blank" class="inline-flex items-center text-blue-600 hover:underline">
                    Переглянути статистику
                </a>
            </div>
        </div>
    </div>

    <script>
        const UI = {
            form: document.getElementById('shortenForm'),
            submitButton: document.getElementById('submitButton'),
            messageDiv: document.getElementById('message'),
            resultDiv: document.getElementById('result'),
            shortUrl: document.getElementById('shortUrl'),
            statsUrl: document.getElementById('statsUrl')
        };

        let rateLimitTimer = null;

        function clearErrors() {
            document.querySelectorAll('.text-red-600.text-sm').forEach(el => {
                el.textContent = '';
                el.classList.add('hidden');
            });
        }

        function showError(field, message) {
            const errorElement = document.getElementById(`${field}-error`);
            if (errorElement) {
                errorElement.textContent = message;
                errorElement.classList.remove('hidden');
            }
        }

        function showMessage(text, type = 'error') {
            const styles = {
                error: 'bg-red-100 text-red-700 border-red-300',
                warning: 'bg-yellow-100 text-yellow-700 border-yellow-300',
                success: 'bg-green-100 text-green-700 border-green-300'
            };

            UI.messageDiv.textContent = text;
            UI.messageDiv.className = `mt-4 p-3 border rounded-md ${styles[type] || styles.error}`;
            UI.messageDiv.classList.remove('hidden');
        }

        function hideMessage() {
            UI.messageDiv.classList.add('hidden');
            UI.messageDiv.textContent = '';
        }

        function setLoading(isLoading) {
            if (isLoading) {
                UI.submitButton.textContent = 'Зачекайте...';
                UI.submitButton.disabled = true;
                UI.submitButton.classList.add('opacity-50', 'cursor-not-allowed');
            } else {
                UI.submitButton.textContent = 'Скоротити';
                UI.submitButton.disabled = false;
                UI.submitButton.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }

        function disableSubmit(remainingSeconds) {
            UI.submitButton.disabled = true;
            UI.submitButton.classList.add('opacity-50', 'cursor-not-allowed');

            const updateTimer = () => {
                if (remainingSeconds > 0) {
                    const minutes = Math.floor(remainingSeconds / 60);
                    const seconds = remainingSeconds % 60;
                    UI.submitButton.textContent = `Зачекайте ${minutes}:${seconds.toString().padStart(2, '0')}`;
                    remainingSeconds--;
                    rateLimitTimer = setTimeout(updateTimer, 1000);
                } else {
                    enableSubmit();
                }
            };

            updateTimer();
        }

        function enableSubmit() {
            if (rateLimitTimer) {
                clearTimeout(rateLimitTimer);
                rateLimitTimer = null;
            }
            UI.submitButton.disabled = false;
            UI.submitButton.classList.remove('opacity-50', 'cursor-not-allowed');
            UI.submitButton.textContent = 'Скоротити';
            hideMessage();
        }

        function handleRateLimit() {
            showMessage('Занадто багато спроб. Будь ласка, зачекайте 1 хвилину перед наступним запитом.', 'warning');
            disableSubmit(60);
        }

        function handleValidationErrors(errors) {
            Object.entries(errors).forEach(([field, messages]) => {
                showError(field, messages[0]);
            });
        }

        function showResult(shortUrl, statsUrl) {
            UI.shortUrl.href = shortUrl;
            UI.shortUrl.textContent = shortUrl;
            UI.statsUrl.href = statsUrl;
            UI.resultDiv.classList.remove('hidden');
        }

        function hideResult() {
            UI.resultDiv.classList.add('hidden');
        }

        async function submitForm(formData) {
            const url = formData.get('url');
            const expiresAt = formData.get('expires_at');

            const payload = { url };
            if (expiresAt) {
                payload.expires_at = new Date(expiresAt).toISOString().slice(0, 19).replace('T', ' ');
            }

            const response = await fetch('/api/shorten/create', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(payload)
            });

            const data = await response.json();

            if (!response.ok) {
                if (response.status === 429) {
                    handleRateLimit();
                    return;
                }

                if (data.errors) {
                    handleValidationErrors(data.errors);
                } else {
                    showMessage(data.message || `Помилка: HTTP ${response.status}`);
                }

                setLoading(false);
                hideResult();
                return;
            }

            setLoading(false);

            const { short_url, stats_url } = data.data;
            showResult(short_url, stats_url);
            hideMessage();
        }

        UI.form.addEventListener('submit', async function(e) {
            e.preventDefault();

            hideMessage();
            clearErrors();
            setLoading(true);

            try {
                const formData = new FormData(this);
                await submitForm(formData);
            } catch (err) {
                setLoading(false);
                hideResult();
                showMessage('Сталася помилка мережі або інша неочікувана помилка.');
            }
        });
    </script>
@endsection

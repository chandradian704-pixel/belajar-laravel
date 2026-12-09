<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login SIM-Surat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-gray-100 px-4">

    <div class="w-full max-w-md rounded-lg border border-gray-200 bg-white p-8 shadow-sm">

        <h1 class="mb-6 text-center text-2xl font-bold text-gray-800">
            Login SIM-Surat
        </h1>

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <div class="mb-4">
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none"
                >
            </div>

            @error('email')
                <p class="mb-4 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <div class="mb-4">
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none"
                >
            </div>

            @error('password')
                <p class="mb-4 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <button
                type="submit"
                class="w-full rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700"
            >
                Masuk
            </button>
        </form>

    </div>

</body>
</html>

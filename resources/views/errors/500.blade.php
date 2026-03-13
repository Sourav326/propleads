<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 - Server Error</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">
    <div class="text-center">
        <div class="text-9xl font-black text-red-200 mb-4">500</div>
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Server Error</h1>
        <p class="text-gray-500 mb-8">Something went wrong on our end. Please try again later.</p>
        <a href="{{ url('/dashboard') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white font-medium rounded-xl hover:bg-indigo-700 transition">
            Return to Dashboard
        </a>
    </div>
</body>
</html>
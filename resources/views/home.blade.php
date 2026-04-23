@vite(['resources/css/app.css', 'resources/js/app.js'])

<!DOCTYPE html>
<html lang="en" data-theme="lofi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chirper - Syafida</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/daisyui@4.4.20/dist/full.min.js"></script>
</head>
<body class="h-screen flex flex-col bg-gradient-to-b from-slate-100 to-white overflow-hidden">

    <!-- Navbar (10% tinggi) -->
    <nav class="navbar bg-blue-600 text-white p-4 shadow-md flex-shrink-0">
        <div class="container mx-auto flex justify-between">
            <h1 class="text-xl font-bold">🌍 Chirper</h1>
            <div class="space-x-4 text-sm">
                <a href="#" class="hover:underline">Home</a>
                <a href="#" class="hover:underline">Chirps</a>
            </div>
        </div>
    </nav>

    <!-- Main Content (70% tinggi - CENTER) -->
    <main class="flex-grow flex items-center justify-center px-4 py-8">
        <div class="text-center max-w-lg mx-auto space-y-4">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-800 leading-tight">
                Welcome<br>
                <span class="text-blue-600 block">to Chirper</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-600 leading-relaxed">
                Simple platform to share your <strong>short chirps</strong> 
                with friends.
            </p>
        </div>
    </main>

    <!-- Footer NIM (20% tinggi - BOTTOM) -->
    <footer class="bg-gray-800 text-white py-6 px-4 flex-shrink-0">
        <div class="container mx-auto text-center">
            <p class="text-base font-semibold">
                🦋 Made by <strong>Syahfida</strong><br>
                NIM: [230170131] - Laravel 2026
            </p>
        </div>
    </footer>

</body>
</html>
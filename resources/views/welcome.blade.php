<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zomerkamp Foto's</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen">
    
    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-sm shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}">
                        <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Zomerkampfotos.nl</h1>
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-6">
                    <a href="#fotos" class="text-gray-700 hover:text-blue-600 font-medium transition">Foto's Bekijken</a>
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg hover:from-blue-700 hover:to-blue-800 transition shadow-sm">
                        Admin Login
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="py-16 lg:py-24">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <div class="inline-block mb-6">
                    <span class="px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-sm font-semibold">
                        Zomer 2026
                    </span>
                </div>
                <h2 class="text-4xl md:text-6xl font-bold text-gray-900 mb-6">
                    Bekijk de Foto's van<br/>
                    <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Jouw Kamp</span>
                </h2>
                <p class="text-xl text-gray-600 mb-12 max-w-3xl mx-auto">
                    Hieronder vind je de foto's van de zomerkampen. Klik op de week waarvan jij de foto's wil bekijken en vul het wachtwoord in dat je op jouw persoonlijke pagina kan vinden, of op het visitekaartje staat dat je bij aankomst van ons hebt meegekregen.
                </p>
            </div>
        </div>
    </section>

    <!-- Week Selection Grid -->
    <section id="fotos" class="pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Kampweek 1 -->
                <a href="{{ route('week.login', '1') }}" class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-blue-400">
                    <div class="relative h-48 bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center overflow-hidden">
                        <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-all"></div>
                        <div class="text-white text-7xl font-bold transform group-hover:scale-110 transition-transform">1</div>
                    </div>
                    <div class="p-6">
                        <h4 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition">Kampweek 1</h4>
                        <p class="text-gray-600 mb-3">Eerste zomerweek</p>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500">4 - 11 juli</span>
                            <span class="text-blue-600 font-semibold group-hover:translate-x-1 transition-transform">Bekijk →</span>
                        </div>
                    </div>
                </a>

                <!-- Kampweek 2 -->
                <a href="{{ route('week.login', '2') }}" class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-purple-400">
                    <div class="relative h-48 bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center overflow-hidden">
                        <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-all"></div>
                        <div class="text-white text-7xl font-bold transform group-hover:scale-110 transition-transform">2</div>
                    </div>
                    <div class="p-6">
                        <h4 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-purple-600 transition">Kampweek 2</h4>
                        <p class="text-gray-600 mb-3">Tweede zomerweek</p>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500">11 - 18 juli</span>
                            <span class="text-purple-600 font-semibold group-hover:translate-x-1 transition-transform">Bekijk →</span>
                        </div>
                    </div>
                </a>

                <!-- Kampweek 3 -->
                <a href="{{ route('week.login', '3') }}" class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-pink-400">
                    <div class="relative h-48 bg-gradient-to-br from-pink-400 to-pink-600 flex items-center justify-center overflow-hidden">
                        <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-all"></div>
                        <div class="text-white text-7xl font-bold transform group-hover:scale-110 transition-transform">3</div>
                    </div>
                    <div class="p-6">
                        <h4 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-pink-600 transition">Kampweek 3</h4>
                        <p class="text-gray-600 mb-3">Derde zomerweek</p>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500">18 - 25 juli</span>
                            <span class="text-pink-600 font-semibold group-hover:translate-x-1 transition-transform">Bekijk →</span>
                        </div>
                    </div>
                </a>

                <!-- Kampweek 4 -->
                <a href="{{ route('week.login', '4') }}" class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-orange-400">
                    <div class="relative h-48 bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center overflow-hidden">
                        <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-all"></div>
                        <div class="text-white text-7xl font-bold transform group-hover:scale-110 transition-transform">4</div>
                    </div>
                    <div class="p-6">
                        <h4 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-orange-600 transition">Kampweek 4</h4>
                        <p class="text-gray-600 mb-3">Vierde zomerweek</p>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500">25 jul - 1 aug</span>
                            <span class="text-orange-600 font-semibold group-hover:translate-x-1 transition-transform">Bekijk →</span>
                        </div>
                    </div>
                </a>

                <!-- Kampweek 5 -->
                <a href="{{ route('week.login', '5') }}" class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-teal-400">
                    <div class="relative h-48 bg-gradient-to-br from-teal-400 to-teal-600 flex items-center justify-center overflow-hidden">
                        <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-all"></div>
                        <div class="text-white text-7xl font-bold transform group-hover:scale-110 transition-transform">5</div>
                    </div>
                    <div class="p-6">
                        <h4 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-teal-600 transition">Kampweek 5</h4>
                        <p class="text-gray-600 mb-3">Vijfde zomerweek</p>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500">1 - 8 augustus</span>
                            <span class="text-teal-600 font-semibold group-hover:translate-x-1 transition-transform">Bekijk →</span>
                        </div>
                    </div>
                </a>

                <!-- Kampweek 6 -->
                <a href="{{ route('week.login', '6') }}" class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-indigo-400">
                    <div class="relative h-48 bg-gradient-to-br from-indigo-400 to-indigo-600 flex items-center justify-center overflow-hidden">
                        <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-all"></div>
                        <div class="text-white text-7xl font-bold transform group-hover:scale-110 transition-transform">6</div>
                    </div>
                    <div class="p-6">
                        <h4 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-indigo-600 transition">Kampweek 6</h4>
                        <p class="text-gray-600 mb-3">Zesde zomerweek</p>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500">8 - 15 augustus</span>
                            <span class="text-indigo-600 font-semibold group-hover:translate-x-1 transition-transform">Bekijk →</span>
                        </div>
                    </div>
                </a>

                <!-- Kampweek 7 -->
                <a href="{{ route('week.login', '7') }}" class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-cyan-400">
                    <div class="relative h-48 bg-gradient-to-br from-cyan-400 to-cyan-600 flex items-center justify-center overflow-hidden">
                        <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-all"></div>
                        <div class="text-white text-7xl font-bold transform group-hover:scale-110 transition-transform">7</div>
                    </div>
                    <div class="p-6">
                        <h4 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-cyan-600 transition">Kampweek 7</h4>
                        <p class="text-gray-600 mb-3">Zevende zomerweek</p>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500">15 - 22 augustus</span>
                            <span class="text-cyan-600 font-semibold group-hover:translate-x-1 transition-transform">Bekijk →</span>
                        </div>
                    </div>
                </a>

                <!-- Kampweek 8 -->
                <a href="{{ route('week.login', '8') }}" class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-rose-400">
                    <div class="relative h-48 bg-gradient-to-br from-rose-400 to-rose-600 flex items-center justify-center overflow-hidden">
                        <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-all"></div>
                        <div class="text-white text-7xl font-bold transform group-hover:scale-110 transition-transform">8</div>
                    </div>
                    <div class="p-6">
                        <h4 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-rose-600 transition">Kampweek 8</h4>
                        <p class="text-gray-600 mb-3">Achtste zomerweek</p>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500">22 - 29 augustus</span>
                            <span class="text-rose-600 font-semibold group-hover:translate-x-1 transition-transform">Bekijk →</span>
                        </div>
                    </div>
                </a>

                <!-- Meikampen -->
                <a href="{{ route('week.login', 'meikampen') }}" class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-green-400">
                    <div class="relative h-48 bg-gradient-to-br from-green-400 to-emerald-500 flex items-center justify-center overflow-hidden">
                        <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-all"></div>
                        <div class="text-white text-6xl transform group-hover:scale-110 transition-transform">🌷</div>
                    </div>
                    <div class="p-6">
                        <h4 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-green-600 transition">Meikampen</h4>
                        <p class="text-gray-600 mb-3">Voorjaarskamp</p>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500">27 apr - 1 mei</span>
                            <span class="text-green-600 font-semibold group-hover:translate-x-1 transition-transform">Bekijk →</span>
                        </div>
                    </div>
                </a>
                
                <!-- Herfstkampen -->
                <a href="{{ route('week.login', 'herfstkampen') }}" class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-amber-400">
                    <div class="relative h-48 bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center overflow-hidden">
                        <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-all"></div>
                        <div class="text-white text-6xl transform group-hover:scale-110 transition-transform">🍂</div>
                    </div>
                    <div class="p-6">
                        <h4 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-amber-600 transition">Herfstkampen</h4>
                        <p class="text-gray-600 mb-3">Najaarskamp</p>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500">12 - 16 oktober</span>
                            <span class="text-amber-600 font-semibold group-hover:translate-x-1 transition-transform">Bekijk →</span>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Info Section -->
    <section class="py-16 bg-white/50 backdrop-blur-sm">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h3 class="text-3xl font-bold text-gray-900 mb-4">Hoe werkt het?</h3>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-3xl">1️⃣</span>
                    </div>
                    <h4 class="font-bold text-lg mb-2">Kies je week</h4>
                    <p class="text-gray-600">Selecteer de week waarin je op kamp was</p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-3xl">🔐</span>
                    </div>
                    <h4 class="font-bold text-lg mb-2">Log in</h4>
                    <p class="text-gray-600">Vul het wachtwoord in van je visitekaartje</p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-3xl">📸</span>
                    </div>
                    <h4 class="font-bold text-lg mb-2">Bekijk foto's</h4>
                    <p class="text-gray-600">Zie alle foto's van jouw kamp</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-12 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h4 class="text-white text-lg font-bold mb-4">Zomerkampfotos.nl</h4>
            <p class="text-gray-400 mb-4">Tweehek Jeugdvakanties</p>
            <div class="text-sm text-gray-500">
                <p>&copy; 2026 Alle rechten voorbehouden</p>
            </div>
        </div>
    </footer>

</body>
</html>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kampweek 1 - Kampen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen">
    
    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-sm shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="/" class="flex items-center">
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Zomerkampfotos.nl</h1>
                </a>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600">Kampweek 1</span>
                    <a href="/" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                        Uitloggen
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Header Section -->
    <section class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-4">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl shadow-lg mb-4">
                    <span class="text-white text-4xl font-bold">1</span>
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-3">
                    Kampweek 1
                </h2>
                <p class="text-xl text-gray-600 mb-2">4 t/m 11 juli 2026</p>
                <p class="text-gray-500">Selecteer een kamp om de foto's te bekijken</p>
            </div>
        </div>
    </section>

    <!-- Camps Grid -->
    <section class="pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Algemeen Kamp (Featured) -->
            <div class="mb-12">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Algemene Activiteiten</h3>
                <a href="/week/1/kamp/algemeen" class="block group">
                    <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-purple-400">
                        <div class="md:flex">
                            <!-- Image/Preview Section -->
                            <div class="md:w-2/5 relative h-64 md:h-auto bg-gradient-to-br from-purple-400 via-pink-400 to-purple-600 flex items-center justify-center">
                                <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-all"></div>
                                <div class="text-white text-7xl transform group-hover:scale-110 transition-transform">🎉</div>
                                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-4 py-2 rounded-full">
                                    <span class="text-sm font-bold text-purple-600">156 foto's</span>
                                </div>
                            </div>
                            <!-- Content Section -->
                            <div class="md:w-3/5 p-8">
                                <h4 class="text-3xl font-bold text-gray-900 mb-3 group-hover:text-purple-600 transition">
                                    Algemeen Kamp
                                </h4>
                                <p class="text-gray-600 mb-6 text-lg">
                                    Foto's van gezamenlijke activiteiten, kampvuur avonden, opening, sluiting en alle momenten waar de hele groep samen was.
                                </p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-4 text-sm text-gray-500">
                                        <span>📅 Hele week</span>
                                        <span>👥 Alle kampers</span>
                                    </div>
                                    <span class="text-purple-600 font-semibold group-hover:translate-x-2 transition-transform inline-flex items-center">
                                        Bekijk foto's 
                                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Individual Camps -->
            <div>
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Individuele Kampen</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    
                    <!-- Kamp A -->
                    <a href="/week/1/kamp/a" class="group">
                        <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-blue-400">
                            <div class="relative h-56 bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                                <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-all"></div>
                                <div class="text-white text-6xl font-bold transform group-hover:scale-110 transition-transform">A</div>
                                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full">
                                    <span class="text-sm font-bold text-blue-600">84 foto's</span>
                                </div>
                            </div>
                            <div class="p-6">
                                <h4 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition">Kamp A</h4>
                                <p class="text-gray-600 mb-4">Bekijk alle foto's van Kamp A</p>
                                <span class="text-blue-600 font-semibold group-hover:translate-x-1 transition-transform inline-block">
                                    Bekijk →
                                </span>
                            </div>
                        </div>
                    </a>

                    <!-- Kamp B -->
                    <a href="/week/1/kamp/b" class="group">
                        <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-green-400">
                            <div class="relative h-56 bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center">
                                <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-all"></div>
                                <div class="text-white text-6xl font-bold transform group-hover:scale-110 transition-transform">B</div>
                                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full">
                                    <span class="text-sm font-bold text-green-600">92 foto's</span>
                                </div>
                            </div>
                            <div class="p-6">
                                <h4 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-green-600 transition">Kamp B</h4>
                                <p class="text-gray-600 mb-4">Bekijk alle foto's van Kamp B</p>
                                <span class="text-green-600 font-semibold group-hover:translate-x-1 transition-transform inline-block">
                                    Bekijk →
                                </span>
                            </div>
                        </div>
                    </a>

                    <!-- Kamp C -->
                    <a href="/week/1/kamp/c" class="group">
                        <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-purple-400">
                            <div class="relative h-56 bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center">
                                <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-all"></div>
                                <div class="text-white text-6xl font-bold transform group-hover:scale-110 transition-transform">C</div>
                                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full">
                                    <span class="text-sm font-bold text-purple-600">78 foto's</span>
                                </div>
                            </div>
                            <div class="p-6">
                                <h4 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-purple-600 transition">Kamp C</h4>
                                <p class="text-gray-600 mb-4">Bekijk alle foto's van Kamp C</p>
                                <span class="text-purple-600 font-semibold group-hover:translate-x-1 transition-transform inline-block">
                                    Bekijk →
                                </span>
                            </div>
                        </div>
                    </a>

                    <!-- Kamp D -->
                    <a href="/week/1/kamp/d" class="group">
                        <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-orange-400">
                            <div class="relative h-56 bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center">
                                <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-all"></div>
                                <div class="text-white text-6xl font-bold transform group-hover:scale-110 transition-transform">D</div>
                                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full">
                                    <span class="text-sm font-bold text-orange-600">88 foto's</span>
                                </div>
                            </div>
                            <div class="p-6">
                                <h4 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-orange-600 transition">Kamp D</h4>
                                <p class="text-gray-600 mb-4">Bekijk alle foto's van Kamp D</p>
                                <span class="text-orange-600 font-semibold group-hover:translate-x-1 transition-transform inline-block">
                                    Bekijk →
                                </span>
                            </div>
                        </div>
                    </a>

                    <!-- Kamp E -->
                    <a href="/week/1/kamp/e" class="group">
                        <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-pink-400">
                            <div class="relative h-56 bg-gradient-to-br from-pink-400 to-pink-600 flex items-center justify-center">
                                <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-all"></div>
                                <div class="text-white text-6xl font-bold transform group-hover:scale-110 transition-transform">E</div>
                                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full">
                                    <span class="text-sm font-bold text-pink-600">95 foto's</span>
                                </div>
                            </div>
                            <div class="p-6">
                                <h4 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-pink-600 transition">Kamp E</h4>
                                <p class="text-gray-600 mb-4">Bekijk alle foto's van Kamp E</p>
                                <span class="text-pink-600 font-semibold group-hover:translate-x-1 transition-transform inline-block">
                                    Bekijk →
                                </span>
                            </div>
                        </div>
                    </a>

                    <!-- Kamp F -->
                    <a href="/week/1/kamp/f" class="group">
                        <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-teal-400">
                            <div class="relative h-56 bg-gradient-to-br from-teal-400 to-teal-600 flex items-center justify-center">
                                <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-all"></div>
                                <div class="text-white text-6xl font-bold transform group-hover:scale-110 transition-transform">F</div>
                                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full">
                                    <span class="text-sm font-bold text-teal-600">81 foto's</span>
                                </div>
                            </div>
                            <div class="p-6">
                                <h4 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-teal-600 transition">Kamp F</h4>
                                <p class="text-gray-600 mb-4">Bekijk alle foto's van Kamp F</p>
                                <span class="text-teal-600 font-semibold group-hover:translate-x-1 transition-transform inline-block">
                                    Bekijk →
                                </span>
                            </div>
                        </div>
                    </a>

                    <!-- Kamp G -->
                    <a href="/week/1/kamp/g" class="group">
                        <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-indigo-400">
                            <div class="relative h-56 bg-gradient-to-br from-indigo-400 to-indigo-600 flex items-center justify-center">
                                <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-all"></div>
                                <div class="text-white text-6xl font-bold transform group-hover:scale-110 transition-transform">G</div>
                                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full">
                                    <span class="text-sm font-bold text-indigo-600">76 foto's</span>
                                </div>
                            </div>
                            <div class="p-6">
                                <h4 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-indigo-600 transition">Kamp G</h4>
                                <p class="text-gray-600 mb-4">Bekijk alle foto's van Kamp G</p>
                                <span class="text-indigo-600 font-semibold group-hover:translate-x-1 transition-transform inline-block">
                                    Bekijk →
                                </span>
                            </div>
                        </div>
                    </a>

                    <!-- Kamp H -->
                    <a href="/week/1/kamp/h" class="group">
                        <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-cyan-400">
                            <div class="relative h-56 bg-gradient-to-br from-cyan-400 to-cyan-600 flex items-center justify-center">
                                <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-all"></div>
                                <div class="text-white text-6xl font-bold transform group-hover:scale-110 transition-transform">H</div>
                                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full">
                                    <span class="text-sm font-bold text-cyan-600">89 foto's</span>
                                </div>
                            </div>
                            <div class="p-6">
                                <h4 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-cyan-600 transition">Kamp H</h4>
                                <p class="text-gray-600 mb-4">Bekijk alle foto's van Kamp H</p>
                                <span class="text-cyan-600 font-semibold group-hover:translate-x-1 transition-transform inline-block">
                                    Bekijk →
                                </span>
                            </div>
                        </div>
                    </a>

                    <!-- Kamp I -->
                    <a href="/week/1/kamp/i" class="group">
                        <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-rose-400">
                            <div class="relative h-56 bg-gradient-to-br from-rose-400 to-rose-600 flex items-center justify-center">
                                <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-all"></div>
                                <div class="text-white text-6xl font-bold transform group-hover:scale-110 transition-transform">I</div>
                                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full">
                                    <span class="text-sm font-bold text-rose-600">93 foto's</span>
                                </div>
                            </div>
                            <div class="p-6">
                                <h4 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-rose-600 transition">Kamp I</h4>
                                <p class="text-gray-600 mb-4">Bekijk alle foto's van Kamp I</p>
                                <span class="text-rose-600 font-semibold group-hover:translate-x-1 transition-transform inline-block">
                                    Bekijk →
                                </span>
                            </div>
                        </div>
                    </a>

                    <!-- Kamp J -->
                    <a href="/week/1/kamp/j" class="group">
                        <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-amber-400">
                            <div class="relative h-56 bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center">
                                <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-all"></div>
                                <div class="text-white text-6xl font-bold transform group-hover:scale-110 transition-transform">J</div>
                                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full">
                                    <span class="text-sm font-bold text-amber-600">87 foto's</span>
                                </div>
                            </div>
                            <div class="p-6">
                                <h4 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-amber-600 transition">Kamp J</h4>
                                <p class="text-gray-600 mb-4">Bekijk alle foto's van Kamp J</p>
                                <span class="text-amber-600 font-semibold group-hover:translate-x-1 transition-transform inline-block">
                                    Bekijk →
                                </span>
                            </div>
                        </div>
                    </a>

                </div>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-8 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-sm text-gray-500">&copy; 2026 Tweehek Jeugdvakanties</p>
        </div>
    </footer>

</body>
</html>
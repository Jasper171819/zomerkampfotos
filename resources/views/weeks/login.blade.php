<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kampweek 1 - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen">
    
    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-sm shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="/" class="flex items-center">
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Zomerkampfotos.nl</h1>
                </a>
                <a href="/" class="text-gray-600 hover:text-gray-900 transition">
                    ← Terug naar overzicht
                </a>
            </div>
        </div>
    </nav>

    <!-- Login Section -->
    <section class="py-16 lg:py-24">
        <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Week Card -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8">
                <!-- Week Header with Gradient -->
                <div class="relative h-32 bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                    <div class="text-white text-6xl font-bold">1</div>
                </div>
                
                <!-- Week Info -->
                <div class="p-8 text-center border-b border-gray-100">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Kampweek 1</h2>
                    <p class="text-gray-600 text-lg">4 t/m 11 juli 2026</p>
                </div>

                <!-- Login Form -->
                <div class="p-8">
                    <form id="loginForm" class="space-y-6">
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                Vul je wachtwoord in
                            </label>
                            <input 
                                type="password" 
                                id="password" 
                                name="password"
                                placeholder="Wachtwoord van je visitekaartje"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                required
                            >
                        </div>

                        <!-- Error Message -->
                        <div id="errorMessage" class="hidden bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                            <strong>Onjuist wachtwoord.</strong> Probeer het opnieuw.
                        </div>

                        <button 
                            type="submit"
                            class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold py-3 px-6 rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5"
                        >
                            Inloggen
                        </button>
                    </form>

                    <!-- Help Text -->
                    <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-100">
                        <p class="text-sm text-gray-700 text-center">
                            <strong>Geen wachtwoord?</strong><br>
                            Het wachtwoord staat op je visitekaartje of op je persoonlijke pagina.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Back Link -->
            <div class="text-center">
                <a href="/" class="text-blue-600 hover:text-blue-700 font-medium">
                    ← Andere week selecteren
                </a>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-8 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-sm text-gray-500">&copy; 2026 Tweehek Jeugdvakanties</p>
        </div>
    </footer>

    <script>
        // Login form handling
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const password = document.getElementById('password').value;
            const errorMessage = document.getElementById('errorMessage');
            
            // Example: Check password (in real app, this should be done server-side)
            // For demo purposes, let's say the password is "kamp123"
            if (password === 'kamp123') {
                // Success - redirect to camps overview
                window.location.href = '/week/1/kampen';
            } else {
                // Show error message
                errorMessage.classList.remove('hidden');
                
                // Hide error after 3 seconds
                setTimeout(() => {
                    errorMessage.classList.add('hidden');
                }, 3000);
                
                // Clear password field
                document.getElementById('password').value = '';
            }
        });
    </script>

</body>
</html>
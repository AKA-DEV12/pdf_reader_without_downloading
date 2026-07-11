<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liseuse PDF Sécurisée</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            light: '#113e63',
                            dark: '#f97316',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 transition-colors duration-300">
    <header class="bg-white dark:bg-gray-800 shadow-md fixed w-full z-10 transition-colors duration-300">
        <nav class="container mx-auto px-6 py-3">
            <div class="flex justify-between items-center">
                <a href="{{ route('home') }}" class="text-2xl font-bold text-primary-light dark:text-primary-dark">Liseuse PDF</a>
                <button id="darkModeToggle" class="p-2 rounded-full hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors duration-300" aria-label="Toggle dark mode">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>
            </div>
        </nav>
    </header>

    <main class="container mx-auto px-6 py-24">
        <section class="mb-12">
            <h1 class="text-4xl md:text-6xl font-bold mb-4 text-primary-light dark:text-primary-dark">Bibliothèque PDF Sécurisée</h1>
            <p class="text-xl mb-8">Consultez vos documents PDF en toute sécurité, sans possibilité de téléchargement.</p>
        </section>

        <section>
            <h2 class="text-3xl font-bold mb-8 text-primary-light dark:text-primary-dark">Documents disponibles</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {{-- Exemple de carte PDF - Remplacez par vos données dynamiques --}}
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <h3 class="text-xl font-semibold mb-2">Marc Aurel</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-sm mb-4">Un document PDF de démonstration protégé contre le téléchargement.</p>
                        </div>
                        <svg class="w-12 h-12 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"/>
                        </svg>
                    </div>
                    <a href="{{ route('pdf.view', ['file' => 'exemple']) }}" 
                       class="inline-block w-full text-center bg-primary-light dark:bg-primary-dark text-white py-2 px-4 rounded-lg hover:opacity-90 transition-opacity duration-300">
                        Ouvrir le document →
                    </a>
                </div>

                 <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <h3 class="text-xl font-semibold mb-2">Henoch</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-sm mb-4">Un document PDF de démonstration protégé contre le téléchargement.</p>
                        </div>
                        <svg class="w-12 h-12 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"/>
                        </svg>
                    </div>
                    <a href="{{ route('pdf.view', ['file' => 'Henoch']) }}" 
                       class="inline-block w-full text-center bg-primary-light dark:bg-primary-dark text-white py-2 px-4 rounded-lg hover:opacity-90 transition-opacity duration-300">
                        Ouvrir le document →
                    </a>
                </div>

                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <h3 class="text-xl font-semibold mb-2">Soir Info</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-sm mb-4">Un document PDF de démonstration protégé contre le téléchargement.</p>
                        </div>
                        <svg class="w-12 h-12 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"/>
                        </svg>
                    </div>
                    <a href="{{ route('pdf.view', ['file' => 'soirinfo']) }}" 
                       class="inline-block w-full text-center bg-primary-light dark:bg-primary-dark text-white py-2 px-4 rounded-lg hover:opacity-90 transition-opacity duration-300">
                        Ouvrir le document →
                    </a>
                </div>


            </div>
        </section>
    </main>

    <script>
        // Dark mode toggle
        const darkModeToggle = document.getElementById('darkModeToggle');
        const html = document.documentElement;

        darkModeToggle.addEventListener('click', () => {
            html.classList.toggle('dark');
            localStorage.setItem('darkMode', html.classList.contains('dark'));
        });

       
        if (localStorage.getItem('darkMode') === 'true' || 
            (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            html.classList.add('dark');
        }
    </script>
</body>
</html>

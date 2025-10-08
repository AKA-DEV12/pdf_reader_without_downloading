<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecteur PDF Sécurisé</title>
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
    <style>
        /* Désactive la sélection de texte */
        body {
            user-select: none;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
        }
        
        .pdf-page-canvas {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            margin-bottom: 1rem;
        }

        /* Added smooth scrolling for the PDF container */
        #pdf-container {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body oncontextmenu="return false;" class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 transition-colors duration-300">
    <header class="bg-white dark:bg-gray-800 shadow-md fixed w-full z-10 transition-colors duration-300">
        <nav class="container mx-auto px-6 py-3">
            <div class="flex justify-between items-center">
                <a href="{{ route('home') }}" class="text-2xl font-bold text-primary-light dark:text-primary-dark">← Retour</a>
                <button id="darkModeToggle" class="p-2 rounded-full hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors duration-300" aria-label="Toggle dark mode">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>
            </div>
        </nav>
    </header>

    <main class="container mx-auto px-6 py-24">
        <div>
            <b > <u>NB: </u>Vous ne pouvez pas telecharger ce pdf</b> 
        </div>
       
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-10 mb-10 flex flex-wrap static items-center justify-between gap-4 w-full">
             
            
            <div class="flex-col md:flex items-center gap-4 justify-center">
                <span class="text-sm font-medium">
                    Page <span id="page-num" class="font-bold">0</span> / <span id="page-count" class="font-bold">0</span>
                </span>
                
                <div class="flex items-center gap-2">
                    <label for="zoom-range" class="text-sm font-medium">Zoom:</label>
                    <input id="zoom-range" type="range" min="0.5" max="2.5" step="0.1" value="1" 
                           class="w-32 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer dark:bg-gray-700">
                    <span id="zoom-value" class="text-sm font-medium w-12">100%</span>
                </div>
            </div>

            <div class="text-xs text-gray-500 dark:text-gray-400">
                🔒 Accès protégé • URL signée
            </div>
        </div>

        <div class="flex justify-center">
            <div id="pdf-container" class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow-lg max-h-[70vh] overflow-y-auto">
                 Les canvas seront ajoutés ici dynamiquement 
            </div>
        </div>

        
        <div id="loading" class="text-center py-12">
            <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-primary-light dark:border-primary-dark"></div>
            <p class="mt-4 text-lg">Chargement du pdf...</p>
        </div>
    </main>

     <footer class="bg-white dark:bg-gray-800 shadow-md w-full transition-colors duration-300 p-20">
<p class="text-center">Réalisé par <b>A.K.A</b> avec <b><a href="https://mozilla.github.io/pdf.js/">PDF.js Library</a> </b>  </p>
     </footer>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    
    <script>
        // Configuration de pdf.js
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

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

        let pdfDoc = null;
        let scale = 1.0;
        let currentPage = 1;
        const pdfContainer = document.getElementById('pdf-container');
        const loading = document.getElementById('loading');

        // Désactive les raccourcis clavier de téléchargement
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey && (e.key === 's' || e.key === 'p')) || 
                e.key === 'F12' || 
                (e.ctrlKey && e.shiftKey && e.key === 'I')) {
                e.preventDefault();
                return false;
            }
        });

        async function renderAllPages() {
            pdfContainer.innerHTML = ''; // Clear container
            
            for (let pageNum = 1; pageNum <= pdfDoc.numPages; pageNum++) {
                const page = await pdfDoc.getPage(pageNum);
                const viewport = page.getViewport({ scale: scale });
                
                // Create canvas for this page
                const canvas = document.createElement('canvas');
                canvas.className = 'pdf-page-canvas max-w-full h-auto';
                canvas.dataset.pageNum = pageNum;
                canvas.height = viewport.height;
                canvas.width = viewport.width;
                
                const ctx = canvas.getContext('2d');
                
                // Render page
                await page.render({
                    canvasContext: ctx,
                    viewport: viewport
                }).promise;
                
                pdfContainer.appendChild(canvas);
            }
            
            setupPageObserver();
        }

        function setupPageObserver() {
            const options = {
                root: pdfContainer,
                threshold: 0.5 // Page is considered visible when 50% is in view
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const pageNum = parseInt(entry.target.dataset.pageNum);
                        currentPage = pageNum;
                        document.getElementById('page-num').textContent = pageNum;
                    }
                });
            }, options);
            
            // Observe all canvas elements
            const canvases = pdfContainer.querySelectorAll('canvas');
            canvases.forEach(canvas => observer.observe(canvas));
        }

        document.getElementById('zoom-range').addEventListener('input', async function(e) {
            scale = parseFloat(e.target.value);
            document.getElementById('zoom-value').textContent = Math.round(scale * 100) + '%';
            
            // Remember scroll position relative to current page
            const scrollPercentage = pdfContainer.scrollTop / pdfContainer.scrollHeight;
            
            // Re-render all pages with new scale
            await renderAllPages();
            
            // Restore scroll position
            pdfContainer.scrollTop = scrollPercentage * pdfContainer.scrollHeight;
        });

        const pdfUrl = '{!! $signedUrl !!}';
        
        pdfjsLib.getDocument(pdfUrl).promise.then(async function(pdf) {
            pdfDoc = pdf;
            document.getElementById('page-count').textContent = pdf.numPages;
            document.getElementById('page-num').textContent = '1';
            
            // Hide loading message
            loading.style.display = 'none';
            
            // Render all pages
            await renderAllPages();
        }).catch(function(error) {
            console.error('Erreur lors du chargement du PDF:', error);
            loading.innerHTML = '<p class="text-red-500 text-lg">Erreur lors du chargement du document. L\'URL a peut-être expiré.</p>';
        });
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $filename ?? 'Document' }} - Lecteur PDF</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Désactive la sélection de texte */
        body {
            user-select: none;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            background: #525659;
            overflow: hidden;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }
        
        .pdf-page-canvas {
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.5);
            margin-bottom: 8px;
            display: block;
            /* Removed width constraint to let canvas render at proper size */
        }

        /* Toolbar styling */
        #pdf-toolbar {
            background: #323639;
            color: #fff;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 16px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.3);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
        }

        #pdf-viewer-container {
            position: fixed;
            top: 56px;
            left: 0;
            right: 0;
            bottom: 0;
            overflow-y: auto;
            overflow-x: hidden;
            background: #525659;
            scroll-behavior: smooth;
        }

        #pdf-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px 0;
            min-height: 100%;
        }

        /* Toolbar controls */
        .toolbar-btn {
            background: transparent;
            border: none;
            color: #fff;
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 4px;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            transition: background 0.2s;
        }

        .toolbar-btn:hover {
            background: rgba(255,255,255,0.1);
        }

        .toolbar-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .toolbar-separator {
            width: 1px;
            height: 24px;
            background: rgba(255,255,255,0.2);
            margin: 0 8px;
        }

        .zoom-control {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        #zoom-range {
            width: 120px;
            height: 4px;
            background: rgba(255,255,255,0.2);
            border-radius: 2px;
            outline: none;
            -webkit-appearance: none;
            cursor: pointer;
        }

        #zoom-range::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 14px;
            height: 14px;
            background: #fff;
            border-radius: 50%;
            cursor: pointer;
        }

        #zoom-range::-moz-range-thumb {
            width: 14px;
            height: 14px;
            background: #fff;
            border-radius: 50%;
            cursor: pointer;
            border: none;
        }

        .page-indicator {
            background: rgba(255,255,255,0.1);
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 13px;
            min-width: 100px;
            text-align: center;
        }

        #loading {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #fff;
            text-align: center;
        }

        .spinner {
            width: 48px;
            height: 48px;
            border: 4px solid rgba(255,255,255,0.2);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 16px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Hide scrollbar but keep functionality */
        #pdf-viewer-container::-webkit-scrollbar {
            width: 12px;
        }

        #pdf-viewer-container::-webkit-scrollbar-track {
            background: #3a3d40;
        }

        #pdf-viewer-container::-webkit-scrollbar-thumb {
            background: #5a5d60;
            border-radius: 6px;
        }

        #pdf-viewer-container::-webkit-scrollbar-thumb:hover {
            background: #6a6d70;
        }
    </style>
</head>
<body oncontextmenu="return false;">
    <div id="pdf-toolbar">
         <a href="{{ route('home') }}" class="toolbar-btn" title="Fermer">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>
            </a>
        <div style="display: flex; align-items: center; gap: 12px; margin: 0 auto;">
           
            
            <div class="toolbar-separator"></div>
            
            <div class="page-indicator ">
                <span id="page-num">0</span> / <span id="page-count">0</span>
            </div>
        </div>

        <div style="display: none !important; align-items: center; gap: 12px;">
            <div class="zoom-control">
                <button class="toolbar-btn" id="zoom-out" title="Zoom arrière">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="M21 21l-4.35-4.35M8 11h6"/>
                    </svg>
                </button>
                
                <input id="zoom-range" type="range" min="0.5" max="2.5" step="0.1" value="1.2">
                
                <button class="toolbar-btn" id="zoom-in" title="Zoom avant">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="M21 21l-4.35-4.35M11 8v6M8 11h6"/>
                    </svg>
                </button>
                
                <span id="zoom-value" style="min-width: 45px; text-align: center; font-size: 13px;">120%</span>
            </div>
        </div>
    </div>

    <div id="pdf-viewer-container">
        <div id="pdf-container">
            <!-- Les canvas seront ajoutés ici dynamiquement -->
        </div>
    </div>

    <div id="loading">
        <div class="spinner"></div>
        <p style="font-size: 14px; opacity: 0.9;">Chargement du document...</p>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    
    <script>
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        let pdfDoc = null;
        let scale = 1.2;
        let currentPage = 1;
        //  Added observer variable to persist across re-renders
        let pageObserver = null;
        const pdfContainer = document.getElementById('pdf-container');
        const pdfViewerContainer = document.getElementById('pdf-viewer-container');
        const loading = document.getElementById('loading');

        // Calculate proper canvas width based on container (80% of container width)
        function getCanvasWidth() {
            const containerWidth = pdfViewerContainer.clientWidth;
            return containerWidth * 0.8;
        }

        async function renderAllPages() {
            // Store current page before clearing to restore position after render
            const pageToScrollTo = currentPage;
            
            // Disconnect observer before clearing to prevent memory leaks
            if (pageObserver) {
                pageObserver.disconnect();
            }
            
            pdfContainer.innerHTML = '';
            
            // Calculate scale based on desired canvas width
            const targetWidth = getCanvasWidth();
            const firstPage = await pdfDoc.getPage(1);
            const baseViewport = firstPage.getViewport({ scale: 1 });
            const calculatedScale = (targetWidth / baseViewport.width) * scale;
            
            for (let pageNum = 1; pageNum <= pdfDoc.numPages; pageNum++) {
                const page = await pdfDoc.getPage(pageNum);
                const viewport = page.getViewport({ scale: calculatedScale });
                
                const canvas = document.createElement('canvas');
                canvas.className = 'pdf-page-canvas';
                canvas.dataset.pageNum = pageNum;
                // Set canvas dimensions to match viewport exactly for crisp rendering
                canvas.height = viewport.height;
                canvas.width = viewport.width;
                
                const ctx = canvas.getContext('2d');
                
                await page.render({
                    canvasContext: ctx,
                    viewport: viewport
                }).promise;
                
                pdfContainer.appendChild(canvas);
            }
            
            // Setup observer after all pages are rendered
            setupPageObserver();
            
            // Scroll to the page that was visible before re-render
            scrollToPage(pageToScrollTo);
        }

        // New function to scroll to a specific page
        function scrollToPage(pageNum) {
            const canvas = pdfContainer.querySelector(`canvas[data-page-num="${pageNum}"]`);
            if (canvas) {
                // Use setTimeout to ensure DOM is fully updated
                setTimeout(() => {
                    canvas.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }, 100);
            }
        }

        function setupPageObserver() {
            const options = {
                root: pdfViewerContainer,
                // Increased threshold for more accurate page detection
                threshold: 0.6,
                // Added rootMargin to trigger earlier
                rootMargin: '-10% 0px -10% 0px'
            };
            
            // Create new observer instance
            pageObserver = new IntersectionObserver((entries) => {
                // Find the most visible entry
                let mostVisible = null;
                let maxRatio = 0;
                
                entries.forEach(entry => {
                    if (entry.isIntersecting && entry.intersectionRatio > maxRatio) {
                        maxRatio = entry.intersectionRatio;
                        mostVisible = entry;
                    }
                });
                
                if (mostVisible) {
                    const pageNum = parseInt(mostVisible.target.dataset.pageNum);
                    currentPage = pageNum;
                    document.getElementById('page-num').textContent = pageNum;
                }
            }, options);
            
            const canvases = pdfContainer.querySelectorAll('canvas');
            canvases.forEach(canvas => pageObserver.observe(canvas));
        }

        document.getElementById('zoom-range').addEventListener('input', async function(e) {
            scale = parseFloat(e.target.value);
            document.getElementById('zoom-value').textContent = Math.round(scale * 100) + '%';
            
            // Re-render with current page preserved
            await renderAllPages();
        });

        document.getElementById('zoom-in').addEventListener('click', function() {
            const zoomRange = document.getElementById('zoom-range');
            const newValue = Math.min(2.5, parseFloat(zoomRange.value) + 0.25);
            zoomRange.value = newValue;
            zoomRange.dispatchEvent(new Event('input'));
        });

        document.getElementById('zoom-out').addEventListener('click', function() {
            const zoomRange = document.getElementById('zoom-range');
            const newValue = Math.max(0.5, parseFloat(zoomRange.value) - 0.25);
            zoomRange.value = newValue;
            zoomRange.dispatchEvent(new Event('input'));
        });

        const pdfUrl = '{!! $signedUrl !!}';
        
        pdfjsLib.getDocument(pdfUrl).promise.then(async function(pdf) {
            pdfDoc = pdf;
            document.getElementById('page-count').textContent = pdf.numPages;
            document.getElementById('page-num').textContent = '1';
            
            loading.style.display = 'none';
            
            await renderAllPages();
        }).catch(function(error) {
            console.error('Erreur lors du chargement du PDF:', error);
            loading.innerHTML = '<div class="spinner"></div><p style="color: #ff6b6b; font-size: 14px;">Erreur lors du chargement du document</p>';
        });
    </script>
</body>
</html>
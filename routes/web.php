<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

// Page principale avec la liste des PDFs
Route::get('/', function () {
    return view('pdf-list');
})->name('home');

// Vue du lecteur PDF avec URL signée
Route::get('/view-pdf/{file}', function ($file) {
    // Génère une URL signée valable 10 minutes pour récupérer les bytes
    $signedUrl = URL::temporarySignedRoute('pdf.bytes', now()->addMinutes(5), ['file' => $file]);
    return view('pdf-viewer', compact('file', 'signedUrl'));
})->name('pdf.view');

// Route API qui renvoie les bytes du PDF (protégée par signature)
Route::get('/pdf-bytes/{file}', function ($file, Request $request) {
    // Vérifie la signature
    if (!$request->hasValidSignature()) {
        abort(403, 'URL invalide ou expirée.');
    }

    $path = public_path("pdf/" . $file . ".pdf");

    if (!File::exists($path)) {
        abort(404, 'Fichier introuvable');
    }

    // Retourne le PDF avec les bons headers pour empêcher le téléchargement
    return response()->file($path, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="document.pdf"',
        'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
        'Pragma' => 'no-cache',
        'X-Content-Type-Options' => 'nosniff',
        'X-Frame-Options' => 'SAMEORIGIN',
    ]);
})->name('pdf.bytes');

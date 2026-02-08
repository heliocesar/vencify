<?php

use App\Http\Controllers\{AuditLogController, ClientController, DashboardController, DeadlineController, InvoiceController, ManualController, OfficeController, ProfileController};
use Illuminate\Support\Facades\Route;

// 1. Página pública (landing page)
Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::post('/', [\App\Http\Controllers\LandingController::class, 'sendContact'])
    ->name('landing.contact');

Route::get('/landing', function () {
    return view('landing');
});

// 2. Rota de erro de assinatura (Apenas para usuários logados)
Route::get('/assinatura-expirada', function () {
    return view('errors.subscription_expired');
})->name('subscription.expired')->middleware('auth');


// Rotas Públicas (Fora do grupo auth)
Route::get('/cert/v/{id}', [DashboardController::class, 'confirmCertificateView'])
    ->name('certificates.public.view');

// 4. Grupo de rotas protegidas por login
Route::middleware(['auth'])->group(function () {

    // A. Rotas do Super Admin (Gerenciar Escritórios)
    Route::middleware(['superadmin'])->group(function () {
        Route::resource('offices', OfficeController::class);
    });

    // B. Rotas do Escritório/Contador (Protegidas por assinatura)
    // Se o sistema voltar, você pode colocar o 'check.subscription' aqui depois
    Route::middleware(['check.subscription'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/deadlines/report-pdf', [DeadlineController::class, 'exportPdf'])->name('deadlines.export-pdf');
        Route::get('/deadlines/calendar', [DeadlineController::class, 'calendar'])->name('deadlines.calendar');
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
        Route::get('/manual', [ManualController::class, 'index'])->name('manual.index');
        Route::get('/manual/pdf', [ManualController::class, 'pdf'])->name('manual.pdf');

        Route::resource('clients', ClientController::class);
        Route::resource('deadlines', DeadlineController::class);
        Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('/invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');
        Route::post('/invoices', [InvoiceController::class, 'store'])->name('invoices.store');
        Route::get('/invoices/{invoice}/download/{type}', [InvoiceController::class, 'download'])
            ->where('type', 'xml|pdf')
            ->name('invoices.download');
        Route::post('/invoices/{invoice}/send', [InvoiceController::class, 'sendEmail'])->name('invoices.send');
        Route::post('/invoices/{invoice}/issue', [InvoiceController::class, 'issue'])->name('invoices.issue');
        Route::post('/clients/{client}/documents', [ClientController::class, 'storeDocument'])->name('clients.documents.store');
        Route::post('/clients/{client}/send-documents', [ClientController::class, 'sendDocuments'])->name('clients.sendDocuments');

        // Rotas de Certificados
        Route::post('/clients/{client}/certificates', [ClientController::class, 'storeCertificate'])->name('clients.certificates.store');
        Route::delete('/certificates/{certificate}', [ClientController::class, 'destroyCertificate'])->name('clients.certificates.destroy');

        Route::get('/perfil/senha', [ProfileController::class, 'editPassword'])->name('profile.password');
        Route::put('/perfil/senha', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    });
}); // Este fecha o grupo 'auth'

require __DIR__ . '/auth.php';

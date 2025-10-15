<?php

use App\Http\Controllers\RoleAssignmentController;
use App\Http\Controllers\SyncController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AzureAuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin'])->name('home');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Azure AD Authentication Routes
Route::get('/auth/microsoft', [AzureAuthController::class, 'redirectToMicrosoft'])->name('auth.microsoft');
Route::get('/auth/callback', [AzureAuthController::class, 'handleMicrosoftCallback'])->name('auth.microsoft.callback');

// Dashboard route for logged-in users
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::middleware(['admin'])->prefix('admin')->group(function () {
    Route::get('/roles', [RoleAssignmentController::class, 'index'])->name('admin.roles.index');
    Route::post('/roles/update', [RoleAssignmentController::class, 'update'])->name('admin.roles.update');
});

// Public sync route (outside admin middleware) - POST only
Route::post('/sync-heads', [SyncController::class, 'sync'])
    ->name('sync.heads')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

// Test route for Azure AD configuration (remove in production)
Route::get('/test-azure', function () {
    try {
        // Test the custom PKCE implementation
        $controller = new \App\Http\Controllers\AzureAuthController();
        $redirect = $controller->redirectToMicrosoft();
        
        return response()->json([
            'status' => 'success',
            'message' => 'Azure AD PKCE configuration is working!',
            'redirect_url' => $redirect->getTargetUrl(),
            'config' => [
                'client_id' => config('services.microsoft.client_id'),
                'tenant_id' => config('services.microsoft.tenant'),
                'redirect_uri' => config('services.microsoft.redirect'),
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
            'config' => [
                'client_id' => config('services.microsoft.client_id'),
                'tenant_id' => config('services.microsoft.tenant'),
                'redirect_uri' => config('services.microsoft.redirect'),
            ]
        ]);
    }
});



<?php

use App\Http\Controllers\InventoryImportController;
use App\Http\Controllers\InventoryItemController;
use App\Http\Controllers\LaptopController;
use App\Http\Controllers\LaptopImportController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;  
use App\Http\Controllers\UserController;    
use App\Http\Controllers\ServiceDeskController; // Imported the new Service Desk Backend Controller
use App\Models\Center;
use App\Models\Laptop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Splash / Welcome Landing Page Route
Route::get('/', function () {
    return view('welcome');
});


// ==========================================
// 📊 CORE APPLICATION ROUTES (Laptop System)
// ==========================================

// Cleaned Analytics Dashboard Controller Route
Route::get('/dashboard', function () {

    // 1. Unified KPIs
    $metrics = [
        'in_use_centers' => Laptop::where('status', 'In use')->count(),
        'stock_ok'       => Laptop::where('status', 'Storage - CTEP')->count(),
        'repair'         => Laptop::where('status', 'Repair')->orWhere('rlc', 'Repair')->count(),
        'others_donated' => Laptop::where('status', 'Donated')->count(),
        'broken_parts'   => Laptop::where('status', 'Broken')->count(),
        'teachers'       => Laptop::where('rlc', 'Teacher')->count(),
    ];

    $metrics['total_pool'] = Laptop::count();

    // 2. Fetch all centers and count laptops mapping text codes separately
    $centers = Center::all()->map(function ($center) {
        $code = trim($center->code);
        $upperCode = strtoupper($code); // Fixes the undefined error!

        if ($upperCode === 'CT') {
            // Force CT to only look for exact "CT" matches
            $center->laptops_count = Laptop::where('rlc', 'CT')->count();
        } 
        elseif ($upperCode === 'KS') {
            // Counts KS separately (Adjust 'KS' if your database uses a full name)
            $center->laptops_count = Laptop::where('rlc', 'KS')->count();
        } 
        elseif ($upperCode === 'KPS') {
            // Counts KPS separately
            $center->laptops_count = Laptop::where('rlc', 'KPS')->count();
        } 
        elseif ($upperCode === 'NOKOR THOM' || strcasecmp($code, 'Nokor thom') === 0 || $upperCode === 'NT') {
            $center->laptops_count = Laptop::where('rlc', 'LIKE', '%Nokor%')
                ->orWhere('rlc', 'NT')
                ->count();
        } 
        else {
            // Standard exact match for everything else (SPS, HSB, CPV, etc.)
            $center->laptops_count = Laptop::where('rlc', $code)->count();
        }

        return $center;
    })->sortByDesc('laptops_count')->values();

    // 3. Status distribution donut matching
    $statusChart = [
        'In Use'  => $metrics['in_use_centers'],
        'Storage' => $metrics['stock_ok'],
        'Repair'  => $metrics['repair'],
        'Broken'  => $metrics['broken_parts'],
        'Donated' => $metrics['others_donated'],
    ];

    return view('dashboard', compact('metrics', 'centers', 'statusChart'));
})->middleware(['auth', 'verified'])->name('dashboard');


// ==========================================
// 🔒 MASTER AUTHENTICATED WEB GROUP
// ==========================================
Route::middleware(['auth', 'verified'])->group(function () {

    // 🛠️ DYNAMIC IT SERVICE DESK ENGINE ROUTES
    // Automatically routes users or admin based on credentials inside the index method
    Route::get('/service-desk', [ServiceDeskController::class, 'index'])->name('service-desk');
    Route::post('/service-desk/ticket', [ServiceDeskController::class, 'store'])->name('service-desk.store');
    Route::patch('/service-desk/ticket/{id}/status', [ServiceDeskController::class, 'updateStatus'])->name('service-desk.status');

    // User Profile Management Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Laptop Registry Routing Pipeline
    Route::get('/laptops', [LaptopController::class, 'index'])->name('laptops.index');
    Route::get('/laptops/{id}/edit', [LaptopController::class, 'edit'])->name('laptops.edit');
    Route::put('/laptops/{id}', [LaptopController::class, 'update'])->name('laptops.update');
    Route::post('/laptops', [LaptopController::class, 'store'])->name('laptops.store');

    // Core Resource Routing Engine for General Supply Inventory Items
    Route::resource('inventory', InventoryItemController::class)->except(['destroy']);

    // Excel Data Import Engine Pipeline Routes
    Route::get('/import/laptops', [LaptopImportController::class, 'index'])->name('import.laptops.show');
    Route::post('/import/laptops', [LaptopImportController::class, 'store'])->name('import.laptops.store');
    Route::get('/import/inventory', [InventoryImportController::class, 'index'])->name('import.inventory.show');
    Route::post('/import/inventory', [InventoryImportController::class, 'store'])->name('import.inventory.store');

    // Maintenance Module (Excluding destroy for standard users)
    Route::resource('maintenances', MaintenanceController::class)->only([
        'index',
        'store',
        'update'
    ]);

    // 🔒 HIGH-LEVEL ADMINISTRATIVE ACCESS GATEWAY
    Route::middleware(['admin'])->group(function () {
        // System Audit Logs View Route
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

        // Destructive Core Actions Boundaries
        Route::delete('/laptops/{id}', [LaptopController::class, 'destroy'])->name('laptops.destroy');
        Route::delete('/inventory/{inventory}', [InventoryItemController::class, 'destroy'])->name('inventory.destroy');
        Route::delete('/maintenances/{maintenance}', [MaintenanceController::class, 'destroy'])->name('maintenances.destroy');

        // 👥 User Privilege Suite & Management Pipeline Controls
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.role.update');
        Route::patch('/users/{user}/permissions', [UserController::class, 'updatePermissions'])->name('users.permissions.update');
        Route::patch('/users/{user}/lock-toggle', [UserController::class, 'toggleLock'])->name('users.lock.toggle');
        Route::patch('/users/{user}/avatar', [UserController::class, 'updateAvatar'])->name('users.avatar.update');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
    });
});

require __DIR__ . '/auth.php';
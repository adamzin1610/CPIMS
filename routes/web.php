
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard redirect according to role
Route::get('/dashboard', function (\Illuminate\Http\Request $request) {
    $user = $request->user();

    if (!$user) {
        return redirect()->route('login');
    }

    $user->loadMissing('role');

    return match ($user->role?->role_name) {
        'Administrator' => redirect()->route('dashboard.admin'),
        'Project Manager' => redirect()->route('dashboard.manager'),
        'Site Supervisor' => redirect()->route('dashboard.supervisor'),
        'Contractor' => redirect()->route('dashboard.contractor'),
        default => abort(403, 'Your account has no assigned role.'),
    };
})->middleware('auth')->name('dashboard');

// Role-specific dashboards
Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
    ->middleware(['auth', 'role:Administrator'])
    ->name('dashboard.admin');

Route::get('/manager/dashboard', [DashboardController::class, 'manager'])
    ->middleware(['auth', 'role:Project Manager'])
    ->name('dashboard.manager');

Route::get('/supervisor/dashboard', [DashboardController::class, 'supervisor'])
    ->middleware(['auth', 'role:Site Supervisor'])
    ->name('dashboard.supervisor');

Route::get('/contractor/dashboard', [DashboardController::class, 'contractor'])
    ->middleware(['auth', 'role:Contractor'])
    ->name('dashboard.contractor');

// Protected application pages
Route::middleware('auth')->group(function () {

    // Projects
    Route::get('/projects', [ProjectController::class, 'index'])
        ->name('projects.index');

    Route::get('/projects/create', [ProjectController::class, 'create'])
        ->middleware('role:Administrator,Project Manager')
        ->name('projects.create');

    Route::post('/projects', [ProjectController::class, 'store'])
        ->middleware('role:Administrator,Project Manager')
        ->name('projects.store');

    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])
        ->middleware('role:Administrator,Project Manager')
        ->name('projects.edit');

    Route::put('/projects/{project}', [ProjectController::class, 'update'])
        ->middleware('role:Administrator,Project Manager')
        ->name('projects.update');

    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])
        ->middleware('role:Administrator,Project Manager')
        ->name('projects.destroy');

    // Project member management
    Route::post('/projects/{project}/members', [ProjectController::class, 'addMember'])
        ->middleware('role:Administrator,Project Manager')
        ->name('projects.members.store');

    Route::delete('/projects/{project}/members/{user}', [ProjectController::class, 'removeMember'])
        ->middleware('role:Administrator,Project Manager')
        ->name('projects.members.destroy');

    Route::get('/projects/{project}', [ProjectController::class, 'show'])
        ->name('projects.show');

    // Issues
    Route::get('/issues', [IssueController::class, 'index'])
        ->name('issues.index');

    Route::get('/issues/create', [IssueController::class, 'create'])
        ->middleware('role:Administrator,Project Manager,Site Supervisor')
        ->name('issues.create');

    Route::post('/issues', [IssueController::class, 'store'])
        ->middleware('role:Administrator,Project Manager,Site Supervisor')
        ->name('issues.store');

    Route::get('/issues/{issue}', [IssueController::class, 'show'])
        ->name('issues.show');

    // Tasks
    Route::get('/tasks', [TaskController::class, 'index'])
        ->name('tasks.index');

    Route::get('/issues/{issue}/tasks/create', [TaskController::class, 'create'])
        ->middleware('role:Administrator,Project Manager')
        ->name('tasks.create');

    Route::post('/issues/{issue}/tasks', [TaskController::class, 'store'])
        ->middleware('role:Administrator,Project Manager')
        ->name('tasks.store');

    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])
        ->name('tasks.updateStatus');

    // Comments
    Route::post('/issues/{issue}/comments', [CommentController::class, 'store'])
        ->name('comments.store');

    // Activity history
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])
        ->name('activity-logs.index');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/reports/export', [ReportController::class, 'export'])
        ->name('reports.export');
});

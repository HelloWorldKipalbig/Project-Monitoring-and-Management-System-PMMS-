<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,DashboardController,ProjectController,UserController};
Route::get('/', fn()=>redirect()->route(auth()->check()?'home':'login'));
Route::middleware('guest')->group(function(){
    Route::get('/login',[AuthController::class,'showLogin'])->name('login');
    Route::post('/login',[AuthController::class,'login'])->name('login.store');
});
Route::middleware('auth')->group(function(){
    Route::post('/logout',[AuthController::class,'logout'])->name('logout');
    Route::get('/dashboard',[DashboardController::class,'index'])->name('home');
    Route::post('/notifications/read-all',[DashboardController::class,'markNotificationsRead'])->name('notifications.read-all');
    Route::resource('users',UserController::class)->except(['show']);
    Route::resource('projects',ProjectController::class)->except(['index']);
    Route::post('/projects/{project}',[ProjectController::class,'update'])->name('projects.update.post');
    Route::post('/projects/{project}/approve',[ProjectController::class,'approve'])->name('projects.approve');
    Route::post('/projects/{project}/decline',[ProjectController::class,'decline'])->name('projects.decline');
    Route::post('/projects/{project}/progress',[ProjectController::class,'progress'])->name('projects.progress');
    Route::post('/projects/{project}/complete',[ProjectController::class,'complete'])->name('projects.complete');
    Route::post('/projects/{project}/attachments',[ProjectController::class,'attachment'])->name('projects.attachments');
    Route::get('/projects/{project}/attachments/{attachment}/view',[ProjectController::class,'viewAttachment'])->name('projects.attachments.view');
    Route::post('/projects/{project}/attachments/{attachment}/approve',[ProjectController::class,'approveAttachment'])->name('projects.attachments.approve');
    Route::delete('/projects/{project}/attachments/{attachment}',[ProjectController::class,'deleteAttachment'])->name('projects.attachments.delete');
});

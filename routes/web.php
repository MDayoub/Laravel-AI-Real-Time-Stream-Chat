<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\ChatComponent;
use App\Http\Controllers\ChatController;


Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';

Route::post('/chat/send', [ChatController::class, 'store']);

Route::get('/debug-ws', function () {
    // إرسال 10 توكنات وهمية بفارق زمني
    for ($i = 1; $i <= 10; $i++) {
        event(new \App\Events\MessageTokenGenerated(1, "تست-$i "));
        echo "بث التوكن $i... <br>";
        if (ob_get_level() > 0) ob_flush();
        flush();
        usleep(200000); // 0.2 ثانية
    }
    return "انتهى الفحص";
});

// Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send');

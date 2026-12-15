<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\PatientController;
Route::get('/', fn () => redirect('/dashboard'));
Route::get('/login', fn () => view('login'))
    ->middleware('guest')->name('login');
Route::post('/login', function (Request $r) {
    $data = $r->validate(['email'=>'required|email',
        'password'=>'required|string']);
    if (!Auth::attempt($data))
        return back()->withErrors(['email'=>'Login gagal']);
    $r->session()->regenerate();
    return redirect('/dashboard');
})->middleware(['guest','throttle:5,1']);
Route::post('/logout', function (Request $r) {
    Auth::logout(); $r->session()->invalidate();
    $r->session()->regenerateToken();
    return redirect('/login');
})->middleware('auth');
Route::get('/dashboard', fn () => view('dashboard'))
    ->middleware('auth');
Route::resource('patients', PatientController::class)
    ->except(['show','create','destroy'])
    ->middleware(['auth','can:registration']);


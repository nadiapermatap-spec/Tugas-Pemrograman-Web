<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\VisitController;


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

Route::get('/visits',[VisitController::class,'index'])->middleware('auth');
Route::post('/visits',[VisitController::class,'store'])
    ->middleware(['auth','can:registration']);
Route::get('/visits/{visit}/edit',[VisitController::class,'edit'])
    ->middleware(['auth','can:doctor']);
Route::put('/visits/{visit}',[VisitController::class,'update'])
    ->middleware(['auth','can:doctor']);

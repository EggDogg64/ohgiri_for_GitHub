<?php

use App\Http\Controllers\AnswerController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\OdaiEditController;
use App\Http\Controllers\AdminOdaiController;
use App\Http\Controllers\PastAnswersController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\UserPageController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\voteHistoryController;
use App\Http\Controllers\LikeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Models\Odai;
Route::get('/', function () {
    return view('welcome');
});

Route::get('rule', function () {
    return view('rule');
});

Route::get('test', function () {
    return view('test');
});


Route::get('/history', [HistoryController::class, 'index']);


Route::get('/voteHistory', [voteHistoryController::class, 'index'])  ->middleware('query.counter');


Route::post('/', [AnswerController::class, 'store'])->middleware(['auth', 'verified']);

Route::post('/remove-answer', [AnswerController::class, 'remove']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/pastAnswers', [PastAnswersController::class, 'index'])->middleware(['auth', 'verified'])->name('pastAnswers');

Route::get('/analytics', [AnalyticsController::class, 'index'])->middleware(['auth', 'verified'])->name('analytics');

Route::get('/likePage', [LikeController::class, 'index'])->middleware(['auth', 'verified'])->name('likePage');

Route::get('/vote',  [VoteController::class, 'index'])->middleware(['auth', 'verified'])->name('vote');

Route::post('/vote',  [VoteController::class, 'vote'])->middleware(['auth', 'verified'])->name('vote.post');

Route::get('/results',  [ResultController::class, 'index'])->name('results');

Route::get('/userPage',  [UserPageController::class, 'index'])->name('userPage');

Route::post('/answers/{answer}/like', [LikeController::class, 'toggle'])
    ->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');

// 管理者保護ルート
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin', function () { return view('admin.dashboard'); })->name('admin.dashboard');

    Route::get('admin/odaiList', function (Request $request) {

    $order = $request->query('order', 'asc');

    if (!in_array($order, ['asc', 'desc'])) {
        $order = 'asc';
    }

    $odais = Odai::query()
        ->orderBy('id', $order)
        ->paginate(10)
        ->withQueryString();

    return view('admin.odaiList', [
        'odais' => $odais,
        'order' => $order,
    ]);

    })->name('admin.odaiList');

    Route::get('admin/odaiEdit',  [OdaiEditController::class, 'editOdai'])->name('admin.odaiEdit');
    Route::post('admin/odaiEdit',  [OdaiEditController::class, 'store'])->name('admin.odaiEdit.post');

    Route::get('admin/createOdai',  [AdminOdaiController::class,'index'])->name('admin.createOdai');
    Route::post('admin/createOdai',  [AdminOdaiController::class, 'create'])->name('admin.createOdai.post');;



});


require __DIR__.'/auth.php';

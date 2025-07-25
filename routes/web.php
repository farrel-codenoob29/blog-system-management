<?php

use App\Http\Controllers\AdminCategoryController;
use App\Models\Category;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardPostController;
use App\Http\Controllers\AdminPostController;
use App\Models\Post;
use App\Models\User;

use Illuminate\Support\Facades\Route;


Route::get('/post-images/{filename}', function ($filename) {
    // Cek apakah user punya akses
    if (!auth()->user() || !auth()->user()?->hasRole('admin')) {
        abort(403, 'Tidak diizinkan.');
    }

    $path = storage_path('app/post-images/' . $filename);

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->file($path);
})->name('gambar.show')->middleware('web');

Route::get('/', function () {
    return view('home', ['title' => 'Home Page']);
});

Route::get('/about', function () {
    return view('about', ['title' => 'About Page', 'name' => 'Farrel Diego Akbar', 'nohp' => '+6282155235200', 'quote' => 'and one day, u will look back to where u are started and be amazed of how far you have come.']);
});

// 2 rute baru
// /blog
// menampilkan artikel
// /kontak
// kontak kita

Route::get('/posts', function () {
    return view('posts', ['title' => 'Blog', 'posts' => Post::filter(request(['search', 'category', 'author']))->latest()->paginate(9)->withQueryString()]);
});

Route::get('/posts/{post:slug}', function (Post $post) {
    return view('post', ['title' => 'Single Post', 'post' => $post]);
});

Route::get('/authors/{user:username}', function (User $user) {
    // $post = $user->posts->load('category', 'author');
    return view('posts', ['title' => count($user->posts) . ' Articles by ' . $user->name, 'posts' => $user->posts]);
});

Route::get('/categories/{category:slug}', function (Category $category) {
    //  $post = $category->posts->load('category', 'author');
    return view('posts', ['title' => count($category->posts) . ' Articles in : ' . $category->name, 'posts' => $category->posts]);
});

Route::get('/kontak', function () {
    return view('kontak', ['title' => 'Kontak Saya', 'nohp' => '+6282155235200', 'email' => 'farreldiego29@gmail.com', 'instagram' => '@religoo_29']);
});


Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'authenticate']); //< -- untuk validasi login
Route::post('/logout', [LoginController::class, 'logout']); //< -- untuk logout

Route::get('/register', [RegisterController::class, 'index'])->middleware('guest');
Route::post('/register', [RegisterController::class, 'store']);

Route::get('/dashboard', function () {
    return view('dashboard.index');
})->middleware('auth');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard/allpost', [AdminPostController::class, 'index'])->name('dashboard.allpost.index');
});

Route::get('/dashboard/posts/checkSlug', [DashboardPostController::class, 'checkSlug'])->middleware('auth');
Route::get('/dashboard/categories/checkSlug', [AdminCategoryController::class, 'checkSlug'])->middleware('auth');


Route::middleware(['auth'])->group(function () {
    Route::resource('/dashboard/posts', DashboardPostController::class);
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('/dashboard/categories', AdminCategoryController::class)->except('show');
});

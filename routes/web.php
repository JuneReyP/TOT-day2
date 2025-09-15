<?php

// use GuzzleHttp\Psr7\Request;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MovieController;
use Illuminate\Container\Attributes\Auth;


// Routes accessible only to guests (unauthenticated users)
Route::middleware(['guest'])->group(function () {
    Route::get('/', function () {
        return view('welcome');
    })->name('login');

    Route::get('/register', function () {
        return view('register');
    });
});

    Route::post('/do_register', [AuthController::class, 'do_register']);
    Route::post('/do_login', [AuthController::class, 'do_login']);


// Protecting routes with auth middleware
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('pages.dashboard');
    });

    // movies function start
    Route::get('/page1', [MovieController::class, 'index']);
    Route::get('/add-movie-form', [MovieController::class, 'show_add_form']);
    Route::post('/add-movies', [MovieController::class, 'do_add']);
    Route::get('/print', [MovieController::class, 'do_print']);

    Route::get('/delete-movie/{id}', [MovieController::class, 'do_delete']);
    Route::get('/edit-movie/{id}', [MovieController::class, 'show_edit_form']);
    Route::post('/do-edit-movie', [MovieController::class, 'do_edit']);
    // movies function end

    // books function start
    Route::get('/page2', [BookController::class, 'index']);
    Route::get('/add-book-form', [BookController::class, 'show_add_book']);
    Route::post('/add-book', [BookController::class, 'do_add_book']);

    Route::get('/delete-book/{id}', [BookController::class, 'do_delete']);
    Route::get('/do-edit-book/{id}', [BookController::class, 'show_edit_form']);
    Route::post('/edit-book', [BookController::class, 'do_edit_book']);
    // books function end


    Route::get('/page3', function () {
        return view('pages.page3');
    });

    Route::get('/page4', function () {
        return view('pages.page4-helper');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});


// Route::get('/page2', function () {
//     $data = DB::table('books')->get();
//     return view('pages.page2', compact('data'));
// });

// Route::get('/add-book', function(){
//     $query = DB::table('books')
//     ->insert([
//         'title' => 'The Alchemist',
//         'description' => 'Paulo Coelho',
//         'country_id' => 18,
//         'stocks' => 100,
//         'amount' => 10.99,
//         'photo' => 'alchemist.jpg'
//     ]);
//     if($query){
//         return 'Book added successfully';
//     }
// });



Route::get('/query-test', function () {
    // Chaining query builder methods samples
    // $data = DB::select('SELECT * FROM movies');
    // $data = DB::table('movies')->get();
    // $data = DB::table('movies')->where('id', 4)->get();
    // $data = DB::table('movies')->where('id', '>', 50)->get();
    // $data = DB::table('movies')
    //         ->where('id', '>', 50)
    //         ->where('star_rating', '<', 3)
    //         ->get();

    // $data = DB::table('movies')
    //         ->whereBetween('date_published', ['2000-01-01', '2010-01-01'])
    //         ->get();

    // $data = DB::table('movies')
    //         ->whereBetween('date_published', ['2000-01-01', '2010-01-01'])
    //         ->orderBy('title', 'desc')
    //         ->get();

    // $data = DB::table('movies')
    //         ->select('title', 'star_rating')
    //         ->whereBetween('date_published', ['2000-01-01', '2010-01-01'])
    //         ->orderBy('title', 'desc')
    //         ->get();

    // $data = DB::table('movies')
    //         ->select('title', 'star_rating')
    //         ->whereBetween('date_published', ['2000-01-01', '2010-01-01'])
    //         ->orderBy('title', 'desc')
    //         ->count();

    // $data = DB::table('movies')
    //         ->select('title', 'star_rating')
    //         ->whereBetween('date_published', ['2000-01-01', '2010-01-01'])
    //         ->orderBy('title', 'desc')
    //         ->avg('star_rating');

    // $data = DB::table('movies')
    //         ->select('title', 'star_rating')
    //         ->whereBetween('date_published', ['2000-01-01', '2010-01-01'])
    //         ->orderBy('title', 'desc')
    //         ->sum('star_rating');

    //using where clause with multiple conditions using AND
    // $data = DB::table('movies')
    //         ->where([
    //             ['date_published', '>', '2000-01-01'],
    //             ['star_rating', '>', 3]
    //         ])
    //         ->get();
    // using where clause with multiple conditions using OR
    $data = DB::table('movies')
        ->where([
            ['date_published', '>', '2000-01-01'],
            ['star_rating', '>', 3]
        ])
        ->orWhere(function ($query) {
            $query->where('star_rating', '>', 3)
                ->where('director', 'like', '%action%');
        })
        ->get();
    dd($data);
});
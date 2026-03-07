<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Services\UserService;
use App\Services\ProductService;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

   return view('welcome', ['name' => 'My-App']);  
//    return 'Hello World'; 
});
// HOME ROUTE (Uses ProductController)
Route::get('/products', [ProductController::class, 'index']);

Route::get('/users', [UserController::class, 'index']);

// ✅ ADD THIS SECTION
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::get('/product-list', function (ProductService $productService) {
    $data['products'] = $productService->listProducts();
    return view('products.list', $data);
});

Route::get('show-users', [UserController::class, 'show']);

// Service Container
Route::get('/test-container', function (Request $request) {
    return $request->input('key');
});

// Service Providers
Route::get('/test-provider', function (UserService $userService) {
    return $userService->listUsers();
});

// Facades
Route::get('test-facade', function (UserService $userService) {
    return Response::json($userService->listUsers());
});

/*
|--------------------------------------------------------------------------
| Routing -> Parameters
|--------------------------------------------------------------------------
*/

Route::get('/post/{post}/comment/{comment}', function ($post, $comment) {
    return "Post ID: $post, Comment ID: $comment";
});

Route::get('/post/{id}', function ($id) {
    return $id;
})->where('id', '[0-9]+');

Route::get('/search/{search}', function ($search) {
    return $search;
})->where('search', '.*');

// Named Route
Route::get('test/route/sample', function () {
    return route('test-route');
})->name('test-route');

// Middleware Group
Route::middleware(['user-middleware'])->group(function () {

    Route::get('route-middleware-group/first', function () {
        return 'first';
    });

    Route::get('route-middleware-group/second', function () {
        return 'second';
    });

});

// Controller Group
Route::controller(UserController::class)->group(function () {
    Route::get('/users', 'index');
    Route::get('/users/first', 'first');
    Route::get('/users/{id}', 'get');
});

// CSRF Example
Route::get('/token', function () {
    return view('token');
});

Route::post('/token', function (Request $request) {
    return $request->all();
});




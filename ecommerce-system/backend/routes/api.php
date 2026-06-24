Route::get('/products',
[ProductController::class,'index']);


Route::get('/products/{id}',
[ProductController::class,'show']);


Route::get('/categories',
[CategoryController::class,'index']);


Route::middleware('auth:sanctum')
->group(function(){


Route::get('/profile',
'profile');


Route::post('/wishlist',
'add');


});
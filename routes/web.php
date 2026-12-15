<?php
//To Change Port
//php artisan serve --port 8001
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculateController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\MyUserController;
use App\Http\Controllers\UsersController;


//ETOO
use App\Http\Controllers\TrashController;
use App\Models\Blog;

/*Route::prefix('Cerdenia_FINALS')->group(function(){ 
    Route::get('users',[MyUserController::class, 'index'])->name('myusers.index');
    Route::post('users',[MyUserController::class, 'store'])->name('myusers.store');

    Route::get('blogs',[BlogController::class, 'index'])->name('blogs.index');
    Route::get('blogs/create',[BlogController::class, 'create'])->name('blogs.create');
    Route::post('blogs',[BlogController::class, 'store'])->name('blogs.store');
    Route::get('blogs/{blog}/edit', [BlogController::class,'editBlog'])->name('blogs.blogsedit');
    Route::put('blogs/{blog}/edit', [BlogController::class,'updateBlog'])->name('blogs.blogsupdate');
});
*/
//ETOOOO
Route::prefix('CDLWebDevFINALS')->group(function () {
    // Trash routes
    Route::get('/trash', [TrashController::class, 'index'])->name('trash.index');
    Route::post('/restore/user/{id}', [TrashController::class, 'restoreUser'])->name('users.restoreUser');
    Route::post('/delete/user/{id}', [TrashController::class, 'deleteUser'])->name('users.permDeleteUser');
    Route::post('/restore/blog/{id}', [TrashController::class, 'restoreBlog'])->name('blogs.restoreBlog');
    Route::post('/delete/blog/{id}', [TrashController::class, 'deleteBlog'])->name('blogs.permDeleteBlog');

    // 1.1 Users List, Create, Edit & Delete
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'add'])->name('myusers.adduser');
    Route::post('/users/create', [UserController::class, 'submit'])->name('myusers.submituser');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('myusers.edituser');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('myusers.updateuser');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

// 1.3 Blogs List, Cards, Create, Edit, Details, Comment & Delete

    Route::get('/blogs', [BlogController::class, 'index'])->name('cdl.blogs.index');
    Route::get('/blogs/cards', [BlogController::class, 'index'])->name('blogs.blogscards');


    Route::get('/newblogs/blogscreate', [BlogController::class, 'create'])->name('blogs.blogscreate');
    Route::post('/newblogs', [BlogController::class, 'store'])->name('blogs.store');

    Route::get('/blogs/blogsedit/{id}', [BlogController::class, 'editBlog'])->name('blogs.blogsedit');
    Route::put('/blogs/{blog}/edit', [BlogController::class, 'updateBlog'])->name('blogs.blogsupdate');

    Route::get('/blogs/{blog}', [BlogController::class, 'details'])->name('blogs.details');
    Route::post('/blogs/comment/{blog}', [BlogController::class, 'comment'])->name('blogs.comment');

    Route::delete('/blogs/{id}', [BlogController::class, 'destroy'])->name('blogs.destroy');
    Route::delete('/blogs/comment/{id}', [BlogController::class, 'deleteComment'])->name('blogs.deleteComment');

});



Route::fallback(function () {
    return "<h1>404 !!!  Page Not Found !!!</h1>";
});
/*
//create.blade.php
Route::get('/', [PagesController::class, 'create'])->name('create');

//form.blade
Route::get('/form', [PagesController::class, 'form'])->name('form');

//admin.blade.php
Route::get('/admin', [PagesController::class, 'admin'])->name('samplePage');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/sample', [PagesController::class, 'sample']);


//-------------------------------------
//Route::get('/{id}', [UserController::class, 'user']);
//Route is provided by LARAVEL, not PHP

//ROUTE GROUP-=-=--=-=-=-=-=-=
Route::group(['prefix'=>'user'],function(){
Route::get('user/edit/{name}/{id}', [UserController::class, 'editNameId']);
Route::get('/edit/{id}', [UserController::class, 'edit']);
Route::get('/add', [UserController::class, 'addUserView']);
Route::post('/add', [UserController::class, 'addUser'])->name('user.submit');
//---------------------
});

Route::get('users',[UserController::class, 'usersView'])->name('users.list');

Route::get('/back', [UserController::class, 'back']);

//get is a method type / 

//Naming Alias
//It's not good practice to use hardcoded (user/edit/...), instead call the name
//If you go to browser and F12, it's not a hundred lines,
//fall back : running page when url user calls DOES NOT EXIST
Route::fallback(function(){
    return "<img src='/hakir.jpeg' alt='hackerman'>
    <h1>YOU HAVE BEEN HACKED : Fallback Route</h1>
    ";

});


/*Route::fallback(function(){
return redirect()->route('samplePage');//inside rout() we will call an ALIAS

//return -> return to whoever called us

});
// ALIAS -> what we call instead of in case of changing links
/*Auth::routes();
*/


/*
Route::get('/field', function(){
    return view('field');


});
*/

/*
Route::get('field',[CalculateController::class,'index']);//here in brackets which controller we will call
//Intelephense helps us input
//Why 'index' it means retreival or return view by practice, INDEX IS FOR LOADING THE PAGE
Route::post('field', [CalculateController::class,'compute'])->name('compute.submit');//will not error with GET since different REQUEST TIME, and have same URI still
//we create COMPUTE
//ALIAS is compute.submit


Route::get('/logs', [PagesController::class, 'logs'])->name('logs');





Route::get('/admin',function(){
    return "Admin Page";
});

Route::get('/about',function(){
    return view('about');
});


Route::get('/contact',function(){
    return view('contact');
});

Route::get('/useror/{id}',function($id){
    return $id;
});

Route::get('/user/edit/{id}',function($id){
    return "Editing User:".$id;
});

Route::get('/user/edit/{id}/{name}',function($id,$name){
    return $id.$name;
});


Route::prefix('usher')->group(function(){
    Route::get('/edit/{id}',function(){});
        Route::get('/edit/{name}/{id}',function($name,$id){
            return $name.$id;
        });

});

Route::get('user/edit/{id}', function(){})->name('userEdit');

#<a href="/admin">Admin</a>
#11 idk
Route::fallback(function(){
    return "Page not found";
});

Route::get('/',function(){
    return view('home');
});
Route::prefix('admin')->group(function(){
   Route::get('/dashboard',function(){}); 
 Route::get('/users',function(){}); 

});

*/




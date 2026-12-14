<?php

use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;




Route::get('website', [WebsiteController::class, 'pageone'])->name('website.index');
    Route::post('/webadd',[WebsiteController::class,'addUsers'])->name('web.submit');
    Route::get('website/create', [WebsiteController::class, 'pageonecreate'])->name('add');
    Route::get('website/{userId}/edit', [WebsiteController::class, 'pageoneedit'])->name('website.edit');
    Route::put('website/{userId}', [WebsiteController::class, 'updateUser'])->name('website.update'); 
    Route::delete('website/{userId}', [WebsiteController::class, 'moveUserToTrash'])->name('website.destroy');
    Route::get('success',[WebsiteController::class,'pageonenew']);

Route::get('blog', [WebsiteController::class, 'pagetwo'])->name('blogs.index');
    Route::get('blogs/{id}', [WebsiteController::class, 'pagetwoshow'])->name('blogs.show');
    Route::get('blogs/{id}/edit', [WebsiteController::class, 'pagetwoedit'])->name('blogs.edit');
    Route::put('blogs/{id}', [WebsiteController::class, 'updateBlog'])->name('blogs.update');
    Route::delete('blogs/{id}', [WebsiteController::class, 'moveBlogToTrash'])->name('blogs.destroy');
    Route::post('blogs/{id}/comments', [WebsiteController::class, 'storeComment'])->name('blogs.comments.store');
    Route::delete('blogs/{blogId}/comments/{commentId}', [WebsiteController::class, 'moveCommentToTrash'])->name('blogs.comments.destroy');
    Route::get('newblog', [WebsiteController::class, 'pagethree'])->name('blogs.create');
    Route::post('/blogadd',[WebsiteController::class,'addBlog'])->name('blog.submit');

Route::get('trash', [WebsiteController::class, 'pagefour'])->name('trash.index');
    Route::post('trash/users/{id}/restore', [WebsiteController::class, 'restoreTrashUser'])->name('trash.users.restore');
    Route::delete('trash/users/{id}', [WebsiteController::class, 'forceDeleteTrashUser'])->name('trash.users.destroy');
    Route::post('trash/blogs/{id}/restore', [WebsiteController::class, 'restoreTrashBlog'])->name('trash.blogs.restore');
    Route::delete('trash/blogs/{id}', [WebsiteController::class, 'forceDeleteTrashBlog'])->name('trash.blogs.destroy');
    Route::post('trash/comments/{commentId}/restore', [WebsiteController::class, 'restoreTrashComment'])->name('trash.comments.restore');
    Route::delete('trash/comments/{commentId}', [WebsiteController::class, 'forceDeleteTrashComment'])->name('trash.comments.destroy');


<?php
Route::group(['middleware' => ['api', 'jwt.auth'], 'prefix' => 'api'], function () {

    // Loads List page

    Route::get('/comments', ['as' => 'comments.index', 'uses' => 'CommentsController@index', 'middleware'    =>  'can:view,'.\Czone\Core\Comments\Models\Comment::class]);

    // view single comment

    Route::get('comment/{comment_id}', ['as' => 'comments.view', 'uses' => 'CommentsController@view', 'middleware'  =>  'can:edit,'.\Czone\Core\Comments\Models\Comment::class.',comment_id']);

    // update comment

    Route::post('comment/{comment_id}', ['as' => 'comments.update', 'uses' => 'CommentsController@update', 'middleware' =>  'can:edit,'.\Czone\Core\Comments\Models\Comment::class.',comment_id']);

    // Saves comment

    Route::post('/comment', ['as' => 'comments.add', 'uses' =>  'CommentsController@save', 'middleware'  =>  'can:add,'.\Czone\Core\Comments\Models\Comment::class]);

    // Deletes comment

    Route::post('comment/delete/{comment_id}', ['as'  =>  'comments.delete', 'uses'    =>  'CommentsController@delete', 'middleware'    =>  'can:delete,'.\Czone\Core\Comments\Models\Comment::class.',comment_id']);

});
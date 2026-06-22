<?php

use think\facade\Route;

Route::get('api/categories', 'ApiController/categories');
Route::get('api/photos', 'ApiController/photos');
Route::get('api/photo', 'ApiController/photo');
Route::get('api/news/detail', 'ApiController/newsDetail');
Route::get('api/news', 'ApiController/news');
Route::post('api/photo/like', 'ApiController/like');
Route::post('api/photo/favorite', 'ApiController/favorite');
Route::post('api/inquiries', 'ApiController/inquiry');

Route::post('api/admin/upload', 'AdminController/upload');
Route::post('api/admin/category/create', 'AdminController/createCategory');
Route::post('api/admin/category/update', 'AdminController/updateCategory');
Route::post('api/admin/category/delete', 'AdminController/deleteCategory');
Route::post('api/admin/photo/create', 'AdminController/createPhoto');
Route::post('api/admin/photo/update', 'AdminController/updatePhoto');
Route::post('api/admin/photo/delete', 'AdminController/deletePhoto');
Route::post('api/admin/news/create', 'AdminController/createNews');
Route::post('api/admin/news/update', 'AdminController/updateNews');
Route::post('api/admin/news/delete', 'AdminController/deleteNews');

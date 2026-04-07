<?php
use think\facade\Route;

// 公开接口 - 无需认证
Route::group(function () {
    // 登录
    Route::post('admin/login', 'AuthController/login');
    
    // 前台接口 - 注意顺序，带参数的路由要在后面
    Route::get('article-category', 'ArticleCategoryController/index');
    Route::get('article/<id>', 'ArticleController/frontDetail')->pattern(['id' => '\d+']);
    Route::get('article', 'ArticleController/frontList');
    
    Route::get('document-category', 'DocumentCategoryController/index');
    Route::get('document/<id>', 'DocumentController/frontDetail')->pattern(['id' => '\d+']);
    Route::get('document', 'DocumentController/frontTree');
    
    Route::get('seo/<pageKey>', 'SeoController/frontSeo');
    Route::get('page-config/<pageKey>', 'PageConfigController/frontConfig');
});

// 需要认证的接口
Route::group('admin', function () {
    // 认证
    Route::post('logout', 'AuthController/logout');
    Route::get('info', 'AuthController/info');
    
    // 文章管理
    Route::resource('article', 'ArticleController');
    Route::resource('article-category', 'ArticleCategoryController');
    
    // 文档管理
    Route::resource('document', 'DocumentController');
    Route::resource('document-category', 'DocumentCategoryController');
    
    // SEO管理
    Route::get('seo', 'SeoController/index');
    Route::post('seo', 'SeoController/save');
    Route::delete('seo/<pageKey>', 'SeoController/delete');
    
    // 页面配置
    Route::resource('page-config', 'PageConfigController');
    
    // IP管理
    Route::resource('ip-blacklist', 'IpController');
    
    // 上传
    Route::post('upload/image', 'UploadController/image');
    Route::post('upload/file', 'UploadController/file');
})->middleware('jwt');

<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\admin\Homepage;
use App\Http\Controllers\admin\AboutPage;
use App\Http\Controllers\admin\ContactPage;
use App\Http\Controllers\admin\InvestorPage;
use App\Http\Controllers\admin\LifePage;
use App\Http\Controllers\admin\CsrPage;

use App\Http\Controllers\Api\Blog;
use App\Http\Controllers\Api\Solution;
use App\Http\Controllers\Api\Page;
use App\Http\Controllers\Api\Newsroom;
use App\Http\Controllers\Api\Investor;

use App\Http\Controllers\Api\Setting;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('v1')->group(function () {
    Route::prefix('page')->middleware(['check.api.secret'])->group(function () {
        
        Route::get('/setting', [Setting::class, 'api']);
        Route::get('/home', [Homepage::class, 'api']);
        Route::get('/about-us', [AboutPage::class, 'api']);
        Route::get('/contact-us', [ContactPage::class, 'api']);
        Route::post('/contact/enquiry', [ContactPage::class, 'enquiry']);
        Route::post('/newsletter', [ContactPage::class, 'newsletter']);

        Route::prefix('blog')->group(function () {
            Route::get('/', [Blog::class, 'list']);
            Route::get('/cms', [Blog::class, 'cms']);
            Route::get('/{slug}', [Blog::class, 'detail']);
        });

        Route::get('/pages/{slug}', [Page::class, 'index']);

        Route::get('/category/{slug}', [Solution::class, 'category']);
        Route::get('/subcategory/{slug}', [Solution::class, 'subcategory']);
        Route::get('/product/{slug}', [Solution::class, 'product']);

        Route::prefix('newsroom')->group(function () {
            Route::get('/', [Newsroom::class, 'cms']);
            Route::get('/news', [Newsroom::class, 'news']);
            Route::get('/news/{slug}', [Newsroom::class, 'newsDetail']);
            Route::get('/press-release', [Newsroom::class, 'pressRelease']);
            Route::get('/resource-library', [Newsroom::class, 'resourceLibrary']);
        });

        Route::prefix('investor')->group(function () {
            Route::get('/', [InvestorPage::class, 'api']);
            Route::get('/{category}/{subcategory?}', [Investor::class, 'index']);
        });

        Route::prefix('life')->group(function () {
            Route::get('/', [LifePage::class, 'api']);
        });

        Route::prefix('csr')->group(function () {
            Route::get('/', [CsrPage::class, 'api']);
        });

    });
});


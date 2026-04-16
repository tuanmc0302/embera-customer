<?php

use App\Http\Middleware\EnsureAdminTwoFactorAuthenticated;
use App\Http\Middleware\AddSecurityHeaders;
use App\Http\Middleware\EnsureUserHasPermission;
use App\UseCases\News\FindPublishedNewsArticleBySlug;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web_vi.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')
                ->group(base_path('routes/web_en.php'));

            Route::middleware('web')
                ->group(base_path('routes/admin.php'));

            Route::middleware('web')
                ->get('/{slug}', function (string $slug, FindPublishedNewsArticleBySlug $findPublishedNewsArticleBySlug) {
                    abort_if(in_array($slug, ['admin', 'en', 'vi'], true), 404);

                    $article = $findPublishedNewsArticleBySlug->handle($slug);

                    abort_if(! $article, 404);

                    return redirect()->route('frontend.news.show', $article->slug, 301);
                })
                ->where('slug', '[A-Za-z0-9-]+');
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(AddSecurityHeaders::class);

        $middleware->redirectGuestsTo(function (Request $request) {
            if ($request->is('admin') || $request->is('admin/*')) {
                return route('admin.login');
            }

            return route('frontend.home');
        });

        $middleware->redirectUsersTo(function (Request $request) {
            if ($request->is('admin') || $request->is('admin/*')) {
                return route('admin.dashboard');
            }

            return route('frontend.home');
        });

        $middleware->alias([
            'permission' => EnsureUserHasPermission::class,
            'admin.twofactor' => EnsureAdminTwoFactorAuthenticated::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

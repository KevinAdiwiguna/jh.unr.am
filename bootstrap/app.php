<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
        ]);

        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();

/*
|--------------------------------------------------------------------------
| Public directory outside the application folder
|--------------------------------------------------------------------------
|
| On shared hosting (cPanel) the application lives in /home/user/app while
| only the public files sit in public_html. The web server documents that
| folder, so point Laravel's public path there for Vite assets, uploaded
| media, and public_path() helpers.
|
*/
if (! $app->runningInConsole()) {
    $documentRoot = $_SERVER['DOCUMENT_ROOT'] ?? dirname($_SERVER['SCRIPT_FILENAME'] ?? __FILE__);

    if (
        $documentRoot !== ''
        && is_file($documentRoot.'/index.php')
        && realpath($documentRoot) !== realpath($app->basePath())
    ) {
        $app->usePublicPath($documentRoot);
    }
}

return $app;

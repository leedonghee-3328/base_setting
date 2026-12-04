<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Events\DiagnosingHealth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        using: function () {
            Route::get('/up', function () {
                $exception = null;

                try {
                    Event::dispatch(new DiagnosingHealth);
                } catch (\Throwable $e) {
                    if (app()->hasDebugModeEnabled()) {
                        throw $e;
                    }

                    report($e);
                    $exception = $e->getMessage();
                }

                return response($exception ?: 'OK', $exception ? 500 : 200);
            });

            switch (checkUrl()) {
                case 'api':
                    Route::middleware('api')
                        ->prefix('api')
                        ->group(base_path('routes/api.php'));
                    break;

                case 'admin':
                    Route::middleware(['web', 'cryptoDecrypt', 'XSS.defense', 'auth.check'])
                        ->prefix('admin')
                        ->group(base_path('routes/admin.php'));
                    break;

                default:
                    Route::middleware(['web', 'cryptoDecrypt', 'XSS.defense', 'counter'])
                        ->group(base_path('routes/web.php'));
                    break;
            }
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->preventRequestsDuringMaintenance(except: ['/up']);

        $middleware->validateCsrfTokens(except: [
            'inicis/result',
            'kcp/result',
            'event/kcp',
            'nicepay/result',
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\Site\ViewShareMenu::class,
        ]);

        $middleware->alias([
            'auth.check' => \App\Http\Middleware\Site\AuthCheck::class,
            'board.check' => \App\Http\Middleware\Site\BoardCheck::class,
            'workshop.check' => \App\Http\Middleware\Site\WorkshopCheck::class,
            'cryptoDecrypt' => \App\Http\Middleware\Site\CryptoDecrypt::class,
            'XSS.defense' => \App\Http\Middleware\Site\XSSDefense::class,
            'counter' => \App\Http\Middleware\Site\Counter::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (\Throwable $exception, Request $request) {
            if ($exception instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                return notFoundRedirect();
            }

            if ($exception instanceof HttpExceptionInterface) {
                $statusCode = $exception->getStatusCode();

                switch ($statusCode) {
                    case 419:
                        return CSRFRedirect();
                    case 500:
                        return serverRedirect();
                    case 543:
                        return handleCustomRedirect();
                    case 404:
                        break;
                    default:
                        return errorRedirect('back', $statusCode.' ERROR');
                }
            }

            if (!isDev()) {
                return serverRedirect();
            }

            return null;
        });
    })->create();

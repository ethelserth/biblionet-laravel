<?php

declare(strict_types=1);

namespace Ethelserth\BiblionetLaravel;

use Ethelserth\Biblionet\BiblionetClient;
use Ethelserth\Biblionet\Exceptions\BiblionetException;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Psr7\HttpFactory;
use Illuminate\Support\ServiceProvider;

class BiblionetServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/biblionet.php',
            'biblionet'
        );

        $this->app->singleton(BiblionetClient::class, function () {
            $this->validateCredentials();

            $timeout = (int) config('biblionet.timeout');
            $factory = new HttpFactory();

            return new BiblionetClient(
                httpClient: new GuzzleClient(['timeout' => $timeout]),
                requestFactory: $factory,
                streamFactory: $factory,
                username: config('biblionet.username'),
                password: config('biblionet.password'),
            );
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/biblionet.php' => config_path('biblionet.php'),
            ], 'biblionet-config');
        }
    }

    private function validateCredentials(): void
    {
        $username = config('biblionet.username');
        $password = config('biblionet.password');

        if (($username ?? '') === '' || ($password ?? '') === '') {
            throw new BiblionetException(
                'Biblionet credentials are not configured. ' .
                'Set BIBLIONET_USERNAME and BIBLIONET_PASSWORD in your .env file.'
            );
        }
    }
}
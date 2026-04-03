<?php

declare(strict_types=1);

namespace Ethelserth\BiblionetLaravel\Tests;

use Ethelserth\Biblionet\BiblionetClient;
use Ethelserth\Biblionet\Exceptions\BiblionetException;
use Ethelserth\BiblionetLaravel\BiblionetServiceProvider;
use Ethelserth\BiblionetLaravel\Facades\Biblionet;
use Orchestra\Testbench\TestCase;

final class BiblionetServiceProviderTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [BiblionetServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['Biblionet' => Biblionet::class];
    }

    // -------------------------------------------------------------------------
    // Config
    // -------------------------------------------------------------------------

    public function test_config_is_merged_with_defaults(): void
    {
        $this->assertSame('', config('biblionet.username'));
        $this->assertSame('', config('biblionet.password'));
        $this->assertSame(30, config('biblionet.timeout'));
    }

    public function test_config_values_can_be_overridden(): void
    {
        config(['biblionet.username' => 'testuser']);
        config(['biblionet.timeout'  => 60]);

        $this->assertSame('testuser', config('biblionet.username'));
        $this->assertSame(60, config('biblionet.timeout'));
    }

    public function test_config_is_publishable(): void
    {
        $this->artisan('vendor:publish', [
            '--tag'      => 'biblionet-config',
            '--provider' => BiblionetServiceProvider::class,
        ])->assertSuccessful();

        $this->assertFileExists(config_path('biblionet.php'));
    }

    // -------------------------------------------------------------------------
    // Container binding
    // -------------------------------------------------------------------------

    public function test_client_is_bound_in_container(): void
    {
        $this->assertTrue($this->app->bound(BiblionetClient::class));
    }

    public function test_client_resolves_as_singleton(): void
    {
        config([
            'biblionet.username' => 'testuser',
            'biblionet.password' => 'testpsw',
        ]);

        $first  = $this->app->make(BiblionetClient::class);
        $second = $this->app->make(BiblionetClient::class);

        $this->assertSame($first, $second);
    }

    public function test_client_resolves_as_correct_instance(): void
    {
        config([
            'biblionet.username' => 'testuser',
            'biblionet.password' => 'testpsw',
        ]);

        $this->assertInstanceOf(
            BiblionetClient::class,
            $this->app->make(BiblionetClient::class)
        );
    }

    // -------------------------------------------------------------------------
    // Credential validation — Option C
    // -------------------------------------------------------------------------

    public function test_missing_username_throws_on_resolution(): void
    {
        $this->expectException(BiblionetException::class);
        $this->expectExceptionMessageMatches('/BIBLIONET_USERNAME/');

        config([
            'biblionet.username' => '',
            'biblionet.password' => 'testpsw',
        ]);

        $this->app->make(BiblionetClient::class);
    }

    public function test_missing_password_throws_on_resolution(): void
    {
        $this->expectException(BiblionetException::class);
        $this->expectExceptionMessageMatches('/BIBLIONET_PASSWORD/');

        config([
            'biblionet.username' => 'testuser',
            'biblionet.password' => '',
        ]);

        $this->app->make(BiblionetClient::class);
    }

    public function test_app_boots_cleanly_without_credentials(): void
    {
        // Credentials are missing but we never resolve the client.
        // The application should boot without throwing any exception.
        config([
            'biblionet.username' => '',
            'biblionet.password' => '',
        ]);

        // Reaching this assertion means the app booted cleanly.
        $this->assertTrue($this->app->bound(BiblionetClient::class));
    }

    // -------------------------------------------------------------------------
    // Facade
    // -------------------------------------------------------------------------

    public function test_facade_resolves_correct_instance(): void
    {
        config([
            'biblionet.username' => 'testuser',
            'biblionet.password' => 'testpsw',
        ]);

        $this->assertInstanceOf(
            BiblionetClient::class,
            Biblionet::getFacadeRoot()
        );
    }
}
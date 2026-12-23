<?php

namespace Tests;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\ParallelTesting;

abstract class TestCase extends BaseTestCase
{
    protected $seed = true;

    public function createApplication(): Application
    {
        $app = parent::createApplication();
        $driver = config('database.default');
        if (! $app->environment('testing') || ! in_array($driver, ['mysql', 'mariadb'], true)
            || $app['db']->connection()->getDatabaseName() !== 'eduardo_test') {
            throw new \RuntimeException('Dedicated MySQL or MariaDB test database required');
        }

        $server = $app['db']->connection()->selectOne('SELECT DATABASE() AS db_name, VERSION() AS db_version');
        if ($server->db_name !== 'eduardo_test' || str_contains($server->db_version, 'MariaDB') !== ($driver === 'mariadb')) {
            throw new \RuntimeException('Test server does not match the requested database and driver');
        }

        // Keep Storage::fake() files separate when both suites share a checkout.
        if (! ParallelTesting::token()) {
            ParallelTesting::resolveTokenUsing(static fn (): string => $driver);
        }

        return $app;
    }
}

<?php

namespace DynamikaSolucoesWeb\Menu\Tests;

use DynamikaSolucoesWeb\Menu\MenuServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [MenuServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('cache.default', 'array');
        $app['config']->set('app.debug', false);
    }
}

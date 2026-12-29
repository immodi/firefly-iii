<?php

namespace Tests\unit;

use FireflyIII\Support\Facades\AppConfiguration;
use Tests\integration\TestCase;

class RoutesListTest extends TestCase
{
    public function test_route_list_command_executes_successfully(): void
    {
        AppConfiguration::set('enable_exchange_rates', false);

        $this->artisan('route:list', ['--path' => 'exchange-rates'])
            ->expectsOutputToContain('exchange-rates.index')
            ->assertExitCode(0);
    }
}

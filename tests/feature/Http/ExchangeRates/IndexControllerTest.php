<?php

namespace Tests\feature\Http\ExchangeRates;

use FireflyIII\Support\Facades\AppConfiguration;
use Tests\integration\TestCase;

class IndexControllerTest extends TestCase
{
    public function test_exchange_rates_disabled(): void
    {
        AppConfiguration::set('enable_exchange_rates', false);
        $user = $this->createAuthenticatedUser();

        $response = $this->actingAs($user)->get('/exchange-rates');
        $response->assertStatus(404);
    }

    public function test_exchange_rates_enabled(): void
    {
        AppConfiguration::set('enable_exchange_rates', true);
        $user = $this->createAuthenticatedUser();

        $response = $this->actingAs($user)->get('/exchange-rates');
        $response->assertStatus(200);
    }

    public function test_exchange_rates_enabled_non_authed(): void
    {
        AppConfiguration::set('enable_exchange_rates', true);

        $response = $this->get('/exchange-rates');

        $response->assertRedirect();
    }

    public function test_exchange_rates_disabled_non_authed(): void
    {
        AppConfiguration::set('enable_exchange_rates', false);

        $response = $this->get('/exchange-rates');

        $response->assertRedirect();
    }
}

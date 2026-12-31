<?php

namespace Tests\Feature;

use Tests\TestCase;

class CheckProductionReadinessTest extends TestCase
{
    public function test_command_reports_pending_items_in_non_production_environment(): void
    {
        $this->artisan('app:check-production')
            ->expectsOutputToContain('Revisión de preparación para producción')
            ->expectsOutputToContain('APP_ENV es production')
            ->assertFailed();
    }
}

<?php

namespace PluginTests;

use Tchoblond59\SSCompteur\Models\SSCompteur;

class PluginTest extends TestCase
{
    public function testMeterIsProjectedByTheHostDashboard(): void
    {
        $widget = $this->widget($this->sensor(SSCompteur::class));
        $this->withoutVite()->get('/dashboard/show/'.$widget->dashboard_id)
            ->assertOk()->assertViewHas('page', fn ($page) =>
                $page['props']['widgets'][0]['kind'] === 'meter'
                && $page['props']['widgets'][0]['settings'] === '/widget/SSCompteur/'.$widget->id);
    }

    public function testAnonymousSettingsAreProtected(): void
    {
        $this->get('/widget/SSCompteur/1')->assertRedirect('/login');
    }
}

<?php

namespace PluginTests;

use Tchoblond59\SSCompteur\Models\SSCompteur;

class PluginTest extends TestCase
{
    public function testMeterIsProjectedByTheHostDashboard(): void
    {
        $widget = $this->widget($this->sensor(\Tchoblond59\SSCompteur\SSCompteurPlugin::TYPE));
        $this->withoutVite()->get('/dashboard/show/'.$widget->dashboard_id)
            ->assertOk()->assertViewHas('page', fn ($page) =>
                $page['props']['widgets'][0]['kind'] === 'meter'
                && $page['props']['widgets'][0]['settings'] === '/widget/SSCompteur/'.$widget->id);
    }

    public function testNativeMeterAcceptsOnlyConfiguredEnergyReadings(): void
    {
        config(['plugins.meter_price' => 0.25, 'plugins.meter_type' => 18]);
        $sensor = $this->sensor(\Tchoblond59\SSCompteur\SSCompteurPlugin::TYPE);
        $widget = $this->widget($sensor);
        $device = app(\App\Devices\DeviceRegistry::class)->resolve($sensor);
        $this->assertSame(0.0, $device->state()->state['kwh']);
        foreach ([[1, 1, 18, '2'], [1, 1, 18, '1.5'], [2, 1, 18, '5'], [1, 0, 18, '6'], [1, 1, 17, '8']] as [$child, $command, $type, $value]) {
            $frame = new \App\Mqtt\MSMessage();
            $frame->fromScratch(42, $child, $command, 0, $type);
            $frame->setMessage($value);
            event(new \App\Events\MSMessageEvent($frame));
        }
        $this->assertDatabaseCount('sscompteur_history', 2);
        $this->assertSame(['kwh' => 3.5, 'cost' => 0.88], $device->state()->state);
        $this->withoutVite()->get('/widget/SSCompteur/'.$widget->id)->assertOk();
        app(\App\Plugins\PluginManager::class)->discover();
        $this->get('/widget/SSCompteur/'.$widget->id)->assertForbidden();
    }

    public function testStatisticsSeparateMetersAndYears(): void
    {
        $sensor = $this->sensor(\Tchoblond59\SSCompteur\SSCompteurPlugin::TYPE);
        $other = $this->sensor(\Tchoblond59\SSCompteur\SSCompteurPlugin::TYPE, 2);
        foreach ([[$sensor, '2025-01-01', 2], [$sensor, '2026-01-01', 4], [$other, '2026-01-01', 90]] as [$meter, $date, $value]) {
            \Illuminate\Support\Facades\DB::table('sscompteur_history')->insert([
                'sensor_id' => $meter->id, 'created_at' => $date, 'kwh' => $value, 'prix' => $value / 2,
            ]);
        }
        $stats = \Tchoblond59\SSCompteur\Models\SSCompteurHistory::getStats($sensor->id);
        $this->assertSame(3.0, (float) $stats['avg_kwh_by_month']);
        $this->assertSame(1.5, (float) $stats['avg_prix_by_day']);
        $days = \Tchoblond59\SSCompteur\Models\SSCompteurHistory::avgKwhByDayOfWeek($sensor->id);
        $this->assertEquals(6, array_sum(array_column($days, 'avg_kwh_by_day_of_week')));
    }

    public function testAnonymousSettingsAreProtected(): void
    {
        $this->get('/widget/SSCompteur/1')->assertRedirect('/login');
    }

    public function testFrameDescriptionRequiresASetMessage(): void
    {
        $plugin = new \Tchoblond59\SSCompteur\SSCompteurPlugin();
        $frame = fn (int $command) => new \LaraHome\Contracts\Messages\MessageFrame(
            1, 2, $command, 18, 0, '0', $plugin::TYPE
        );
        self::assertSame('Énergie de 0 kWh', $plugin->describeMessage($frame(1))?->title);
        self::assertNull($plugin->describeMessage($frame(2)));
    }
}

<?php

namespace Tchoblond59\SSCompteur;

use LaraHome\Contracts\Data\PluginDefinition;
use LaraHome\Contracts\Data\WidgetDefinition;
use LaraHome\Contracts\Plugins\ProvidesSettings;
use LaraHome\Contracts\Plugins\ProvidesMessageHandlers;
use LaraHome\Contracts\Widgets\ProvidesWidgets;

final class SSCompteurPlugin implements ProvidesWidgets, ProvidesSettings, ProvidesMessageHandlers
{
    public const ID = 'tchoblond59/sscompteur';
    public const TYPE = self::ID.':meter';

    public function definition(): PluginDefinition
    {
        return new PluginDefinition(self::ID, 'SSCompteur', 'Énergie du mois MySensors');
    }

    public function devices(): array
    {
        return ['meter' => EnergyMeter::class];
    }

    public function widgets(): array
    {
        return [new WidgetDefinition('meter', 'Énergie du mois', 'energy', stateKey: 'kwh')];
    }

    public function settingsRoutes(): array
    {
        return ['meter' => 'settings.'.self::TYPE];
    }

    public function messageHandlers(): array
    {
        return [EventListener\SSCompteurEventListener::class];
    }
}

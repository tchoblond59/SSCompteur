<?php

namespace Tchoblond59\SSCompteur;

use LaraHome\Contracts\Data\PluginDefinition;
use LaraHome\Contracts\Data\WidgetDefinition;
use LaraHome\Contracts\Plugins\ProvidesSettings;
use LaraHome\Contracts\Messages\MessageDescription;
use LaraHome\Contracts\Messages\MessageFrame;
use LaraHome\Contracts\Messages\MessageMatch;
use LaraHome\Contracts\Plugins\ProvidesMessageDescriptions;
use LaraHome\Contracts\Plugins\ProvidesMessageHandlers;
use LaraHome\Contracts\Widgets\ProvidesWidgets;

final class SSCompteurPlugin implements ProvidesMessageDescriptions, ProvidesWidgets, ProvidesSettings, ProvidesMessageHandlers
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

    public function describeMessage(MessageFrame $frame): ?MessageDescription
    {
        if ($frame->command !== 1 || $frame->deviceType !== self::TYPE) {
            return null;
        }

        $title = $frame->type === config('plugins.meter_type', 18)
            && is_numeric($frame->value) && is_finite((float) $frame->value)
            ? "Énergie de {$frame->value} kWh" : null;

        return $title === null ? null : new MessageDescription(
            $title,
            MessageMatch::AssociatedSensor,
            'zap',
        );
    }
}

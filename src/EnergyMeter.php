<?php

namespace Tchoblond59\SSCompteur;

use LaraHome\Contracts\Devices\BatchStateProvider;
use App\Sensor;
use Illuminate\Support\Collection;
use LaraHome\Contracts\Data\DeviceState;
use LaraHome\Contracts\Devices\HasState;
use Tchoblond59\SSCompteur\Models\SSCompteurHistory;

final readonly class EnergyMeter implements HasState, BatchStateProvider
{
    public function __construct(private Sensor $sensor, private ?Collection $readings = null) {}

    public function id(): string
    {
        return (string) $this->sensor->id;
    }

    public static function readings(array $sensorIds): iterable
    {
        return SSCompteurHistory::monthlyTotals($sensorIds);
    }

    public function state(): DeviceState
    {
        $rows = $this->readings ?? self::readings([$this->sensor->id]);
        $total = $rows->get($this->sensor->id);

        return new DeviceState($this->id(), [
            'kwh' => (float) ($total?->kwh ?? 0),
            'cost' => round((float) ($total?->prix ?? 0), 2),
        ]);
    }
}

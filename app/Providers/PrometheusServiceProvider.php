<?php

namespace App\Providers;

use HMS\Prometheus\Collectors\Gatekeeper\DoorCollector;
use HMS\Prometheus\Collectors\Governance\MeetingCollector;
use HMS\Prometheus\Collectors\Instrumentation\BarometricPressureCollector;
use HMS\Prometheus\Collectors\Instrumentation\HumidityCollector;
use HMS\Prometheus\Collectors\Instrumentation\LightLevelCollector;
use HMS\Prometheus\Collectors\Instrumentation\MacAddressCountCollector;
use HMS\Prometheus\Collectors\Instrumentation\SensorBatteryCollector;
use HMS\Prometheus\Collectors\Instrumentation\ServiceCollector;
use HMS\Prometheus\Collectors\Instrumentation\TemperatureCollector;
use HMS\Prometheus\Collectors\SpaceOpenCollector;
use HMS\Prometheus\Collectors\Statistics\BoxUsageCollector;
use HMS\Prometheus\Collectors\Statistics\MembersshipStatisticsCollector;
use HMS\Prometheus\Collectors\Statistics\ToolUsageCollector;
use HMS\Prometheus\Collectors\Phones\PhoneCollector;
use Illuminate\Support\ServiceProvider;
use Spatie\Prometheus\Collectors\Horizon\CurrentMasterSupervisorCollector;
use Spatie\Prometheus\Collectors\Horizon\CurrentProcessesPerQueueCollector;
use Spatie\Prometheus\Collectors\Horizon\CurrentWorkloadCollector;
use Spatie\Prometheus\Collectors\Horizon\FailedJobsPerHourCollector;
use Spatie\Prometheus\Collectors\Horizon\HorizonStatusCollector;
use Spatie\Prometheus\Collectors\Horizon\JobsPerMinuteCollector;
use Spatie\Prometheus\Collectors\Horizon\RecentJobsCollector;
use Spatie\Prometheus\Facades\Prometheus;

class PrometheusServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->registerHorizonCollectors();
    }

    public function boot(): void
    {
        /*
         * Add HMS collectors here so that the RepositoryServiceProvider has done its thing
         */
        Prometheus::registerCollectorClasses([
            SpaceOpenCollector::class,
            DoorCollector::class,
        ]);

        $this->registerInstrumentaionCollectors();
        $this->registerStatisticsCollectors();
        $this->registerPhonesCollectors();
    }

    public function registerHorizonCollectors(): self
    {
        Prometheus::registerCollectorClasses([
            CurrentMasterSupervisorCollector::class,
            CurrentProcessesPerQueueCollector::class,
            CurrentWorkloadCollector::class,
            FailedJobsPerHourCollector::class,
            HorizonStatusCollector::class,
            JobsPerMinuteCollector::class,
            RecentJobsCollector::class,
        ]);

        return $this;
    }

    public function registerInstrumentaionCollectors(): self
    {
        Prometheus::registerCollectorClasses([
            BarometricPressureCollector::class,
            HumidityCollector::class,
            LightLevelCollector::class,
            MacAddressCountCollector::class,
            SensorBatteryCollector::class,
            ServiceCollector::class,
            TemperatureCollector::class,
        ]);

        return $this;
    }

    public function registerStatisticsCollectors(): self
    {
        Prometheus::registerCollectorClasses([
            BoxUsageCollector::class,
            MeetingCollector::class,
            MembersshipStatisticsCollector::class,
            ToolUsageCollector::class,
        ]);

        return $this;
    }

    public function registerPhonesCollectors(): self
    {
        Prometheus::registerCollectorClasses([
            PhoneCollector::class,
        ]);

        return $this;
    }
}

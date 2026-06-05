<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Event;
use AlertMetrics\MetricsAggregator;
use AlertMetrics\SubscriberResolver;
use AlertMetrics\EngagementScorer;
use AlertMetrics\DigestScheduler;
use AlertMetrics\Events\DigestScheduled;
use AlertMetrics\Listeners\CalculateDigestWindow;
use AlertMetrics\Listeners\GenerateDigestId;
use AlertMetrics\Listeners\AssignDigestPriority;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(MetricsAggregator::class, function ($app) {
            return new MetricsAggregator();
        });

        $this->app->singleton(SubscriberResolver::class, function ($app) {
            return new SubscriberResolver();
        });

        $this->app->singleton(EngagementScorer::class, function ($app) {
            return new EngagementScorer();
        });

        $this->app->singleton(DigestScheduler::class, function ($app) {
            return new DigestScheduler(
                $app->make(MetricsAggregator::class),
                $app->make(EngagementScorer::class)
            );
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);

        $this->registerMetricsEventListeners();
    }

    /**
     * Register the event listeners for the metrics system.
     */
    protected function registerMetricsEventListeners(): void
    {
        $listen = [
            DigestScheduled::class => [
                GenerateDigestId::class,
                CalculateDigestWindow::class,
                AssignDigestPriority::class,
            ],
        ];

        foreach ($listen as $event => $listeners) {
            foreach ($listeners as $listener) {
                Event::listen($event, $listener);
            }
        }
    }
}


<?php

namespace App\Core;

use App\Http\Request;
use App\Support\Config;

class App
{
    private Container $container;
    private Config $config;

    public function __construct(Config $config, ?Container $container = null)
    {
        $this->config = $config;
        $this->container = $container ?? new Container();

        $this->registerBaseBindings();
    }

    public static function boot(array $config): self
    {
        return new self(new Config($config));
    }

    private function registerBaseBindings(): void
    {
        $this->container->instance(self::class, $this);
        $this->container->instance(Container::class, $this->container);
        $this->container->instance(Config::class, $this->config);

        $this->container->singleton(View::class, function (Container $container): View {
            $app = $container->make(App::class);
            $path = $app->config('view.path', __DIR__ . '/../Views');

            return new View($app, $path);
        });

        $this->container->singleton(Request::class, fn (): Request => Request::capture());
    }

    public function make(string $abstract): mixed
    {
        return $this->container->make($abstract);
    }

    public function config(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $this->config;
        }

        return $this->config->get($key, $default);
    }

    public function container(): Container
    {
        return $this->container;
    }
}

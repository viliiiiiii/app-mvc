<?php

namespace App\Core;

use Closure;
use ReflectionClass;
use ReflectionException;
use RuntimeException;

class Container
{
    /** @var array<string, array{factory: Closure, shared: bool}> */
    private array $bindings = [];

    /** @var array<string, mixed> */
    private array $instances = [];

    public function bind(string $abstract, Closure $factory, bool $shared = false): void
    {
        $this->bindings[$abstract] = [
            'factory' => $factory,
            'shared' => $shared,
        ];
    }

    public function singleton(string $abstract, Closure $factory): void
    {
        $this->bind($abstract, $factory, true);
    }

    public function instance(string $abstract, mixed $instance): void
    {
        $this->instances[$abstract] = $instance;
    }

    public function make(string $abstract): mixed
    {
        if (isset($this->instances[$abstract])) {
            return $this->instances[$abstract];
        }

        if (isset($this->bindings[$abstract])) {
            $factory = $this->bindings[$abstract]['factory'];
            $object = $factory($this);

            if ($this->bindings[$abstract]['shared']) {
                $this->instances[$abstract] = $object;
            }

            return $object;
        }

        if (!class_exists($abstract)) {
            throw new RuntimeException("Cannot resolve dependency: {$abstract}");
        }

        try {
            $reflection = new ReflectionClass($abstract);
        } catch (ReflectionException $exception) {
            throw new RuntimeException("Cannot reflect class: {$abstract}", 0, $exception);
        }

        if (!$reflection->isInstantiable()) {
            throw new RuntimeException("Class {$abstract} is not instantiable");
        }

        $constructor = $reflection->getConstructor();
        if (!$constructor) {
            $object = new $abstract();
            return $this->storeInstanceIfShared($abstract, $object);
        }

        $dependencies = [];
        foreach ($constructor->getParameters() as $parameter) {
            $type = $parameter->getType();
            if (!$type || $type->isBuiltin()) {
                if ($parameter->isDefaultValueAvailable()) {
                    $dependencies[] = $parameter->getDefaultValue();
                    continue;
                }

                throw new RuntimeException('Unresolvable dependency [' . $parameter->getName() . '] in class ' . $abstract);
            }

            $dependencies[] = $this->make($type->getName());
        }

        $object = $reflection->newInstanceArgs($dependencies);

        return $this->storeInstanceIfShared($abstract, $object);
    }

    private function storeInstanceIfShared(string $abstract, mixed $instance): mixed
    {
        if (isset($this->bindings[$abstract]) && $this->bindings[$abstract]['shared']) {
            $this->instances[$abstract] = $instance;
        }

        return $instance;
    }
}

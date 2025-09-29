<?php
declare(strict_types=1);

namespace MVC\Core;

/**
 * Configuration management class
 */
class Config
{
    private array $config;

    /**
     * @param string $file Path to config file
     */
    public function __construct(string $file)
    {
        $this->config = require $file;
    }

    /**
     * Get configuration value by key
     * @param string $key Configuration key
     * @param mixed $default Default value if key not found
     * @return mixed
     */
    public function get(string $key, $default = null)
    {
        $keys = explode('.', $key);
        $value = $this->config;
        foreach ($keys as $k) {
            if (!isset($value[$k])) {
                return $default;
            }
            $value = $value[$k];
        }
        return $value;
    }
}
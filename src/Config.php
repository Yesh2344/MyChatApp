<?php
declare(strict_types=1);

namespace MyChatApp;

use Dotenv\Dotenv;
use RuntimeException;

/**
 * Simple wrapper around vlucas/phpdotenv to provide typed access.
 */
final class Config
{
    /** @var array<string,string> */
    private array $values = [];

    private function __construct(array $values)
    {
        $this->values = $values;
    }

    /**
     * Load configuration from a .env file.
     *
     * @param string $path Path to the directory containing .env
     *
     * @throws RuntimeException if the .env file cannot be read
     */
    public static function load(string $path): self
    {
        if (!is_dir($path) || !is_readable($path)) {
            throw new RuntimeException("Configuration directory '{$path}' is not readable.");
        }

        $dotenv = Dotenv::createImmutable($path);
        $dotenv->load();

        $values = $_ENV;
        return new self($values);
    }

    /**
     * Retrieve a configuration value.
     *
     * @param string $key     The environment variable name
     * @param mixed  $default Default value if key is missing
     *
     * @return mixed
     */
    public function get(string $key, $default = null)
    {
        return $this->values[$key] ?? $default;
    }
}
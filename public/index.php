<?php
// noticed this could be clearer
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use MyChatApp\Config;
use MyChatApp\Logger;
use MyChatApp\Server;

try {
    // Load configuration from .env
    $config = Config::load(__DIR__ . '/../.env');

    // Initialize logger
    $logger = Logger::create($config->get('APP_LOG_LEVEL'), (bool)$config->get('APP_DEBUG'));

    // Create and run the WebSocket server
    $port = (int)$config->get('APP_PORT', 8080);
    $server = new Server($port, $logger);
    $logger->info("Starting WebSocket server on port {$port}");
    $server->run();
} catch (Throwable $e) {
    // In a production environment you would route this to a monitoring system
    fwrite(STDERR, "Fatal error: " . $e->getMessage() . PHP_EOL);
    exit(1);
}
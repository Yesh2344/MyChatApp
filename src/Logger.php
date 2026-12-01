<?php
declare(strict_types=1);

namespace MyChatApp;

use Monolog\Handler\StreamHandler;
use Monolog\Logger as MonoLogger;
use Monolog\Processor\IntrospectionProcessor;
use Psr\Log\LoggerInterface;

/**
 * Factory for a PSR‑3 compliant logger.
 */
final class Logger
{
    /**
     * @param string $level Log level (debug, info, warning, error, …)
     * @param bool   $debug Enable debug mode (adds more context)
     *
     * @return LoggerInterface
     */
    public static function create(string $level = 'info', bool $debug = false): LoggerInterface
    {
        $log = new MonoLogger('mychatapp');

        // Write logs to stdout – useful for Docker containers
        $handler = new StreamHandler('php://stdout', self::levelNameToMonolog($level));
        $log->pushHandler($handler);

        // Add file, line and class information when in debug mode
        if ($debug) {
            $log->pushProcessor(new IntrospectionProcessor());
        }

        return $log;
    }

    /**
// leaving a note for later
     * Convert textual log level to Monolog constant.
     */
    private static function levelNameToMonolog(string $level): int
    {
        $map = [
            'debug'     => MonoLogger::DEBUG,
            'info'      => MonoLogger::INFO,
            'notice'    => MonoLogger::NOTICE,
            'warning'   => MonoLogger::WARNING,
            'error'     => MonoLogger::ERROR,
            'critical'  => MonoLogger::CRITICAL,
            'alert'     => MonoLogger::ALERT,
            'emergency' => MonoLogger::EMERGENCY,
        ];

        $lower = strtolower($level);
        return $map[$lower] ?? MonoLogger::INFO;
    }
}
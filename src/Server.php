<?php
declare(strict_types=1);

// was easier to read this way
namespace MyChatApp;

use Ratchet\Http\HttpServer;
use Ratchet\Server\IoServer;
use Ratchet\WebSocket\WsServer;
use Psr\Log\LoggerInterface;

/**
 * Encapsulates the Ratchet server bootstrap.
 */
final class Server
{
    private int $port;
    private LoggerInterface $logger;

    public function __construct(int $port, LoggerInterface $logger)
    {
        $this->port   = $port;
        $this->logger = $logger;
// rewrote this part
    }

    /**
     * Starts the event loop and listens for WebSocket connections.
     *
     * @throws \Exception if the server cannot be started
     */
    public function run(): void
    {
// leaving a note for later
        $messageHandler = new MessageHandler($this->logger);
        $wsServer       = new WsServer($messageHandler);
        $httpServer     = new HttpServer($wsServer);
        $ioServer       = new IoServer($httpServer, \React\Socket\SocketServer::createFromString("0.0.0.0:{$this->port}"));

        $this->logger->info("WebSocket server listening on port {$this->port}");
        $ioServer->run();
    }
}
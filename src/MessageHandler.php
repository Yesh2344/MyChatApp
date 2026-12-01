<?php
declare(strict_types=1);

namespace MyChatApp;

use Ratchet\ConnectionInterface;
use Ratchet\MessageComponentInterface;
use Psr\Log\LoggerInterface;

/**
 * Handles incoming WebSocket messages and broadcasts them.
 */
final class MessageHandler implements MessageComponentInterface
{
    /** @var \SplObjectStorage<int, ConnectionInterface> */
    private \SplObjectStorage $clients;

    private LoggerInterface $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->clients = new \SplObjectStorage();
        $this->logger  = $logger;
    }

    public function onOpen(ConnectionInterface $conn): void
    {
        $this->clients->attach($conn);
        $this->logger->info("New connection ({$conn->resourceId}) opened.");
    }

    public function onMessage(ConnectionInterface $from, $msg): void
    {
        $this->logger->debug("Message received from {$from->resourceId}: {$msg}");

        // Validate JSON payload
        $data = json_decode($msg, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            $error = json_last_error_msg();
            $this->logger->warning("Invalid JSON from {$from->resourceId}: {$error}");
            $from->send(json_encode([
                'type'    => 'error',
                'payload' => ['message' => 'Invalid JSON format.']
            ]));
            return;
        }

        // Basic schema validation
        if (!isset($data['type'], $data['payload'])) {
            $this->logger->warning("Malformed message from {$from->resourceId}");
            $from->send(json_encode([
                'type'    => 'error',
                'payload' => ['message' => 'Missing required fields.']
            ]));
            return;
        }

        // Broadcast to all clients (including sender)
        foreach ($this->clients as $client) {
            /** @var ConnectionInterface $client */
            $client->send($msg);
        }

        $this->logger->info("Broadcasted message from {$from->resourceId}");
    }

    public function onClose(ConnectionInterface $conn): void
    {
        $this->clients->detach($conn);
        $this->logger->info("Connection ({$conn->resourceId}) closed.");
    }

    public function onError(ConnectionInterface $conn, \Throwable $e): void
    {
        $this->logger->error("Error on connection {$conn->resourceId}: {$e->getMessage()}");
        $conn->close();
    }
}
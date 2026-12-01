<?php
declare(strict_types=1);

namespace MyChatApp\Tests;

use MyChatApp\MessageHandler;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use Ratchet\ConnectionInterface;

/**
 * Unit tests for MessageHandler.
 */
final class MessageHandlerTest extends TestCase
{
    /** @var LoggerInterface&MockObject */
    private $logger;

    /** @var MessageHandler */
    private $handler;

    protected function setUp(): void
    {
        $this->logger  = $this->createMock(LoggerInterface::class);
        $this->handler = new MessageHandler($this->logger);
    }

    public function testOnOpenAttachesClient(): void
    {
        $conn = $this->createMock(ConnectionInterface::class);
        $conn->resourceId = 1;

        $this->logger->expects($this->once())
            ->method('info')
            ->with($this->stringContains('opened'));

        $this->handler->onOpen($conn);
        // No direct way to assert internal storage; rely on no exception + logger call
        $this->assertTrue(true);
    }

    public function testInvalidJsonProducesErrorMessage(): void
    {
        $conn = $this->createMock(ConnectionInterface::class);
        $conn->resourceId = 2;
        $conn->expects($this->once())
            ->method('send')
            ->with($this->callback(function (string $payload) {
                $data = json_decode($payload, true);
                return $data['type'] === 'error' && $data['payload']['message'] === 'Invalid JSON format.';
            }));

        $this->logger->expects($this->once())
            ->method('warning')
            ->with($this->stringContains('Invalid JSON'));

        $this->handler->onMessage($conn, 'not a json');
    }

    public function testValidMessageIsBroadcastToAllClients(): void
    {
        // Prepare two mock connections
        $conn1 = $this->createMock(ConnectionInterface::class);
        $conn1->resourceId = 1;
        $conn2 = $this->createMock(ConnectionInterface::class);
        $conn2->resourceId = 2;

        // Simulate opening both connections
        $this->handler->onOpen($conn1);
        $this->handler->onOpen($conn2);

        // Expect both connections to receive the same message
        $expected = json_encode(['type' => 'message', 'payload' => ['text' => 'hi']]);

        $conn1->expects($this->once())
            ->method('send')
            ->with($expected);
        $conn2->expects($this->once())
            ->method('send')
            ->with($expected);

        $this->handler->onMessage($conn1, $expected);
    }
}
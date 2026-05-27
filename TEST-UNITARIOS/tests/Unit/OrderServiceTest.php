<?php

use PHPUnit\Framework\TestCase;

class OrderServiceTest extends TestCase
{
    private $repositoryMock;
    private $notificationMock;
    private OrderService $orderService;

    protected function setUp(): void
    {
        $this->repositoryMock = $this->createMock(IInventoryRepository::class);
        $this->notificationMock = $this->createMock(INotificationService::class);
        
        $this->orderService = new OrderService($this->repositoryMock, $this->notificationMock);
    }

    public function test_placeOrder_ValidOrder_DecreasesStockAndSendsNotification(): void
    {
        $this->repositoryMock->method('getStock')->willReturn(10);
        
        $this->repositoryMock->expects($this->once())
            ->method('decreaseStock')
            ->with(101, 2);

        $this->notificationMock->expects($this->once())
            ->method('sendConfirmation');

        $result = $this->orderService->placeOrder(1, 101, 2);

        $this->assertEquals('confirmed', $result['status']);
        $this->assertEquals(2, $result['quantity']);
    }

    public function test_placeOrder_InsufficientStock_ThrowsException(): void
    {
        $this->repositoryMock->method('getStock')->willReturn(5);

        $this->repositoryMock->expects($this->never())
            ->method('decreaseStock');

        $this->expectException(InsufficientStockError::class);

        $this->orderService->placeOrder(1, 101, 10);
    }

    public function test_placeOrder_InvalidQuantity_ThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->orderService->placeOrder(1, 101, 0);
    }

    public function test_placeOrder_OnSuccess_NotificationServiceCalledOnce(): void
    {
        $userId = 1;
        $productId = 101;
        $quantity = 3;

        $this->repositoryMock->method('getStock')->willReturn(20);

        $this->notificationMock->expects($this->once())
            ->method('sendConfirmation')
            ->with($this->equalTo($userId), $this->stringContains(''));

        $this->orderService->placeOrder($userId, $productId, $quantity);
    }
}
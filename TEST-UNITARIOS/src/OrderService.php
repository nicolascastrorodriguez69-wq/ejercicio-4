<?php

class OrderService
{
    private IInventoryRepository $repository;
    private INotificationService $notification;

    public function __construct(IInventoryRepository $repository, INotificationService $notification)
    {
        $this->repository = $repository;
        $this->notification = $notification;
    }

    public function placeOrder(int $userId, int $productId, int $quantity): array
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException("La cantidad debe ser mayor a cero.");
        }

        $currentStock = $this->repository->getStock($productId);

        if ($currentStock < $quantity) {
            throw new InsufficientStockError("Stock insuficiente para el producto.");
        }

        $this->repository->decreaseStock($productId, $quantity);
        
        $orderId = rand(1000, 9999);
        
        $this->notification->sendConfirmation($userId, $orderId);

        return [
            'orderId' => $orderId,
            'userId' => $userId,
            'productId' => $productId,
            'quantity' => $quantity,
            'status' => 'confirmed'
        ];
    }
}
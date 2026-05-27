<?php

interface IInventoryRepository
{
    public function getStock(int $productId): int;
    public function decreaseStock(int $productId, int $quantity): void;
}
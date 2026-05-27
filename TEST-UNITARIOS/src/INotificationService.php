<?php

interface INotificationService
{
    public function sendConfirmation(int $userId, int $orderId): void;
}
class OrderService {
    constructor(inventoryRepository, notificationService) {
        this.repository = inventoryRepository;
        this.notification = notificationService;
    }

    placeOrder(userId, productId, quantity) {
        if (quantity <= 0) {
            throw new Error("La cantidad debe ser mayor a cero.");
        }

        const currentStock = this.repository.getStock(productId);

        if (currentStock < quantity) {
            const error = new Error("Stock insuficiente para el producto.");
            error.name = "InsufficientStockError";
            throw error;
        }

        this.repository.decreaseStock(productId, quantity);

        const orderId = Math.floor(Math.random() * 9000) + 1000;

        this.notification.sendConfirmation(userId, orderId);

        return {
            orderId,
            userId,
            productId,
            quantity,
            status: 'confirmed'
        };
    }
}

module.exports = OrderService;
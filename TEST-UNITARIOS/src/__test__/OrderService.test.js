const OrderService = require('../OrderService');

describe('OrderService Tests', () => {
    let repositoryMock;
    let notificationMock;
    let orderService;

    beforeEach(() => {
        repositoryMock = {
            getStock: jest.fn(),
            decreaseStock: jest.fn()
        };
        notificationMock = {
            sendConfirmation: jest.fn()
        };
        orderService = new OrderService(repositoryMock, notificationMock);
    });

    test('placeOrder_ValidOrder_DecreasesStockAndSendsNotification', () => {
        repositoryMock.getStock.mockReturnValue(10);

        const result = orderService.placeOrder(1, 101, 2);

        expect(repositoryMock.decreaseStock).toHaveBeenCalledWith(101, 2);
        expect(notificationMock.sendConfirmation).toHaveBeenCalled();
        expect(result.status).toBe('confirmed');
    });

    test('placeOrder_InsufficientStock_ThrowsException', () => {
        repositoryMock.getStock.mockReturnValue(5);

        expect(() => orderService.placeOrder(1, 101, 10)).toThrow();
        expect(repositoryMock.decreaseStock).not.toHaveBeenCalled();
    });

    test('placeOrder_InvalidQuantity_ThrowsException', () => {
        expect(() => orderService.placeOrder(1, 101, 0)).toThrow();
    });

    test('placeOrder_OnSuccess_NotificationServiceCalledOnce', () => {
        repositoryMock.getStock.mockReturnValue(20);

        orderService.placeOrder(1, 101, 3);

        expect(notificationMock.sendConfirmation).toHaveBeenCalledTimes(1);
    });
});
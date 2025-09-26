<?php
class ReceiptController {
    public function generateReceipt($orderId, $amount) {
        // Fetch order details from the database using the orderId
        // This is a placeholder for the actual database fetching logic
        $orderDetails = $this->getOrderDetails($orderId);

        // Generate the receipt
        $receipt = [
            'receipt_id' => uniqid('receipt_'),
            'order_id' => $orderId,
            'amount' => $amount,
            'date' => date('Y-m-d H:i:s'),
            'status' => 'Cash on Delivery',
            'order_details' => $orderDetails
        ];

        // Display the receipt (this could be a view rendering)
        $this->displayReceipt($receipt);
    }

    private function getOrderDetails($orderId) {
        // Placeholder for fetching order details from the database
        // In a real application, this would involve a database query
        return [
            'product_name' => 'Sample Product',
            'quantity' => 1,
            'price' => 100.00
        ];
    }

    private function displayReceipt($receipt) {
        // Placeholder for displaying the receipt
        // This could be a view rendering logic
        echo "Receipt ID: " . $receipt['receipt_id'] . "<br>";
        echo "Order ID: " . $receipt['order_id'] . "<br>";
        echo "Amount: $" . $receipt['amount'] . "<br>";
        echo "Date: " . $receipt['date'] . "<br>";
        echo "Status: " . $receipt['status'] . "<br>";
        echo "Order Details: " . json_encode($receipt['order_details']) . "<br>";
    }
}
?>
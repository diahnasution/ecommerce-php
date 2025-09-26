<?php

class Receipt {
    private $id;
    private $orderId;
    private $amount;

    public function __construct($id, $orderId, $amount) {
        $this->id = $id;
        $this->orderId = $orderId;
        $this->amount = $amount;
    }

    public function getId() {
        return $this->id;
    }

    public function getOrderId() {
        return $this->orderId;
    }

    public function getAmount() {
        return $this->amount;
    }

    public function generateReceipt() {
        return [
            'receipt_id' => $this->id,
            'order_id' => $this->orderId,
            'amount' => $this->amount,
            'date' => date('Y-m-d H:i:s')
        ];
    }
}
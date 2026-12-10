<?php
namespace App\Models;

class CartItem extends Model
{
    public function rollbackIfActive(): void
    {
        if ($this->db->inTransaction()) $this->rollBack();
    }

    public function getForUser(int $userId): array
    {
        $rows = $this->fetchAll('SELECT product_id, quantity FROM cart_items WHERE user_id = ?', [$userId]);
        $cart = [];
        foreach ($rows as $row) $cart[(int)$row['product_id']] = (int)$row['quantity'];
        return $cart;
    }

    public function getQuantity(int $userId, int $productId, bool $lock = false): int
    {
        $sql = 'SELECT quantity FROM cart_items WHERE user_id = ? AND product_id = ?' . ($lock ? ' FOR UPDATE' : '');
        return (int)($this->fetchColumn($sql, [$userId, $productId]) ?: 0);
    }

    public function setQuantity(int $userId, int $productId, int $quantity): void
    {
        $this->execute(
            'INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE quantity = VALUES(quantity), updated_at = CURRENT_TIMESTAMP',
            [$userId, $productId, $quantity]
        );
    }

    public function remove(int $userId, int $productId): void
    {
        $this->execute('DELETE FROM cart_items WHERE user_id = ? AND product_id = ?', [$userId, $productId]);
    }

    public function clear(int $userId): void
    {
        $this->execute('DELETE FROM cart_items WHERE user_id = ?', [$userId]);
    }

    public function countQuantity(int $userId): int
    {
        return (int)$this->fetchColumn('SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE user_id = ?', [$userId]);
    }
}

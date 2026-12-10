<?php
namespace App\Models;

use Exception;

class Review extends Model
{
    public function getFeatured(int $limit = 3): array
    {
        return $this->fetchAll(
            "SELECT r.id, r.rating, r.comment, r.created_at,
                    u.name AS user_name, p.name AS product_name,
                    p.slug AS product_slug, p.thumbnail AS product_thumbnail
             FROM product_reviews r
             JOIN users u ON u.id = r.user_id
             JOIN products p ON p.id = r.product_id
             WHERE r.status = 'visible' AND r.rating >= 4
               AND r.comment IS NOT NULL AND TRIM(r.comment) <> ''
               AND p.is_active = 1
             ORDER BY r.rating DESC, r.created_at DESC, r.id DESC
             LIMIT " . max(1, min(12, $limit))
        );
    }

    public function getSummary(int $productId): array
    {
        $summary = $this->fetchOne(
            "SELECT COUNT(*) AS total, COALESCE(AVG(rating), 0) AS average_rating
             FROM product_reviews WHERE product_id = ? AND status = 'visible'",
            [$productId]
        ) ?? ['total' => 0, 'average_rating' => 0];

        $distribution = array_fill(1, 5, 0);
        foreach ($this->fetchAll(
            "SELECT rating, COUNT(*) AS total FROM product_reviews
             WHERE product_id = ? AND status = 'visible' GROUP BY rating",
            [$productId]
        ) as $row) {
            $distribution[(int)$row['rating']] = (int)$row['total'];
        }

        return [
            'total' => (int)$summary['total'],
            'average_rating' => (float)$summary['average_rating'],
            'distribution' => $distribution,
        ];
    }

    public function getForProduct(int $productId, array $filters = [], int $limit = 10, int $offset = 0): array
    {
        [$where, $params] = $this->productConditions($productId, $filters);
        $reviews = $this->fetchAll(
            "SELECT r.*, u.name AS user_name, u.email AS user_email
             FROM product_reviews r JOIN users u ON u.id = r.user_id
             {$where} ORDER BY r.created_at DESC, r.id DESC LIMIT " . (int)$limit . ' OFFSET ' . (int)$offset,
            $params
        );
        return $this->attachMedia($reviews);
    }

    public function countForProduct(int $productId, array $filters = []): int
    {
        [$where, $params] = $this->productConditions($productId, $filters);
        return (int)$this->fetchColumn(
            "SELECT COUNT(*) FROM product_reviews r {$where}",
            $params
        );
    }

    private function productConditions(int $productId, array $filters): array
    {
        $conditions = ["r.product_id = ?", "r.status = 'visible'"];
        $params = [$productId];
        $rating = (int)($filters['rating'] ?? 0);
        if ($rating >= 1 && $rating <= 5) {
            $conditions[] = 'r.rating = ?';
            $params[] = $rating;
        }
        if (!empty($filters['has_media'])) {
            $conditions[] = 'EXISTS (SELECT 1 FROM review_media rm WHERE rm.review_id = r.id)';
        }
        return ['WHERE ' . implode(' AND ', $conditions), $params];
    }

    /** Return an unreviewed order item from a completed order owned by this customer. */
    public function canReview(int $userId, int $productId): ?array
    {
        return $this->fetchOne(
            "SELECT oi.id AS order_item_id, oi.order_id, oi.product_id
             FROM order_items oi JOIN orders o ON o.id = oi.order_id
             LEFT JOIN product_reviews r ON r.order_item_id = oi.id
             WHERE o.user_id = ? AND o.status = 'completed' AND oi.product_id = ? AND r.id IS NULL
             ORDER BY o.created_at DESC, oi.id DESC LIMIT 1",
            [$userId, $productId]
        );
    }

    public function getUserReview(int $userId, int $productId): ?array
    {
        $review = $this->fetchOne(
            'SELECT r.*, oi.id AS order_item_id FROM product_reviews r
             JOIN order_items oi ON oi.id = r.order_item_id
             WHERE r.user_id = ? AND r.product_id = ? ORDER BY r.updated_at DESC, r.id DESC LIMIT 1',
            [$userId, $productId]
        );
        if ($review) {
            $review['media'] = $this->getMedia((int)$review['id']);
        }
        return $review;
    }

    public function getReviewForOrderItem(int $userId, int $orderItemId): ?array
    {
        return $this->fetchOne(
            'SELECT r.id, r.product_id FROM product_reviews r
             JOIN order_items oi ON oi.id = r.order_item_id
             JOIN orders o ON o.id = oi.order_id
             WHERE r.user_id = ? AND oi.id = ? AND o.user_id = ?',
            [$userId, $orderItemId, $userId]
        );
    }

    public function getReviewedOrderItemIds(int $userId, int $orderId): array
    {
        $rows = $this->fetchAll(
            'SELECT r.order_item_id FROM product_reviews r
             JOIN order_items oi ON oi.id = r.order_item_id
             JOIN orders o ON o.id = oi.order_id
             WHERE r.user_id = ? AND o.user_id = ? AND o.id = ?',
            [$userId, $userId, $orderId]
        );
        return array_map(static fn(array $row): int => (int)$row['order_item_id'], $rows);
    }

    public function createReview(int $userId, int $orderItemId, int $rating, ?string $comment, array $media): int
    {
        $this->beginTransaction();
        try {
            $item = $this->fetchOne(
                "SELECT oi.id, oi.product_id FROM order_items oi
                 JOIN orders o ON o.id = oi.order_id
                 LEFT JOIN product_reviews r ON r.order_item_id = oi.id
                 WHERE oi.id = ? AND o.user_id = ? AND o.status = 'completed' AND r.id IS NULL FOR UPDATE",
                [$orderItemId, $userId]
            );
            if (!$item || empty($item['product_id'])) {
                throw new Exception('Không tìm thấy lượt mua hợp lệ để đánh giá sản phẩm này.');
            }

            $this->execute(
                'INSERT INTO product_reviews (product_id, user_id, order_item_id, rating, comment) VALUES (?, ?, ?, ?, ?)',
                [(int)$item['product_id'], $userId, $orderItemId, $rating, $comment]
            );
            $reviewId = (int)$this->lastInsertId();
            $this->insertMedia($reviewId, $media);
            $this->commit();
            return $reviewId;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) $this->rollBack();
            throw $e;
        }
    }

    /** Returns the removed media names so the caller can delete the physical files after commit. */
    public function updateOwnReview(int $reviewId, int $userId, int $rating, ?string $comment, array $media): array
    {
        $this->beginTransaction();
        try {
            $review = $this->fetchOne('SELECT id FROM product_reviews WHERE id = ? AND user_id = ? FOR UPDATE', [$reviewId, $userId]);
            if (!$review) throw new Exception('Đánh giá không tồn tại hoặc không thuộc tài khoản của bạn.');

            $oldMedia = $this->getMedia($reviewId);
            $this->execute('UPDATE product_reviews SET rating = ?, comment = ? WHERE id = ?', [$rating, $comment, $reviewId]);
            $this->execute('DELETE FROM review_media WHERE review_id = ?', [$reviewId]);
            $this->insertMedia($reviewId, $media);
            $this->commit();
            return array_column($oldMedia, 'file_path');
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) $this->rollBack();
            throw $e;
        }
    }

    public function deleteOwnReview(int $reviewId, int $userId): array
    {
        $review = $this->fetchOne('SELECT id FROM product_reviews WHERE id = ? AND user_id = ?', [$reviewId, $userId]);
        if (!$review) throw new Exception('Đánh giá không tồn tại hoặc không thuộc tài khoản của bạn.');
        $files = array_column($this->getMedia($reviewId), 'file_path');
        $this->execute('DELETE FROM product_reviews WHERE id = ? AND user_id = ?', [$reviewId, $userId]);
        return $files;
    }

    public function getReview(int $reviewId): ?array
    {
        $review = $this->fetchOne(
            'SELECT r.*, p.slug AS product_slug, p.name AS product_name FROM product_reviews r
             LEFT JOIN products p ON p.id = r.product_id WHERE r.id = ?',
            [$reviewId]
        );
        if ($review) $review['media'] = $this->getMedia($reviewId);
        return $review;
    }

    public function getAdminReviews(array $filters = [], int $limit = 15, int $offset = 0): array
    {
        [$where, $params] = $this->adminConditions($filters);
        $reviews = $this->fetchAll(
            "SELECT r.*, u.name AS user_name, u.email AS user_email, p.name AS product_name, p.slug AS product_slug
             FROM product_reviews r JOIN users u ON u.id = r.user_id
             LEFT JOIN products p ON p.id = r.product_id {$where}
             ORDER BY r.created_at DESC, r.id DESC LIMIT " . (int)$limit . ' OFFSET ' . (int)$offset,
            $params
        );
        return $this->attachMedia($reviews);
    }

    public function countAdminReviews(array $filters = []): int
    {
        [$where, $params] = $this->adminConditions($filters);
        return (int)$this->fetchColumn(
            "SELECT COUNT(*) FROM product_reviews r JOIN users u ON u.id = r.user_id
             LEFT JOIN products p ON p.id = r.product_id {$where}",
            $params
        );
    }

    private function adminConditions(array $filters): array
    {
        $conditions = [];
        $params = [];
        if (in_array($filters['status'] ?? '', ['visible', 'hidden'], true)) {
            $conditions[] = 'r.status = ?';
            $params[] = $filters['status'];
        }
        $rating = (int)($filters['rating'] ?? 0);
        if ($rating >= 1 && $rating <= 5) {
            $conditions[] = 'r.rating = ?';
            $params[] = $rating;
        }
        if ((int)($filters['product_id'] ?? 0) > 0) {
            $conditions[] = 'r.product_id = ?';
            $params[] = (int)$filters['product_id'];
        }
        if (!empty($filters['search'])) {
            $term = '%' . trim($filters['search']) . '%';
            $conditions[] = '(u.name LIKE ? OR u.email LIKE ? OR p.name LIKE ? OR r.comment LIKE ?)';
            array_push($params, $term, $term, $term, $term);
        }
        return [$conditions ? 'WHERE ' . implode(' AND ', $conditions) : '', $params];
    }

    public function setStatus(int $reviewId, string $status): bool
    {
        if (!in_array($status, ['visible', 'hidden'], true)) return false;
        return $this->execute('UPDATE product_reviews SET status = ? WHERE id = ?', [$status, $reviewId]);
    }

    public function setAdminReply(int $reviewId, ?string $reply): bool
    {
        return $this->execute('UPDATE product_reviews SET admin_reply = ? WHERE id = ?', [$reply, $reviewId]);
    }

    public function deleteReview(int $reviewId): array
    {
        $files = array_column($this->getMedia($reviewId), 'file_path');
        $this->execute('DELETE FROM product_reviews WHERE id = ?', [$reviewId]);
        return $files;
    }

    public function countNewReviews(): int
    {
        return (int)$this->fetchColumn('SELECT COUNT(*) FROM product_reviews WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)');
    }

    public function getMedia(int $reviewId): array
    {
        return $this->fetchAll('SELECT * FROM review_media WHERE review_id = ? ORDER BY id ASC', [$reviewId]);
    }

    private function insertMedia(int $reviewId, array $media): void
    {
        foreach ($media as $entry) {
            if (empty($entry['file_path']) || !in_array($entry['media_type'] ?? '', ['image', 'video'], true)) continue;
            $this->execute(
                'INSERT INTO review_media (review_id, file_path, media_type) VALUES (?, ?, ?)',
                [$reviewId, $entry['file_path'], $entry['media_type']]
            );
        }
    }

    private function attachMedia(array $reviews): array
    {
        if (!$reviews) return [];
        $ids = array_map(static fn(array $review): int => (int)$review['id'], $reviews);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $mediaRows = $this->fetchAll("SELECT * FROM review_media WHERE review_id IN ({$placeholders}) ORDER BY id ASC", $ids);
        $mediaByReview = [];
        foreach ($mediaRows as $media) $mediaByReview[(int)$media['review_id']][] = $media;
        foreach ($reviews as &$review) $review['media'] = $mediaByReview[(int)$review['id']] ?? [];
        unset($review);
        return $reviews;
    }
}

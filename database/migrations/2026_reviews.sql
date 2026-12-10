-- DaNang PC - migration for verified product reviews
-- Run after the original pc_store.sql import. Safe to execute more than once.

CREATE TABLE IF NOT EXISTS `product_reviews` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `product_id` INT NOT NULL,
  `user_id` INT NOT NULL,
  `order_item_id` INT NOT NULL UNIQUE,
  `rating` TINYINT NOT NULL,
  `comment` TEXT NULL,
  `status` ENUM('visible', 'hidden') NOT NULL DEFAULT 'visible',
  `admin_reply` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_review_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_review_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_review_order_item` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chk_review_rating` CHECK (`rating` BETWEEN 1 AND 5),
  INDEX `idx_review_product_status` (`product_id`, `status`),
  INDEX `idx_review_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `review_media` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `review_id` INT NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `media_type` ENUM('image', 'video') NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_review_media_review` FOREIGN KEY (`review_id`) REFERENCES `product_reviews` (`id`) ON DELETE CASCADE,
  INDEX `idx_review_media_review` (`review_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add demo reviews only when the sample customer has a completed purchase.
-- The unique order_item_id constraint prevents duplicate seeding.
INSERT IGNORE INTO `product_reviews` (`product_id`, `user_id`, `order_item_id`, `rating`, `comment`, `status`)
SELECT oi.product_id, o.user_id, oi.id, demo.rating, demo.comment, 'visible'
FROM `order_items` oi
JOIN `orders` o ON o.id = oi.order_id
JOIN (
  SELECT 1 AS product_id, 5 AS rating, 'CPU chạy rất mạnh, nhiệt độ ổn định và cửa hàng tư vấn tương thích mainboard rất kỹ.' AS comment
  UNION ALL
  SELECT 6, 4, 'RAM hoạt động ổn định, giao hàng nhanh. Mình sẽ nâng cấp thêm một thanh cùng loại.'
) demo ON demo.product_id = oi.product_id
WHERE o.order_code = 'ORD-20261001-8841' AND o.status = 'completed' AND o.user_id IS NOT NULL;

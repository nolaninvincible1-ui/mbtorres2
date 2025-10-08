-- Step 1: Create the new product_batches table to store individual stock batches
CREATE TABLE `product_batches` (
  `batch_id` INT(11) NOT NULL AUTO_INCREMENT,
  `spec_id` INT(11) NOT NULL,
  `batch_no` INT(11) NOT NULL,
  `quantity_received` INT(11) NOT NULL,
  `quantity_remaining` INT(11) NOT NULL,
  `unit_cost` DECIMAL(10,2) NOT NULL,
  `purchase_date` DATE NOT NULL,
  `expiration_date` DATE DEFAULT NULL,
  `created_by` INT(11) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`batch_id`),
  KEY `spec_id` (`spec_id`),
  UNIQUE KEY `spec_id_batch_no` (`spec_id`,`batch_no`),
  CONSTRAINT `product_batches_ibfk_1` FOREIGN KEY (`spec_id`) REFERENCES `product_specifications` (`spec_id`) ON DELETE CASCADE,
  CONSTRAINT `product_batches_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Step 2: Create the new sale_item_batches table to link sales to specific batches
CREATE TABLE `sale_item_batches` (
  `sale_item_batch_id` INT(11) NOT NULL AUTO_INCREMENT,
  `sale_item_id` INT(11) NOT NULL,
  `batch_id` INT(11) NOT NULL,
  `quantity_sold` INT(11) NOT NULL,
  PRIMARY KEY (`sale_item_batch_id`),
  KEY `sale_item_id` (`sale_item_id`),
  KEY `batch_id` (`batch_id`),
  CONSTRAINT `sale_item_batches_ibfk_1` FOREIGN KEY (`sale_item_id`) REFERENCES `sale_items` (`item_id`) ON DELETE CASCADE,
  CONSTRAINT `sale_item_batches_ibfk_2` FOREIGN KEY (`batch_id`) REFERENCES `product_batches` (`batch_id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Step 3: Add batch_id to the stock_movements table to link movements to batches
ALTER TABLE `stock_movements`
ADD COLUMN `batch_id` INT(11) DEFAULT NULL AFTER `spec_id`,
ADD KEY `batch_id` (`batch_id`);

-- Step 4 will be a separate PHP script for data migration.

-- Step 5: After data migration, the current_stock column will be dropped.
-- This command should be run *after* the migration script.
-- ALTER TABLE `product_specifications` DROP COLUMN `current_stock`;
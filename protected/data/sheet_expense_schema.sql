-- SheetExpense module (GB Expense Sheet) — separate from expenses table

CREATE TABLE IF NOT EXISTS `sheet_expense_meta` (
  `meta_key` varchar(64) NOT NULL,
  `meta_value` text,
  PRIMARY KEY (`meta_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `sheet_expense_category` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `status` tinyint NOT NULL DEFAULT 1,
  `created_on` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `sheet_expense_ledger` (
  `id` int NOT NULL AUTO_INCREMENT,
  `entry_date` date DEFAULT NULL,
  `description` varchar(500) NOT NULL DEFAULT '',
  `ref` varchar(100) DEFAULT NULL,
  `debit` decimal(15,2) NOT NULL DEFAULT 0.00,
  `credit` decimal(15,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `sort_order` int NOT NULL DEFAULT 0,
  `source` enum('import','form','daily_post') NOT NULL DEFAULT 'form',
  `daily_batch_id` int DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_on` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `entry_date` (`entry_date`),
  KEY `sort_order` (`sort_order`),
  KEY `source` (`source`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `sheet_expense_daily` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category_id` int NOT NULL,
  `entry_date` date DEFAULT NULL,
  `label` varchar(255) NOT NULL DEFAULT '',
  `amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` enum('open','posted','imported') NOT NULL DEFAULT 'open',
  `ledger_id` int DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_on` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  KEY `entry_date` (`entry_date`),
  KEY `status` (`status`),
  KEY `ledger_id` (`ledger_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `sheet_expense_category` (`name`, `status`, `created_on`)
SELECT 'Food / Lunch', 1, NOW() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `sheet_expense_category` WHERE `name` = 'Food / Lunch');

INSERT INTO `sheet_expense_category` (`name`, `status`, `created_on`)
SELECT 'Office', 1, NOW() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `sheet_expense_category` WHERE `name` = 'Office');

INSERT INTO `sheet_expense_category` (`name`, `status`, `created_on`)
SELECT 'Advances', 1, NOW() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `sheet_expense_category` WHERE `name` = 'Advances');

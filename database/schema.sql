CREATE TABLE IF NOT EXISTS purchase_requests (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  pr_number VARCHAR(32) NOT NULL,
  stock_no VARCHAR(64) DEFAULT NULL,
  unit VARCHAR(64) DEFAULT NULL,
  item_desc TEXT DEFAULT NULL,
  qty DECIMAL(12,2) NOT NULL DEFAULT 0,
  unit_cost DECIMAL(12,2) NOT NULL DEFAULT 0,
  total_cost DECIMAL(14,2) NOT NULL DEFAULT 0,
  pr_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status VARCHAR(32) NOT NULL DEFAULT 'Prepared',
  location VARCHAR(128) DEFAULT NULL,
  project VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_purchase_requests_pr_number (pr_number),
  KEY idx_purchase_requests_pr_date (pr_date),
  KEY idx_purchase_requests_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS procurement_records (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  pr_number VARCHAR(32) DEFAULT NULL,
  po_number VARCHAR(32) NOT NULL,
  po_date DATE NOT NULL,
  status VARCHAR(32) NOT NULL DEFAULT 'Processed',
  PRIMARY KEY (id),
  UNIQUE KEY uq_procurement_records_po_number (po_number),
  KEY idx_procurement_records_pr_number (pr_number),
  KEY idx_procurement_records_po_date (po_date),
  KEY idx_procurement_records_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS delivery_priority (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  po_number VARCHAR(32) NOT NULL,
  item_desc VARCHAR(255) NOT NULL,
  deadline DATE NOT NULL,
  priority_color VARCHAR(16) NOT NULL DEFAULT 'green',
  PRIMARY KEY (id),
  KEY idx_delivery_priority_po_number (po_number),
  KEY idx_delivery_priority_deadline (deadline),
  KEY idx_delivery_priority_color (priority_color)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS po_delivery_5days (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  period VARCHAR(32) NOT NULL,
  priority VARCHAR(16) NOT NULL,
  count INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uq_po_delivery_period_priority (period, priority)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO purchase_requests
  (pr_number, stock_no, unit, item_desc, qty, unit_cost, total_cost, pr_date, status, location, project)
SELECT *
FROM (
  SELECT '2606-001', 'IT-001', 'unit', 'Desktop workstation for procurement staff', 2.00, 45000.00, 90000.00, '2026-06-01 09:00:00', 'Prepared', 'PTRI Main Office', 'PROC MIS Rollout'
  UNION ALL
  SELECT '2606-002', 'OFF-014', 'box', 'Archival folders and document labels', 10.00, 850.00, 8500.00, '2026-06-02 10:30:00', 'Approved', 'Records Section', 'Records Digitization'
  UNION ALL
  SELECT '2606-003', 'NET-010', 'unit', 'Network switch for procurement office', 1.00, 18000.00, 18000.00, '2026-06-03 13:15:00', 'Prepared', 'ICT Unit', 'Network Refresh'
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM purchase_requests LIMIT 1);

UPDATE purchase_requests
SET location = 'PTRI Main Office',
    project = 'PROC MIS Rollout'
WHERE pr_number = '2606-001';

INSERT INTO procurement_records
  (pr_number, po_number, po_date, status)
SELECT *
FROM (
  SELECT '2606-001', 'PO-2026-001', '2026-06-03', 'Processed'
  UNION ALL
  SELECT '2606-002', 'PO-2026-002', '2026-06-04', 'Delivered'
  UNION ALL
  SELECT '2606-003', 'PO-2026-003', '2026-06-05', 'Delayed'
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM procurement_records LIMIT 1);

INSERT INTO delivery_priority
  (po_number, item_desc, deadline, priority_color)
SELECT *
FROM (
  SELECT 'PO-2026-001', 'Desktop workstation for procurement staff', '2026-06-10', 'green'
  UNION ALL
  SELECT 'PO-2026-002', 'Archival folders and document labels', '2026-06-08', 'orange'
  UNION ALL
  SELECT 'PO-2026-003', 'Network switch for procurement office', '2026-06-06', 'red'
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM delivery_priority LIMIT 1);

INSERT INTO po_delivery_5days
  (period, priority, count)
SELECT *
FROM (
  SELECT 'Q1-Jan', 'Green', 2
  UNION ALL SELECT 'Q1-Jan', 'Orange', 1
  UNION ALL SELECT 'Q1-Jan', 'Red', 1
  UNION ALL SELECT 'Q1-Jan', 'Gray', 0
  UNION ALL SELECT 'Q1-Feb', 'Green', 5
  UNION ALL SELECT 'Q1-Feb', 'Orange', 2
  UNION ALL SELECT 'Q1-Feb', 'Red', 1
  UNION ALL SELECT 'Q1-Feb', 'Gray', 1
  UNION ALL SELECT 'Q1-Mar', 'Green', 7
  UNION ALL SELECT 'Q1-Mar', 'Orange', 3
  UNION ALL SELECT 'Q1-Mar', 'Red', 2
  UNION ALL SELECT 'Q1-Mar', 'Gray', 1
  UNION ALL SELECT 'Q1-Apr', 'Green', 10
  UNION ALL SELECT 'Q1-Apr', 'Orange', 4
  UNION ALL SELECT 'Q1-Apr', 'Red', 2
  UNION ALL SELECT 'Q1-Apr', 'Gray', 2
  UNION ALL SELECT 'Q1-May', 'Green', 15
  UNION ALL SELECT 'Q1-May', 'Orange', 6
  UNION ALL SELECT 'Q1-May', 'Red', 3
  UNION ALL SELECT 'Q1-May', 'Gray', 2
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM po_delivery_5days LIMIT 1);

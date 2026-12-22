-- XAMPP / MariaDB. Import nurses.sql first on a new computer.
USE webtech_medi_lab02;

CREATE TABLE IF NOT EXISTS shifts (
    shift_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nurse_ref_id INT UNSIGNED NOT NULL,
    shift_date DATE NOT NULL,
    shift_type ENUM('Morning', 'Evening', 'Night') NOT NULL,
    ward VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_shift_nurse FOREIGN KEY (nurse_ref_id)
        REFERENCES nurses(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    UNIQUE KEY unique_nurse_shift (nurse_ref_id, shift_date, shift_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Keep previously scheduled shifts, including their original IDs.
ALTER TABLE shifts ADD COLUMN IF NOT EXISTS notes VARCHAR(500) NOT NULL DEFAULT '' AFTER ward;

-- Check the column without displaying any nurse's data.
SHOW COLUMNS FROM shifts LIKE 'notes';

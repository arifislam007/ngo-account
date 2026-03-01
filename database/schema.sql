-- Sombhabona NGO Accounting System Database Schema
-- Database: sombhabona_accounting
-- MySQL Database

-- ============================================
-- 1. USERS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'accountant', 'project_manager', 'treasurer', 'donor') NOT NULL DEFAULT 'donor',
    phone VARCHAR(20),
    address TEXT,
    profile_image VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_role (role),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 2. FUNDS/PROJECTS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS funds (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fund_code VARCHAR(20) NOT NULL UNIQUE,
    fund_name VARCHAR(100) NOT NULL,
    fund_type ENUM('restricted', 'unrestricted') NOT NULL DEFAULT 'unrestricted',
    fund_category ENUM('education', 'skill_development', 'social_welfare', 'event', 'general') NOT NULL,
    description TEXT,
    target_amount DECIMAL(15, 2) DEFAULT 0.00,
    current_balance DECIMAL(15, 2) DEFAULT 0.00,
    start_date DATE,
    end_date DATE,
    status ENUM('active', 'completed', 'suspended', 'archived') DEFAULT 'active',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_fund_type (fund_type),
    INDEX idx_status (status),
    INDEX idx_category (fund_category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 3. DONORS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS donors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donor_code VARCHAR(20) NOT NULL UNIQUE,
    donor_type ENUM('individual', 'organization', 'corporate', 'government', 'other') NOT NULL,
    donor_name VARCHAR(150) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    country VARCHAR(50) DEFAULT 'Bangladesh',
    nid_passport VARCHAR(50),
    tax_exempt TINYINT(1) DEFAULT 0,
    preferred_contact ENUM('email', 'phone', 'mail') DEFAULT 'email',
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_donor_type (donor_type),
    INDEX idx_name (donor_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 4. DONATIONS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donation_code VARCHAR(20) NOT NULL UNIQUE,
    donor_id INT NOT NULL,
    fund_id INT,
    donation_date DATE NOT NULL,
    donation_type ENUM('cash', 'bank_transfer', 'online', 'cheque', 'in_kind') NOT NULL,
    amount DECIMAL(15, 2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'BDT',
    exchange_rate DECIMAL(10, 4) DEFAULT 1.0000,
    payment_method VARCHAR(50),
    payment_reference VARCHAR(100),
    bank_name VARCHAR(100),
    branch_name VARCHAR(100),
    cheque_number VARCHAR(50),
    receipt_number VARCHAR(20),
    receipt_issued TINYINT(1) DEFAULT 0,
    receipt_date DATE,
    is_anonymous TINYINT(1) DEFAULT 0,
    designation VARCHAR(100),
    tax_deductible TINYINT(1) DEFAULT 1,
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (donor_id) REFERENCES donors(id) ON DELETE RESTRICT,
    FOREIGN KEY (fund_id) REFERENCES funds(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_donation_date (donation_date),
    INDEX idx_donor (donor_id),
    INDEX idx_fund (fund_id),
    INDEX idx_type (donation_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 5. EXPENSE CATEGORIES TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS expense_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_code VARCHAR(20) NOT NULL UNIQUE,
    category_name VARCHAR(100) NOT NULL,
    category_type ENUM('project', 'office', 'salary', 'event', 'utilities', 'equipment', 'other') NOT NULL,
    description TEXT,
    parent_id INT DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES expense_categories(id) ON DELETE SET NULL,
    INDEX idx_type (category_type),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 6. EXPENSES/PAYMENTS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    expense_code VARCHAR(20) NOT NULL UNIQUE,
    expense_date DATE NOT NULL,
    fund_id INT,
    event_id INT,
    category_id INT NOT NULL,
    vendor_name VARCHAR(150),
    vendor_phone VARCHAR(20),
    vendor_address TEXT,
    description TEXT NOT NULL,
    amount DECIMAL(15, 2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'BDT',
    payment_method ENUM('cash', 'bank_transfer', 'cheque', 'online', 'other') NOT NULL,
    payment_reference VARCHAR(100),
    bank_name VARCHAR(100),
    cheque_number VARCHAR(50),
    voucher_number VARCHAR(20),
    voucher_attached TINYINT(1) DEFAULT 0,
    voucher_path VARCHAR(255),
    approval_status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    approved_by INT,
    approved_date DATE,
    expense_type ENUM('project', 'office', 'salary', 'event', 'other') NOT NULL,
    receipt_number VARCHAR(20),
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (fund_id) REFERENCES funds(id) ON DELETE SET NULL,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE SET NULL,
    FOREIGN KEY (category_id) REFERENCES expense_categories(id) ON DELETE RESTRICT,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_expense_date (expense_date),
    INDEX idx_fund (fund_id),
    INDEX idx_event (event_id),
    INDEX idx_category (category_id),
    INDEX idx_approval (approval_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 7. TRANSACTIONS TABLE (Unified Journal)
-- ============================================
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_code VARCHAR(20) NOT NULL UNIQUE,
    transaction_date DATE NOT NULL,
    transaction_type ENUM('donation', 'expense', 'transfer', 'adjustment') NOT NULL,
    fund_id INT,
    donor_id INT,
    expense_id INT,
    debit_account VARCHAR(50) NOT NULL,
    credit_account VARCHAR(50) NOT NULL,
    amount DECIMAL(15, 2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'BDT',
    description TEXT NOT NULL,
    reference_type ENUM('donation', 'expense', 'manual', 'transfer') NOT NULL,
    reference_id INT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (fund_id) REFERENCES funds(id) ON DELETE SET NULL,
    FOREIGN KEY (donor_id) REFERENCES donors(id) ON DELETE SET NULL,
    FOREIGN KEY (expense_id) REFERENCES expenses(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_date (transaction_date),
    INDEX idx_type (transaction_type),
    INDEX idx_fund (fund_id),
    INDEX idx_account (debit_account),
    INDEX idx_account (credit_account)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 8. EVENTS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_code VARCHAR(20) NOT NULL UNIQUE,
    event_name VARCHAR(150) NOT NULL,
    event_type ENUM('fundraiser', 'awareness', 'workshop', 'festival', 'meeting', 'other') NOT NULL,
    description TEXT,
    start_date DATE NOT NULL,
    end_date DATE,
    venue VARCHAR(200),
    budget DECIMAL(15, 2) DEFAULT 0.00,
    actual_expense DECIMAL(15, 2) DEFAULT 0.00,
    funds_allocated DECIMAL(15, 2) DEFAULT 0.00,
    expected_participants INT,
    actual_participants INT,
    status ENUM('planning', 'upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'planning',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_date (start_date),
    INDEX idx_type (event_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 9. EVENT FUND ALLOCATIONS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS event_fund_allocations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    fund_id INT NOT NULL,
    allocated_amount DECIMAL(15, 2) NOT NULL,
    allocated_date DATE NOT NULL,
    purpose VARCHAR(200),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (fund_id) REFERENCES funds(id) ON DELETE RESTRICT,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY unique_event_fund (event_id, fund_id),
    INDEX idx_event (event_id),
    INDEX idx_fund (fund_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 10. ACCOUNTS TABLE (Chart of Accounts)
-- ============================================
CREATE TABLE IF NOT EXISTS accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account_code VARCHAR(20) NOT NULL UNIQUE,
    account_name VARCHAR(100) NOT NULL,
    account_type ENUM('asset', 'liability', 'equity', 'revenue', 'expense') NOT NULL,
    account_subtype ENUM('cash', 'bank', 'receivable', 'payable', 'donation', 'grant', 'salary', 'utility', 'equipment', 'other'),
    opening_balance DECIMAL(15, 2) DEFAULT 0.00,
    current_balance DECIMAL(15, 2) DEFAULT 0.00,
    is_active TINYINT(1) DEFAULT 1,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_type (account_type),
    INDEX idx_subtype (account_subtype),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 11. CASH BOOK ENTRIES TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS cash_book (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entry_date DATE NOT NULL,
    voucher_number VARCHAR(20),
    description TEXT NOT NULL,
    account_code VARCHAR(20) NOT NULL,
    fund_id INT,
    debit_amount DECIMAL(15, 2) DEFAULT 0.00,
    credit_amount DECIMAL(15, 2) DEFAULT 0.00,
    balance DECIMAL(15, 2) DEFAULT 0.00,
    entry_type ENUM('receipt', 'payment', 'transfer') NOT NULL,
    reference_type VARCHAR(50),
    reference_id INT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (account_code) REFERENCES accounts(account_code) ON DELETE RESTRICT,
    FOREIGN KEY (fund_id) REFERENCES funds(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_date (entry_date),
    INDEX idx_fund (fund_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 12. BANK BOOK ENTRIES TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS bank_book (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entry_date DATE NOT NULL,
    cheque_number VARCHAR(50),
    bank_name VARCHAR(100) NOT NULL,
    branch_name VARCHAR(100),
    account_number VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    debit_amount DECIMAL(15, 2) DEFAULT 0.00,
    credit_amount DECIMAL(15, 2) DEFAULT 0.00,
    balance DECIMAL(15, 2) DEFAULT 0.00,
    entry_type ENUM('deposit', 'withdrawal', 'transfer', 'cheque_issue', 'cheque_clear') NOT NULL,
    transaction_type ENUM('donation', 'expense', 'transfer', 'other') NOT NULL,
    reference_type VARCHAR(50),
    reference_id INT,
    fund_id INT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (fund_id) REFERENCES funds(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_date (entry_date),
    INDEX idx_bank (bank_name),
    INDEX idx_fund (fund_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 13. FUND LEDGER TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS fund_ledger (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fund_id INT NOT NULL,
    entry_date DATE NOT NULL,
    transaction_type ENUM('opening', 'donation', 'expense', 'transfer_in', 'transfer_out', 'adjustment', 'closing') NOT NULL,
    reference_type VARCHAR(50),
    reference_id INT,
    description TEXT NOT NULL,
    debit_amount DECIMAL(15, 2) DEFAULT 0.00,
    credit_amount DECIMAL(15, 2) DEFAULT 0.00,
    balance DECIMAL(15, 2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (fund_id) REFERENCES funds(id) ON DELETE CASCADE,
    INDEX idx_fund (fund_id),
    INDEX idx_date (entry_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 14. GENERAL LEDGER TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS general_ledger (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entry_date DATE NOT NULL,
    account_code VARCHAR(20) NOT NULL,
    transaction_code VARCHAR(20),
    description TEXT NOT NULL,
    debit_amount DECIMAL(15, 2) DEFAULT 0.00,
    credit_amount DECIMAL(15, 2) DEFAULT 0.00,
    balance DECIMAL(15, 2) DEFAULT 0.00,
    entry_type ENUM('journal', 'adjustment', 'closing') NOT NULL,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (account_code) REFERENCES accounts(account_code) ON DELETE RESTRICT,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_date (entry_date),
    INDEX idx_account (account_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 15. AUDIT LOG TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS audit_logs (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action_type ENUM('create', 'read', 'update', 'delete', 'login', 'logout', 'export', 'print') NOT NULL,
    table_name VARCHAR(50),
    record_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_action (action_type),
    INDEX idx_table (table_name),
    INDEX idx_record (record_id),
    INDEX idx_date (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 16. SYSTEM SETTINGS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS system_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    setting_type ENUM('string', 'integer', 'decimal', 'boolean', 'json') DEFAULT 'string',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 17. RECEIPT TEMPLATES TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS receipt_templates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    template_name VARCHAR(100) NOT NULL,
    template_type ENUM('donation_receipt', 'expense_voucher', 'official_receipt') NOT NULL,
    template_content TEXT NOT NULL,
    is_default TINYINT(1) DEFAULT 0,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 18. BACKUP RECORDS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS backup_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    backup_type ENUM('full', 'incremental', 'database', 'files') NOT NULL,
    backup_file_path VARCHAR(255) NOT NULL,
    backup_file_size BIGINT,
    backup_date DATETIME NOT NULL,
    status ENUM('completed', 'failed', 'in_progress') DEFAULT 'in_progress',
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- SAMPLE DATA - DEFAULT ACCOUNTS
-- ============================================
INSERT INTO accounts (account_code, account_name, account_type, account_subtype) VALUES
('1001', 'Cash in Hand', 'asset', 'cash'),
('1002', 'Cash at Bank - Dhaka Bank', 'asset', 'bank'),
('1003', 'Cash at Bank - Islami Bank', 'asset', 'bank'),
('1004', 'Accounts Receivable', 'asset', 'receivable'),
('2001', 'Accounts Payable', 'liability', 'payable'),
('3001', 'General Fund', 'equity', 'other'),
('4001', 'Donation Income', 'revenue', 'donation'),
('4002', 'Grant Income', 'revenue', 'grant'),
('4003', 'Event Income', 'revenue', 'other'),
('5001', 'Salary Expenses', 'expense', 'salary'),
('5002', 'Office Expenses', 'expense', 'office'),
('5003', 'Program Expenses', 'expense', 'other'),
('5004', 'Equipment Expenses', 'expense', 'equipment'),
('5005', 'Utility Expenses', 'expense', 'utility');

-- ============================================
-- SAMPLE DATA - DEFAULT EXPENSE CATEGORIES
-- ============================================
INSERT INTO expense_categories (category_code, category_name, category_type) VALUES
('EXP001', 'Office Supplies', 'office'),
('EXP002', 'Utilities (Electricity, Water, Gas)', 'utilities'),
('EXP003', 'Internet and Telephone', 'office'),
('EXP004', 'Rent', 'office'),
('EXP005', 'Salaries and Wages', 'salary'),
('EXP006', 'Employee Benefits', 'salary'),
('EXP007', 'Program Materials', 'project'),
('EXP008', 'Event Costs', 'event'),
('EXP009', 'Transportation', 'project'),
('EXP010', 'Printing and Stationery', 'office'),
('EXP011', 'Equipment Purchase', 'equipment'),
('EXP012', 'Maintenance and Repairs', 'equipment'),
('EXP013', 'Professional Fees', 'other'),
('EXP014', 'Bank Charges', 'other'),
('EXP015', 'Miscellaneous', 'other');

-- ============================================
-- SAMPLE DATA - SYSTEM SETTINGS
-- ============================================
INSERT INTO system_settings (setting_key, setting_value, setting_type, description) VALUES
('org_name', 'Sombhabona', 'string', 'Organization Name'),
('org_address', 'Bangladesh', 'string', 'Organization Address'),
('org_phone', '+880 1234 567890', 'string', 'Organization Phone'),
('org_email', 'info@sombhabona.org', 'string', 'Organization Email'),
('org_website', 'https://www.sombhabona.org', 'string', 'Organization Website'),
('currency_code', 'BDT', 'string', 'Default Currency Code'),
('currency_symbol', 'Tk', 'string', 'Currency Symbol'),
('date_format', 'Y-m-d', 'string', 'Date Format'),
('fiscal_year_start', '07-01', 'string', 'Fiscal Year Start Month-Day'),
('auto_backup', '1', 'boolean', 'Enable Automatic Daily Backup'),
('backup_time', '02:00', 'string', 'Backup Time (24-hour format)'),
('min_password_length', '8', 'integer', 'Minimum Password Length'),
('max_login_attempts', '5', 'integer', 'Maximum Login Attempts'),
('session_timeout', '3600', 'integer', 'Session Timeout in Seconds'),
('receipt_prefix', 'RCP', 'string', 'Receipt Number Prefix'),
('voucher_prefix', 'VCH', 'string', 'Voucher Number Prefix'),
('expense_prefix', 'EXP', 'string', 'Expense Number Prefix'),
('donation_prefix', 'DON', 'string', 'Donation Number Prefix');

-- ============================================
-- VIEWS FOR REPORTS
-- ============================================

-- View: Fund Summary
CREATE OR REPLACE VIEW fund_summary AS
SELECT 
    f.id,
    f.fund_code,
    f.fund_name,
    f.fund_type,
    f.fund_category,
    f.status,
    COALESCE(SUM(d.amount), 0) AS total_donations,
    COALESCE(SUM(e.amount), 0) AS total_expenses,
    COALESCE(SUM(d.amount), 0) - COALESCE(SUM(e.amount), 0) AS current_balance,
    f.target_amount,
    CASE 
        WHEN f.target_amount > 0 
        THEN ROUND((COALESCE(SUM(d.amount), 0) / f.target_amount) * 100, 2)
        ELSE 0 
    END AS target_achievement_pct
FROM funds f
LEFT JOIN donations d ON f.id = d.fund_id AND d.id IS NOT NULL
LEFT JOIN expenses e ON f.id = e.fund_id AND e.id IS NOT NULL
GROUP BY f.id, f.fund_code, f.fund_name, f.fund_type, f.fund_category, f.status, f.target_amount;

-- View: Monthly Income Summary
CREATE OR REPLACE VIEW monthly_income_summary AS
SELECT 
    DATE_FORMAT(d.donation_date, '%Y-%m') AS month,
    f.fund_name,
    f.fund_type,
    SUM(d.amount) AS total_amount,
    COUNT(d.id) AS donation_count,
    dn.donor_type,
    dn.donor_name
FROM donations d
LEFT JOIN funds f ON d.fund_id = f.id
LEFT JOIN donors dn ON d.donor_id = dn.id
WHERE d.donation_date IS NOT NULL
GROUP BY DATE_FORMAT(d.donation_date, '%Y-%m'), f.fund_name, f.fund_type, dn.donor_type, dn.donor_name;

-- View: Monthly Expense Summary
CREATE OR REPLACE VIEW monthly_expense_summary AS
SELECT 
    DATE_FORMAT(e.expense_date, '%Y-%m') AS month,
    f.fund_name,
    f.fund_type,
    ec.category_name,
    ec.category_type,
    SUM(e.amount) AS total_amount,
    COUNT(e.id) AS expense_count
FROM expenses e
LEFT JOIN funds f ON e.fund_id = f.id
LEFT JOIN expense_categories ec ON e.category_id = ec.id
WHERE e.expense_date IS NOT NULL AND e.approval_status = 'approved'
GROUP BY DATE_FORMAT(e.expense_date, '%Y-%m'), f.fund_name, f.fund_type, ec.category_name, ec.category_type;

-- View: Event Summary
CREATE OR REPLACE VIEW event_summary AS
SELECT 
    e.id,
    e.event_code,
    e.event_name,
    e.event_type,
    e.status,
    e.start_date,
    e.end_date,
    e.budget,
    e.actual_expense,
    e.funds_allocated,
    (e.budget - e.actual_expense) AS budget_variance,
    COUNT(ea.id) AS fund_allocation_count,
    SUM(ea.allocated_amount) AS total_allocated
FROM events e
LEFT JOIN event_fund_allocations ea ON e.id = ea.event_id
GROUP BY e.id, e.event_code, e.event_name, e.event_type, e.status, e.start_date, e.end_date, e.budget, e.actual_expense, e.funds_allocated;

-- View: Donor Summary
CREATE OR REPLACE VIEW donor_summary AS
SELECT 
    d.id,
    d.donor_code,
    d.donor_name,
    d.donor_type,
    d.email,
    d.phone,
    COALESCE(SUM(dn.amount), 0) AS total_donations,
    COUNT(dn.id) AS donation_count,
    MAX(dn.donation_date) AS last_donation_date,
    CASE 
        WHEN COUNT(dn.id) > 0 
        THEN ROUND(COALESCE(SUM(dn.amount), 0) / COUNT(dn.id), 2)
        ELSE 0 
    END AS avg_donation_amount
FROM donors d
LEFT JOIN donations dn ON d.id = dn.donor_id
GROUP BY d.id, d.donor_code, d.donor_name, d.donor_type, d.email, d.phone;

-- View: Cash Book Balance
CREATE OR REPLACE VIEW cash_book_balance AS
SELECT 
    cb.entry_date,
    cb.voucher_number,
    cb.description,
    cb.debit_amount,
    cb.credit_amount,
    cb.balance,
    cb.entry_type,
    f.fund_name
FROM cash_book cb
LEFT JOIN funds f ON cb.fund_id = f.id
ORDER BY cb.entry_date, cb.id;

-- View: Bank Book Balance
CREATE OR REPLACE VIEW bank_book_balance AS
SELECT 
    bb.entry_date,
    bb.bank_name,
    bb.branch_name,
    bb.account_number,
    bb.description,
    bb.debit_amount,
    bb.credit_amount,
    bb.balance,
    bb.entry_type,
    f.fund_name
FROM bank_book bb
LEFT JOIN funds f ON bb.fund_id = f.id
ORDER BY bb.entry_date, bb.id;

-- View: Fund Ledger
CREATE OR REPLACE VIEW fund_ledger_view AS
SELECT 
    fl.id,
    fl.fund_id,
    f.fund_code,
    f.fund_name,
    fl.entry_date,
    fl.transaction_type,
    fl.description,
    fl.debit_amount,
    fl.credit_amount,
    fl.balance
FROM fund_ledger fl
LEFT JOIN funds f ON fl.fund_id = f.id
ORDER BY fl.entry_date, fl.id;

-- View: General Ledger
CREATE OR REPLACE VIEW general_ledger_view AS
SELECT 
    gl.id,
    gl.entry_date,
    gl.account_code,
    a.account_name,
    a.account_type,
    gl.transaction_code,
    gl.description,
    gl.debit_amount,
    gl.credit_amount,
    gl.balance
FROM general_ledger gl
LEFT JOIN accounts a ON gl.account_code = a.account_code
ORDER BY gl.entry_date, gl.id;

-- View: Audit Trail
CREATE OR REPLACE VIEW audit_trail_view AS
SELECT 
    al.id,
    al.user_id,
    u.username,
    u.full_name,
    u.role,
    al.action_type,
    al.table_name,
    al.record_id,
    al.description,
    al.ip_address,
    al.created_at
FROM audit_logs al
LEFT JOIN users u ON al.user_id = u.id
ORDER BY al.created_at DESC;

-- ============================================
-- STORED PROCEDURES
-- ============================================

DELIMITER //

-- Procedure: Generate Receipt Number
CREATE PROCEDURE GenerateReceiptNumber(IN donation_id INT)
BEGIN
    DECLARE receipt_num VARCHAR(20);
    SET receipt_num = CONCAT('RCP-', DATE_FORMAT(NOW(), '%Y%m%d'), '-', LPAD(donation_id, 6, '0'));
    UPDATE donations SET receipt_number = receipt_num, receipt_issued = 1, receipt_date = CURDATE() WHERE id = donation_id;
    SELECT receipt_num AS receipt_number;
END //

-- Procedure: Generate Voucher Number
CREATE PROCEDURE GenerateVoucherNumber(IN expense_id INT)
BEGIN
    DECLARE voucher_num VARCHAR(20);
    SET voucher_num = CONCAT('VCH-', DATE_FORMAT(NOW(), '%Y%m%d'), '-', LPAD(expense_id, 6, '0'));
    UPDATE expenses SET voucher_number = voucher_num, voucher_issued = 1 WHERE id = expense_id;
    SELECT voucher_num AS voucher_number;
END //

-- Procedure: Update Fund Balance
CREATE PROCEDURE UpdateFundBalance(IN fund_id INT)
BEGIN
    DECLARE total_donations DECIMAL(15, 2);
    DECLARE total_expenses DECIMAL(15, 2);
    DECLARE new_balance DECIMAL(15, 2);
    
    SELECT COALESCE(SUM(amount), 0) INTO total_donations FROM donations WHERE fund_id = fund_id;
    SELECT COALESCE(SUM(amount), 0) INTO total_expenses FROM expenses WHERE fund_id = fund_id AND approval_status = 'approved';
    
    SET new_balance = total_donations - total_expenses;
    
    UPDATE funds SET current_balance = new_balance WHERE id = fund_id;
    SELECT new_balance AS new_balance;
END //

-- Procedure: Update Account Balance
CREATE PROCEDURE UpdateAccountBalance(IN account_code VARCHAR(20))
BEGIN
    DECLARE total_debits DECIMAL(15, 2);
    DECLARE total_credits DECIMAL(15, 2);
    DECLARE new_balance DECIMAL(15, 2);
    
    SELECT COALESCE(SUM(debit_amount), 0) INTO total_debits FROM general_ledger WHERE account_code = account_code;
    SELECT COALESCE(SUM(credit_amount), 0) INTO total_credits FROM general_ledger WHERE account_code = account_code;
    
    SET new_balance = total_debits - total_credits;
    
    UPDATE accounts SET current_balance = new_balance WHERE account_code = account_code;
    SELECT new_balance AS new_balance;
END //

-- Procedure: Get Fund Statement (Receipt & Payment)
CREATE PROCEDURE GetFundStatement(IN fund_id INT, IN start_date DATE, IN end_date DATE)
BEGIN
    SELECT 
        'Opening Balance' AS description,
        0 AS debit,
        0 AS credit,
        COALESCE((SELECT current_balance FROM funds WHERE id = fund_id), 0) AS balance
    UNION ALL
    SELECT 
        CONCAT('Donation: ', d.donor_name, ' - ', d.donation_type) AS description,
        d.amount AS debit,
        0 AS credit,
        0 AS balance
    FROM donations d
    WHERE d.fund_id = fund_id AND d.donation_date BETWEEN start_date AND end_date
    UNION ALL
    SELECT 
        CONCAT('Expense: ', e.description) AS description,
        0 AS debit,
        e.amount AS credit,
        0 AS balance
    FROM expenses e
    WHERE e.fund_id = fund_id AND e.expense_date BETWEEN start_date AND end_date AND e.approval_status = 'approved';
END //

-- Procedure: Get Income & Expenditure Statement
CREATE PROCEDURE GetIncomeExpenditureStatement(IN report_year INT)
BEGIN
    SELECT 
        'INCOME' AS category,
        'Donations' AS item,
        COALESCE(SUM(d.amount), 0) AS amount
    FROM donations d
    WHERE YEAR(d.donation_date) = report_year
    UNION ALL
    SELECT 
        'INCOME' AS category,
        'Grants' AS item,
        0 AS amount
    UNION ALL
    SELECT 
        'EXPENDITURE' AS category,
        ec.category_name AS item,
        COALESCE(SUM(e.amount), 0) AS amount
    FROM expenses e
    LEFT JOIN expense_categories ec ON e.category_id = ec.id
    WHERE YEAR(e.expense_date) = report_year AND e.approval_status = 'approved'
    GROUP BY ec.category_name;
END //

-- Procedure: Daily Database Backup Log
CREATE PROCEDURE LogDailyBackup(IN backup_file VARCHAR(255), IN backup_type VARCHAR(50))
BEGIN
    INSERT INTO backup_records (backup_type, backup_file_path, backup_date, status)
    VALUES (backup_type, backup_file, NOW(), 'completed');
END //

DELIMITER ;

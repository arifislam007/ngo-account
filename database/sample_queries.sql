-- ============================================================================
-- SAMPLE SQL QUERIES FOR REPORTS
-- Sombhabona NGO Accounting System
-- ============================================================================

-- ============================================================================
-- FUND-WISE REPORTS
-- ============================================================================

-- Query 1: Get detailed fund summary with balances
SELECT 
    f.id,
    f.fund_code,
    f.fund_name,
    f.fund_type,
    f.fund_category,
    f.status,
    f.target_amount,
    f.current_balance,
    COALESCE(SUM(d.amount), 0) AS total_donations,
    COALESCE(SUM(e.amount), 0) AS total_expenses,
    COUNT(DISTINCT d.id) AS donation_count,
    COUNT(DISTINCT e.id) AS expense_count,
    CASE 
        WHEN f.target_amount > 0 
        THEN ROUND((COALESCE(SUM(d.amount), 0) / f.target_amount) * 100, 2)
        ELSE 0 
    END AS target_achievement_pct
FROM funds f
LEFT JOIN donations d ON f.id = d.fund_id
LEFT JOIN expenses e ON f.id = e.fund_id AND e.approval_status = 'approved'
GROUP BY f.id, f.fund_code, f.fund_name, f.fund_type, f.fund_category, f.status, f.target_amount, f.current_balance
ORDER BY f.fund_name;


-- Query 2: Fund transactions within date range
SELECT 
    'donation' AS transaction_type,
    d.donation_date AS transaction_date,
    d.donation_code AS reference_code,
    d.donor_name,
    NULL AS expense_description,
    d.amount,
    d.receipt_number
FROM (
    SELECT dn.*, dor.donor_name 
    FROM donations dn 
    LEFT JOIN donors dor ON dn.donor_id = dor.id
    WHERE dn.fund_id = 1 AND dn.donation_date BETWEEN '2024-01-01' AND '2024-12-31'
) d
UNION ALL
SELECT 
    'expense' AS transaction_type,
    e.expense_date AS transaction_date,
    e.expense_code AS reference_code,
    NULL AS donor_name,
    e.description AS expense_description,
    e.amount,
    e.voucher_number
FROM (
    SELECT * FROM expenses WHERE fund_id = 1 AND expense_date BETWEEN '2024-01-01' AND '2024-12-31' AND approval_status = 'approved'
) e
ORDER BY transaction_date DESC;


-- Query 3: Fund balance sheet as of specific date
SELECT 
    'Opening Balance' AS description,
    0 AS debit,
    0 AS credit,
    COALESCE(
        (SELECT current_balance FROM funds WHERE id = 1), 
        0
    ) AS balance
UNION ALL
SELECT 
    CONCAT('Donation from ', COALESCE(dor.donor_name, 'Anonymous')) AS description,
    d.amount AS debit,
    0 AS credit,
    0 AS balance
FROM donations d
LEFT JOIN donors dor ON d.donor_id = dor.id
WHERE d.fund_id = 1 AND d.donation_date <= '2024-12-31'
UNION ALL
SELECT 
    CONCAT('Expense: ', e.description) AS description,
    0 AS debit,
    e.amount AS credit,
    0 AS balance
FROM expenses e
WHERE e.fund_id = 1 AND e.expense_date <= '2024-12-31' AND e.approval_status = 'approved';


-- ============================================================================
-- EVENT-WISE REPORTS
-- ============================================================================

-- Query 4: Event summary with fund allocations and expenses
SELECT 
    e.id,
    e.event_code,
    e.event_name,
    e.event_type,
    e.status,
    e.start_date,
    e.end_date,
    e.venue,
    e.budget,
    e.actual_expense,
    e.funds_allocated,
    (e.budget - e.actual_expense) AS budget_variance,
    COUNT(DISTINCT ea.id) AS allocation_count,
    COALESCE(SUM(ea.allocated_amount), 0) AS total_allocated,
    COUNT(DISTINCT ex.id) AS expense_count
FROM events e
LEFT JOIN event_fund_allocations ea ON e.id = ea.event_id
LEFT JOIN expenses ex ON e.id = ex.event_id AND ex.approval_status = 'approved'
GROUP BY e.id, e.event_code, e.event_name, e.event_type, e.status, e.start_date, e.end_date, e.venue, e.budget, e.actual_expense, e.funds_allocated
ORDER BY e.start_date DESC;


-- Query 5: Event fund allocation details
SELECT 
    ea.id,
    e.event_name,
    f.fund_name,
    f.fund_type,
    ea.allocated_amount,
    ea.allocated_date,
    ea.purpose,
    u.full_name AS allocated_by
FROM event_fund_allocations ea
LEFT JOIN events e ON ea.event_id = e.id
LEFT JOIN funds f ON ea.fund_id = f.id
LEFT JOIN users u ON ea.created_by = u.id
WHERE ea.event_id = 1
ORDER BY ea.allocated_date DESC;


-- Query 6: Event expenses breakdown
SELECT 
    e.id,
    e.expense_code,
    e.expense_date,
    ec.category_name,
    e.description,
    e.amount,
    e.payment_method,
    e.vendor_name,
    e.approval_status,
    e.voucher_number
FROM expenses e
LEFT JOIN expense_categories ec ON e.category_id = ec.id
WHERE e.event_id = 1 AND e.approval_status = 'approved'
ORDER BY e.expense_date DESC;


-- Query 7: Event cost summary by category
SELECT 
    ec.category_name,
    COUNT(e.id) AS expense_count,
    SUM(e.amount) AS total_amount,
    ROUND(SUM(e.amount) / (
        SELECT SUM(amount) FROM expenses WHERE event_id = 1 AND approval_status = 'approved'
    ) * 100, 2) AS percentage
FROM expenses e
LEFT JOIN expense_categories ec ON e.category_id = ec.id
WHERE e.event_id = 1 AND e.approval_status = 'approved'
GROUP BY ec.category_name
ORDER BY total_amount DESC;


-- ============================================================================
-- DONOR-WISE REPORTS
-- ============================================================================

-- Query 8: Donor summary with donation history
SELECT 
    d.id,
    d.donor_code,
    d.donor_name,
    d.donor_type,
    d.email,
    d.phone,
    d.country,
    d.tax_exempt,
    COALESCE(SUM(dn.amount), 0) AS total_donations,
    COUNT(dn.id) AS donation_count,
    MIN(dn.donation_date) AS first_donation_date,
    MAX(dn.donation_date) AS last_donation_date,
    AVG(dn.amount) AS avg_donation,
    CASE 
        WHEN COUNT(dn.id) > 0 
        THEN COALESCE(SUM(dn.amount), 0) / COUNT(dn.id)
        ELSE 0 
    END AS avg_donation_amount
FROM donors d
LEFT JOIN donations dn ON d.id = dn.donor_id
GROUP BY d.id, d.donor_code, d.donor_name, d.donor_type, d.email, d.phone, d.country, d.tax_exempt
ORDER BY total_donations DESC;


-- Query 9: Donor donation history
SELECT 
    dn.id,
    dn.donation_code,
    dn.donation_date,
    f.fund_name,
    dn.donation_type,
    dn.amount,
    dn.payment_method,
    dn.receipt_number,
    dn.receipt_issued
FROM donations dn
LEFT JOIN funds f ON dn.fund_id = f.id
WHERE dn.donor_id = 1
ORDER BY dn.donation_date DESC;


-- Query 10: Top donors by total donations
SELECT 
    d.id,
    d.donor_code,
    d.donor_name,
    d.donor_type,
    COALESCE(SUM(dn.amount), 0) AS total_donations,
    COUNT(dn.id) AS donation_count
FROM donors d
LEFT JOIN donations dn ON d.id = dn.donor_id
GROUP BY d.id, d.donor_code, d.donor_name, d.donor_type
ORDER BY total_donations DESC
LIMIT 20;


-- Query 11: Donor analysis by type
SELECT 
    donor_type,
    COUNT(*) AS donor_count,
    COALESCE(SUM(total_amount), 0) AS total_amount,
    AVG(total_amount) AS avg_amount
FROM (
    SELECT 
        d.id,
        d.donor_type,
        COALESCE(SUM(dn.amount), 0) AS total_amount
    FROM donors d
    LEFT JOIN donations dn ON d.id = dn.donor_id
    GROUP BY d.id, d.donor_type
) AS donor_totals
GROUP BY donor_type
ORDER BY total_amount DESC;


-- ============================================================================
-- INCOME & EXPENDITURE REPORTS
-- ============================================================================

-- Query 12: Monthly income summary
SELECT 
    DATE_FORMAT(donation_date, '%Y-%m') AS month,
    MONTHNAME(donation_date) AS month_name,
    COUNT(*) AS donation_count,
    SUM(amount) AS total_amount,
    AVG(amount) AS avg_amount
FROM donations
WHERE YEAR(donation_date) = 2024
GROUP BY DATE_FORMAT(donation_date, '%Y-%m'), MONTHNAME(donation_date)
ORDER BY month;


-- Query 13: Monthly expense summary
SELECT 
    DATE_FORMAT(expense_date, '%Y-%m') AS month,
    MONTHNAME(expense_date) AS month_name,
    COUNT(*) AS expense_count,
    SUM(amount) AS total_amount,
    AVG(amount) AS avg_amount
FROM expenses
WHERE YEAR(expense_date) = 2024 AND approval_status = 'approved'
GROUP BY DATE_FORMAT(expense_date, '%Y-%m'), MONTHNAME(expense_date)
ORDER BY month;


-- Query 14: Income by fund
SELECT 
    f.fund_name,
    f.fund_type,
    COALESCE(SUM(d.amount), 0) AS total_income,
    COUNT(d.id) AS transaction_count
FROM funds f
LEFT JOIN donations d ON f.id = d.fund_id
WHERE (d.donation_date BETWEEN '2024-01-01' AND '2024-12-31' OR d.id IS NULL)
GROUP BY f.id, f.fund_name, f.fund_type
ORDER BY total_income DESC;


-- Query 15: Expense by category
SELECT 
    ec.category_name,
    ec.category_type,
    COUNT(e.id) AS expense_count,
    SUM(e.amount) AS total_amount,
    ROUND(SUM(e.amount) / (
        SELECT SUM(amount) FROM expenses WHERE approval_status = 'approved' AND expense_date BETWEEN '2024-01-01' AND '2024-12-31'
    ) * 100, 2) AS percentage
FROM expense_categories ec
LEFT JOIN expenses e ON ec.id = e.category_id
WHERE e.approval_status = 'approved' AND e.expense_date BETWEEN '2024-01-01' AND '2024-12-31'
GROUP BY ec.id, ec.category_name, ec.category_type
ORDER BY total_amount DESC;


-- Query 16: Income vs Expenditure summary
SELECT 
    'Income' AS category,
    'Total Donations' AS item,
    COALESCE(SUM(d.amount), 0) AS amount
FROM donations d
WHERE d.donation_date BETWEEN '2024-01-01' AND '2024-12-31'
UNION ALL
SELECT 
    'Income' AS category,
    'Total Grants' AS item,
    0 AS amount
UNION ALL
SELECT 
    'Expenditure' AS category,
    ec.category_name AS item,
    COALESCE(SUM(e.amount), 0) AS amount
FROM expenses e
LEFT JOIN expense_categories ec ON e.category_id = ec.id
WHERE e.expense_date BETWEEN '2024-01-01' AND '2024-12-31' AND e.approval_status = 'approved'
GROUP BY ec.category_name;


-- ============================================================================
-- RECEIPT & PAYMENT STATEMENT
-- ============================================================================

-- Query 17: Receipts summary
SELECT 
    DATE_FORMAT(donation_date, '%Y-%m-%d') AS date,
    'Donation' AS type,
    donor_name,
    receipt_number,
    amount
FROM (
    SELECT 
        dn.donation_date,
        COALESCE(dor.donor_name, 'Anonymous') AS donor_name,
        dn.receipt_number,
        dn.amount
    FROM donations dn
    LEFT JOIN donors dor ON dn.donor_id = dor.id
    WHERE dn.donation_date BETWEEN '2024-01-01' AND '2024-12-31'
) AS receipts
ORDER BY donation_date;


-- Query 18: Payments summary
SELECT 
    DATE_FORMAT(expense_date, '%Y-%m-%d') AS date,
    'Payment' AS type,
    description,
    voucher_number,
    amount
FROM expenses
WHERE expense_date BETWEEN '2024-01-01' AND '2024-12-31' AND approval_status = 'approved'
ORDER BY expense_date;


-- Query 19: Cash flow statement
SELECT 
    'Opening Cash Balance' AS description,
    0 AS inflow,
    0 AS outflow,
    COALESCE((SELECT current_balance FROM accounts WHERE account_code = '1001'), 0) AS balance
UNION ALL
SELECT 
    'Total Receipts' AS description,
    COALESCE(SUM(d.amount), 0) AS inflow,
    0 AS outflow,
    0 AS balance
FROM donations d
WHERE d.donation_date BETWEEN '2024-01-01' AND '2024-12-31'
UNION ALL
SELECT 
    'Total Payments' AS description,
    0 AS inflow,
    COALESCE(SUM(e.amount), 0) AS outflow,
    0 AS balance
FROM expenses e
WHERE e.expense_date BETWEEN '2024-01-01' AND '2024-12-31' AND e.approval_status = 'approved';


-- ============================================================================
-- ACCOUNTING BOOKS
-- ============================================================================

-- Query 20: Cash Book entries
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
WHERE cb.entry_date BETWEEN '2024-01-01' AND '2024-12-31'
ORDER BY cb.entry_date, cb.id;


-- Query 21: Bank Book entries
SELECT 
    bb.entry_date,
    bb.cheque_number,
    bb.bank_name,
    bb.description,
    bb.debit_amount,
    bb.credit_amount,
    bb.balance,
    bb.entry_type
FROM bank_book bb
WHERE bb.entry_date BETWEEN '2024-01-01' AND '2024-12-31'
ORDER BY bb.entry_date, bb.id;


-- Query 22: General Ledger
SELECT 
    gl.entry_date,
    gl.transaction_code,
    a.account_code,
    a.account_name,
    gl.description,
    gl.debit_amount,
    gl.credit_amount,
    gl.balance
FROM general_ledger gl
LEFT JOIN accounts a ON gl.account_code = a.account_code
WHERE a.account_code = '1001'
AND gl.entry_date BETWEEN '2024-01-01' AND '2024-12-31'
ORDER BY gl.entry_date, gl.id;


-- Query 23: Fund Ledger
SELECT 
    fl.entry_date,
    fl.transaction_type,
    fl.description,
    fl.debit_amount,
    fl.credit_amount,
    fl.balance
FROM fund_ledger fl
WHERE fl.fund_id = 1
AND fl.entry_date BETWEEN '2024-01-01' AND '2024-12-31'
ORDER BY fl.entry_date, fl.id;


-- ============================================================================
-- AUDIT & COMPLIANCE
-- ============================================================================

-- Query 24: Complete audit trail
SELECT 
    al.id,
    al.created_at AS timestamp,
    u.username,
    u.full_name,
    u.role,
    al.action_type,
    al.table_name,
    al.record_id,
    al.description,
    al.ip_address
FROM audit_logs al
LEFT JOIN users u ON al.user_id = u.id
WHERE al.created_at BETWEEN '2024-01-01' AND '2024-12-31'
ORDER BY al.created_at DESC
LIMIT 100;


-- Query 25: User activity summary
SELECT 
    u.id,
    u.username,
    u.full_name,
    u.role,
    COUNT(al.id) AS action_count,
    MAX(al.created_at) AS last_activity
FROM users u
LEFT JOIN audit_logs al ON u.id = al.user_id
GROUP BY u.id, u.username, u.full_name, u.role
ORDER BY action_count DESC;


-- Query 26: Record changes audit
SELECT 
    al.id,
    al.created_at,
    u.username,
    al.action_type,
    al.table_name,
    al.record_id,
    al.old_values,
    al.new_values,
    al.description
FROM audit_logs al
LEFT JOIN users u ON al.user_id = u.id
WHERE al.table_name = 'donations'
AND al.record_id = 1
ORDER BY al.created_at DESC;


-- ============================================================================
-- ADVANCED ANALYTICAL QUERIES
-- ============================================================================

-- Query 27: Donation trends analysis
SELECT 
    DATE_FORMAT(donation_date, '%Y-%m') AS period,
    COUNT(*) AS donation_count,
    SUM(amount) AS total_amount,
    AVG(amount) AS avg_amount,
    COUNT(DISTINCT donor_id) AS unique_donors
FROM donations
WHERE donation_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
GROUP BY DATE_FORMAT(donation_date, '%Y-%m')
ORDER BY period;


-- Query 28: Fund performance analysis
SELECT 
    f.id,
    f.fund_name,
    f.target_amount,
    COALESCE(SUM(d.amount), 0) AS donations_received,
    COALESCE(SUM(e.amount), 0) AS expenses_made,
    (COALESCE(SUM(d.amount), 0) - COALESCE(SUM(e.amount), 0)) AS net_balance,
    CASE 
        WHEN f.target_amount > 0 
        THEN ROUND((COALESCE(SUM(d.amount), 0) / f.target_amount) * 100, 2)
        ELSE 0 
    END AS target_achievement,
    CASE 
        WHEN COALESCE(SUM(d.amount), 0) > 0 
        THEN ROUND((COALESCE(SUM(e.amount), 0) / COALESCE(SUM(d.amount), 0)) * 100, 2)
        ELSE 0 
    END AS utilization_rate
FROM funds f
LEFT JOIN donations d ON f.id = d.fund_id
LEFT JOIN expenses e ON f.id = e.fund_id AND e.approval_status = 'approved'
WHERE f.status = 'active'
GROUP BY f.id, f.fund_name, f.target_amount
ORDER BY net_balance DESC;


-- Query 29: Expense efficiency analysis
SELECT 
    f.fund_name,
    ec.category_name,
    COUNT(e.id) AS transaction_count,
    SUM(e.amount) AS total_amount,
    AVG(e.amount) AS avg_transaction,
    MIN(e.amount) AS min_amount,
    MAX(e.amount) AS max_amount
FROM expenses e
LEFT JOIN funds f ON e.fund_id = f.id
LEFT JOIN expense_categories ec ON e.category_id = ec.id
WHERE e.approval_status = 'approved'
AND e.expense_date BETWEEN '2024-01-01' AND '2024-12-31'
GROUP BY f.id, ec.id, f.fund_name, ec.category_name
ORDER BY total_amount DESC;


-- Query 30: Donor retention analysis
SELECT 
    donor_id,
    donor_name,
    donation_count,
    total_amount,
    first_donation,
    last_donation,
    TIMESTAMPDIFF(MONTH, first_donation, last_donation) AS months_active,
    CASE 
        WHEN TIMESTAMPDIFF(MONTH, first_donation, last_donation) > 0 
        THEN ROUND(total_amount / donation_count, 2)
        ELSE total_amount
    END AS avg_monthly
FROM (
    SELECT 
        d.id AS donor_id,
        d.donor_name,
        COUNT(dn.id) AS donation_count,
        COALESCE(SUM(dn.amount), 0) AS total_amount,
        MIN(dn.donation_date) AS first_donation,
        MAX(dn.donation_date) AS last_donation
    FROM donors d
    LEFT JOIN donations dn ON d.id = dn.donor_id
    WHERE dn.donation_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY d.id, d.donor_name
) AS donor_stats
ORDER BY donation_count DESC, total_amount DESC;

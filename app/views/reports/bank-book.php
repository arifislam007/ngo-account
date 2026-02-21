<?php
$breadcrumbs = '<li class="breadcrumb-item"><a href="' . BASE_URL . '/reports">Reports</a></li><li class="breadcrumb-item active">Bank Book</li>';

// Start output buffering
ob_start();
?>

<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-university me-2"></i>Bank Book</h1>
        <a href="<?= BASE_URL ?>/reports" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Reports
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= BASE_URL ?>/reports/bank-book" class="row g-3">
            <div class="col-md-3">
                <label for="bank_account" class="form-label">Bank Account</label>
                <select class="form-select" id="bank_account" name="bank_account">
                    <option value="1002" <?= ($bankAccount ?? '') == '1002' ? 'selected' : '' ?>>Cash at Bank - Dhaka Bank</option>
                    <option value="1003" <?= ($bankAccount ?? '') == '1003' ? 'selected' : '' ?>>Cash at Bank - Islami Bank</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date" class="form-control" id="start_date" name="start_date" value="<?= $startDate ?>">
            </div>
            <div class="col-md-3">
                <label for="end_date" class="form-label">End Date</label>
                <input type="date" class="form-control" id="end_date" name="end_date" value="<?= $endDate ?>">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search me-2"></i>Generate Report</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-book me-2"></i>Bank Book Entries
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Transaction Code</th>
                    <th>Description</th>
                    <th>Fund</th>
                    <th class="text-end">Deposit</th>
                    <th class="text-end">Withdrawal</th>
                    <th class="text-end">Balance</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transactions)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No bank transactions found for this period</td></tr>
                <?php else: ?>
                <?php 
                $balance = 0;
                foreach ($transactions as $t): 
                    if ($t['debit_account'] == $bankAccount) {
                        $balance += $t['amount'];
                    } else {
                        $balance -= $t['amount'];
                    }
                ?>
                <tr>
                    <td><?= date(DISPLAY_DATE_FORMAT, strtotime($t['transaction_date'])) ?></td>
                    <td><?= htmlspecialchars($t['transaction_code']) ?></td>
                    <td><?= htmlspecialchars($t['description']) ?></td>
                    <td><?= htmlspecialchars($t['fund_name'] ?? 'N/A') ?></td>
                    <td class="text-end"><?= $t['debit_account'] == $bankAccount ? CURRENCY_SYMBOL . ' ' . number_format($t['amount'], 2) : '-' ?></td>
                    <td class="text-end"><?= $t['credit_account'] == $bankAccount ? CURRENCY_SYMBOL . ' ' . number_format($t['amount'], 2) : '-' ?></td>
                    <td class="text-end fw-bold"><?= CURRENCY_SYMBOL ?> <?= number_format($balance, 2) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once APP_PATH . '/views/layouts/main.php';

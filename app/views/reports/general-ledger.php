<?php
$breadcrumbs = '<li class="breadcrumb-item"><a href="' . BASE_URL . '/reports">Reports</a></li><li class="breadcrumb-item active">General Ledger</li>';

// Start output buffering
ob_start();
?>

<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-book me-2"></i>General Ledger</h1>
        <a href="<?= BASE_URL ?>/reports" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Reports
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= BASE_URL ?>/reports/general-ledger" class="row g-3">
            <div class="col-md-3">
                <label for="account_code" class="form-label">Account</label>
                <select class="form-select" id="account_code" name="account_code">
                    <option value="">Select Account</option>
                    <?php foreach ($accounts as $a): ?>
                    <option value="<?= $a['account_code'] ?>" <?= ($accountCode ?? '') == $a['account_code'] ? 'selected' : '' ?>>
                        <?= $a['account_code'] ?> - <?= htmlspecialchars($a['account_name']) ?>
                    </option>
                    <?php endforeach; ?>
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

<?php if ($account): ?>
<div class="row mb-4">
    <div class="col-md-4">
        <div class="stat-card bg-primary">
            <h6 class="text-white-50">Account</h6>
            <h5><?= htmlspecialchars($account['account_name']) ?></h5>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card bg-info">
            <h6 class="text-white-50">Opening Balance</h6>
            <h3><?= CURRENCY_SYMBOL ?> <?= number_format($openingBalance, 2) ?></h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card <?= $closingBalance >= 0 ? 'bg-success' : 'bg-danger' ?>">
            <h6 class="text-white-50">Closing Balance</h6>
            <h3><?= CURRENCY_SYMBOL ?> <?= number_format(abs($closingBalance), 2) ?></h3>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <i class="fas fa-list me-2"></i>Ledger Entries
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Transaction Code</th>
                    <th>Description</th>
                    <th class="text-end">Debit</th>
                    <th class="text-end">Credit</th>
                    <th class="text-end">Balance</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transactions)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No entries found for this account</td></tr>
                <?php else: ?>
                <?php 
                $balance = $openingBalance;
                foreach ($transactions as $t): 
                    if ($t['debit_account'] == $accountCode) {
                        $balance += $t['amount'];
                    } else {
                        $balance -= $t['amount'];
                    }
                ?>
                <tr>
                    <td><?= date(DISPLAY_DATE_FORMAT, strtotime($t['entry_date'])) ?></td>
                    <td><?= htmlspecialchars($t['transaction_code'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($t['description']) ?></td>
                    <td class="text-end"><?= $t['debit_account'] == $accountCode ? CURRENCY_SYMBOL . ' ' . number_format($t['debit_amount'], 2) : '-' ?></td>
                    <td class="text-end"><?= $t['credit_account'] == $accountCode ? CURRENCY_SYMBOL . ' ' . number_format($t['credit_amount'], 2) : '-' ?></td>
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

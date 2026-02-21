<?php
$breadcrumbs = '<li class="breadcrumb-item"><a href="' . BASE_URL . '/reports">Reports</a></li><li class="breadcrumb-item active">Fund-wise Report</li>';

// Start output buffering
ob_start();
?>

<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-filter me-2"></i>Fund-wise Report</h1>
        <a href="<?= BASE_URL ?>/reports" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Reports
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= BASE_URL ?>/reports/fund-wise" class="row g-3">
            <div class="col-md-3">
                <label for="fund_id" class="form-label">Select Fund</label>
                <select class="form-select" id="fund_id" name="fund_id">
                    <option value="">All Funds</option>
                    <?php foreach ($funds as $f): ?>
                    <option value="<?= $f['id'] ?>" <?= ($fundId ?? '') == $f['id'] ? 'selected' : '' ?>><?= htmlspecialchars($f['fund_name']) ?></option>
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

<?php if ($fund): ?>
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card bg-primary">
            <h6 class="text-white-50">Fund</h6>
            <h5><?= htmlspecialchars($fund['fund_name']) ?></h5>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-success">
            <h6 class="text-white-50">Total Donations</h6>
            <h3><?= CURRENCY_SYMBOL ?> <?= number_format($totalDonations, 0) ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-danger">
            <h6 class="text-white-50">Total Expenses</h6>
            <h3><?= CURRENCY_SYMBOL ?> <?= number_format($totalExpenses, 0) ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card <?= ($totalDonations - $totalExpenses) >= 0 ? 'bg-info' : 'bg-warning' ?>">
            <h6 class="text-white-50">Balance</h6>
            <h3><?= CURRENCY_SYMBOL ?> <?= number_format($totalDonations - $totalExpenses, 0) ?></h3>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <i class="fas fa-list me-2"></i>Transactions
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Donor/Payee</th>
                    <th class="text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transactions)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">No transactions found</td></tr>
                <?php else: ?>
                <?php foreach ($transactions as $t): ?>
                <tr>
                    <td><?= date(DISPLAY_DATE_FORMAT, strtotime($t['date'])) ?></td>
                    <td>
                        <span class="badge bg-<?= $t['type'] === 'donation' ? 'success' : 'danger' ?>">
                            <?= ucfirst($t['type']) ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($t['description']) ?></td>
                    <td><?= htmlspecialchars($t['donor_name'] ?? 'N/A') ?></td>
                    <td class="text-end <?= $t['type'] === 'donation' ? 'text-success' : 'text-danger' ?>">
                        <?= $t['type'] === 'donation' ? '+' : '-' ?><?= CURRENCY_SYMBOL ?> <?= number_format($t['amount'], 2) ?>
                    </td>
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

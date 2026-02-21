<?php
$breadcrumbs = '<li class="breadcrumb-item"><a href="' . BASE_URL . '/reports">Reports</a></li><li class="breadcrumb-item active">Income & Expenditure</li>';

// Start output buffering
ob_start();
?>

<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-chart-line me-2"></i>Income & Expenditure Statement</h1>
        <a href="<?= BASE_URL ?>/reports" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Reports
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= BASE_URL ?>/reports/income-expenditure" class="row g-3">
            <div class="col-md-3">
                <label for="year" class="form-label">Financial Year</label>
                <select class="form-select" id="year" name="year">
                    <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                    <option value="<?= $y ?>" <?= ($year ?? date('Y')) == $y ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search me-2"></i>Generate Report</button>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card bg-success">
            <h6 class="text-white-50">Total Income</h6>
            <h3><?= CURRENCY_SYMBOL ?> <?= number_format($totalIncome, 0) ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-danger">
            <h6 class="text-white-50">Total Expenditure</h6>
            <h3><?= CURRENCY_SYMBOL ?> <?= number_format($totalExpenses, 0) ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card <?= $surplus >= 0 ? 'bg-primary' : 'bg-warning' ?>">
            <h6 class="text-white-50">Surplus/Deficit</h6>
            <h3><?= CURRENCY_SYMBOL ?> <?= number_format(abs($surplus), 0) ?></h3>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <i class="fas fa-arrow-down me-2"></i>Income
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Type</th>
                            <th>Count</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($incomeByType)): ?>
                        <tr><td colspan="3" class="text-center text-muted py-3">No income recorded</td></tr>
                        <?php else: ?>
                        <?php foreach ($incomeByType as $income): ?>
                        <tr>
                            <td><?= ucfirst($income['donation_type']) ?></td>
                            <td><?= $income['count'] ?></td>
                            <td class="text-end text-success fw-bold"><?= CURRENCY_SYMBOL ?> <?= number_format($income['total'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="table-success fw-bold">
                            <td>Total Income</td>
                            <td></td>
                            <td class="text-end"><?= CURRENCY_SYMBOL ?> <?= number_format($totalIncome, 2) ?></td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <i class="fas fa-arrow-up me-2"></i>Expenditure
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Category</th>
                            <th>Count</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($expensesByCategory)): ?>
                        <tr><td colspan="3" class="text-center text-muted py-3">No expenses recorded</td></tr>
                        <?php else: ?>
                        <?php foreach ($expensesByCategory as $expense): ?>
                        <tr>
                            <td><?= htmlspecialchars($expense['category_name']) ?></td>
                            <td><?= $expense['count'] ?></td>
                            <td class="text-end text-danger fw-bold"><?= CURRENCY_SYMBOL ?> <?= number_format($expense['total'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="table-danger fw-bold">
                            <td>Total Expenditure</td>
                            <td></td>
                            <td class="text-end"><?= CURRENCY_SYMBOL ?> <?= number_format($totalExpenses, 2) ?></td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once APP_PATH . '/views/layouts/main.php';

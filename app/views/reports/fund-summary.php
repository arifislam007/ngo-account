<?php
$breadcrumbs = '<li class="breadcrumb-item"><a href="' . BASE_URL . '/reports">Reports</a></li><li class="breadcrumb-item active">Fund Summary</li>';

// Start output buffering
ob_start();
?>

<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-piggy-bank me-2"></i>Fund Summary Report</h1>
        <a href="<?= BASE_URL ?>/reports" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Reports
        </a>
    </div>
</div>

<?php if (isset($_SESSION['flash'])): ?>
<div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show" role="alert">
    <?= $_SESSION['flash']['message'] ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php unset($_SESSION['flash']); endif; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h5>Summary by Fund Type</h5>
                <?php if (!empty($summary)): ?>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Fund Type</th>
                                <th>Number of Funds</th>
                                <th>Total Target</th>
                                <th>Total Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($summary as $s): ?>
                            <tr>
                                <td><?= ucfirst($s['fund_type']) ?></td>
                                <td><?= $s['fund_count'] ?></td>
                                <td><?= CURRENCY_SYMBOL ?> <?= number_format($s['total_target'] ?? 0, 2) ?></td>
                                <td><?= CURRENCY_SYMBOL ?> <?= number_format($s['total_balance'] ?? 0, 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-muted">No fund summary available</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-list me-2"></i>All Funds
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Fund Code</th>
                        <th>Fund Name</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Target</th>
                        <th>Donations</th>
                        <th>Expenses</th>
                        <th>Balance</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($funds)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No funds found</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($funds as $fund): ?>
                    <tr>
                        <td><?= htmlspecialchars($fund['fund_code']) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>/funds/view/<?= $fund['id'] ?>"><?= htmlspecialchars($fund['fund_name']) ?></a>
                        </td>
                        <td><span class="badge bg-<?= $fund['fund_type'] === 'restricted' ? 'warning' : 'info' ?>"><?= ucfirst($fund['fund_type']) ?></span></td>
                        <td><?= ucfirst($fund['fund_category']) ?></td>
                        <td><?= CURRENCY_SYMBOL ?> <?= number_format($fund['target_amount'] ?? 0, 0) ?></td>
                        <td class="text-success"><?= CURRENCY_SYMBOL ?> <?= number_format($fund['total_donations'] ?? 0, 0) ?></td>
                        <td class="text-danger"><?= CURRENCY_SYMBOL ?> <?= number_format($fund['total_expenses'] ?? 0, 0) ?></td>
                        <td class="fw-bold"><?= CURRENCY_SYMBOL ?> <?= number_format($fund['current_balance'] ?? 0, 0) ?></td>
                        <td>
                            <span class="badge bg-<?= 
                                $fund['status'] === 'active' ? 'success' : 
                                ($fund['status'] === 'completed' ? 'primary' : 
                                ($fund['status'] === 'suspended' ? 'warning' : 'secondary')) 
                            ?>">
                                <?= ucfirst($fund['status']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once APP_PATH . '/views/layouts/main.php';

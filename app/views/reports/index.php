<?php
$breadcrumbs = '<li class="breadcrumb-item active">Reports</li>';

// Start output buffering
ob_start();
?>

<div class="page-header mb-4">
    <h1><i class="fas fa-chart-bar me-2"></i>Reports & Analytics</h1>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-piggy-bank fa-3x text-primary mb-3"></i>
                <h5 class="card-title">Fund Summary</h5>
                <p class="card-text text-muted">Overview of all funds with balances and activities</p>
                <a href="<?= BASE_URL ?>/reports/fund-summary" class="btn btn-primary">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-chart-line fa-3x text-success mb-3"></i>
                <h5 class="card-title">Income & Expenditure</h5>
                <p class="card-text text-muted">Statement of income and expenses for a period</p>
                <a href="<?= BASE_URL ?>/reports/income-expenditure" class="btn btn-success">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-file-invoice-dollar fa-3x text-info mb-3"></i>
                <h5 class="card-title">Receipt & Payment</h5>
                <p class="card-text text-muted">Receipt and payment statement for a period</p>
                <a href="<?= BASE_URL ?>/reports/receipt-payment" class="btn btn-info">View Report</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-users fa-3x text-warning mb-3"></i>
                <h5 class="card-title">Donor Report</h5>
                <p class="card-text text-muted">Donor listing with donation summaries</p>
                <a href="<?= BASE_URL ?>/reports/donor" class="btn btn-warning">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-filter fa-3x text-secondary mb-3"></i>
                <h5 class="card-title">Fund-wise Report</h5>
                <p class="card-text text-muted">Detailed report by individual fund</p>
                <a href="<?= BASE_URL ?>/reports/fund-wise" class="btn btn-secondary">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-money-bill-wave fa-3x text-danger mb-3"></i>
                <h5 class="card-title">Cash Book</h5>
                <p class="card-text text-muted">Cash transactions for a period</p>
                <a href="<?= BASE_URL ?>/reports/cash-book" class="btn btn-danger">View Report</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-university fa-3x text-primary mb-3"></i>
                <h5 class="card-title">Bank Book</h5>
                <p class="card-text text-muted">Bank transactions for a period</p>
                <a href="<?= BASE_URL ?>/reports/bank-book" class="btn btn-primary">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-book fa-3x text-success mb-3"></i>
                <h5 class="card-title">General Ledger</h5>
                <p class="card-text text-muted">Account-wise ledger entries</p>
                <a href="<?= BASE_URL ?>/reports/general-ledger" class="btn btn-success">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-history fa-3x text-dark mb-3"></i>
                <h5 class="card-title">Audit Trail</h5>
                <p class="card-text text-muted">System activity log and audit trail</p>
                <a href="<?= BASE_URL ?>/reports/audit-trail" class="btn btn-dark">View Report</a>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once APP_PATH . '/views/layouts/main.php';

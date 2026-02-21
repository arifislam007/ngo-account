<?php
$breadcrumbs = '<li class="breadcrumb-item"><a href="' . BASE_URL . '/reports">Reports</a></li><li class="breadcrumb-item active">Receipt & Payment</li>';

// Start output buffering
ob_start();
?>

<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-file-invoice-dollar me-2"></i>Receipt & Payment Statement</h1>
        <a href="<?= BASE_URL ?>/reports" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Reports
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= BASE_URL ?>/reports/receipt-payment" class="row g-3">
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

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card bg-success">
            <h6 class="text-white-50">Total Receipts</h6>
            <h3><?= CURRENCY_SYMBOL ?> <?= number_format($totalReceipts, 0) ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-danger">
            <h6 class="text-white-50">Total Payments</h6>
            <h3><?= CURRENCY_SYMBOL ?> <?= number_format($totalPayments, 0) ?></h3>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-list me-2"></i>Receipts & Payments for the Period: <?= date(DISPLAY_DATE_FORMAT, strtotime($startDate)) ?> to <?= date(DISPLAY_DATE_FORMAT, strtotime($endDate)) ?>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Receipt Reference</th>
                            <th>Donor</th>
                            <th>Fund</th>
                            <th class="text-end">Receipts</th>
                            <th class="text-end">Payments</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $combined = [];
                        foreach ($donations as $d) {
                            $combined[] = [
                                'date' => $d['donation_date'],
                                'ref' => $d['receipt_number'] ?? $d['donation_code'],
                                'name' => $d['donor_name'] ?? 'Anonymous',
                                'fund' => $d['fund_name'] ?? 'General',
                                'receipts' => $d['amount'],
                                'payments' => 0
                            ];
                        }
                        foreach ($expenses as $e) {
                            $combined[] = [
                                'date' => $e['expense_date'],
                                'ref' => $e['voucher_number'] ?? $e['expense_code'],
                                'name' => $e['vendor_name'] ?? 'N/A',
                                'fund' => $e['fund_name'] ?? 'General',
                                'receipts' => 0,
                                'payments' => $e['amount']
                            ];
                        }
                        usort($combined, function($a, $b) {
                            return strtotime($b['date']) - strtotime($a['date']);
                        });
                        ?>
                        <?php if (empty($combined)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">No transactions found</td></tr>
                        <?php else: ?>
                        <?php foreach ($combined as $t): ?>
                        <tr>
                            <td><?= date(DISPLAY_DATE_FORMAT, strtotime($t['date'])) ?></td>
                            <td><?= htmlspecialchars($t['ref']) ?></td>
                            <td><?= htmlspecialchars($t['name']) ?></td>
                            <td><?= htmlspecialchars($t['fund']) ?></td>
                            <td class="text-end text-success"><?= $t['receipts'] > 0 ? CURRENCY_SYMBOL . ' ' . number_format($t['receipts'], 2) : '-' ?></td>
                            <td class="text-end text-danger"><?= $t['payments'] > 0 ? CURRENCY_SYMBOL . ' ' . number_format($t['payments'], 2) : '-' ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="table-success fw-bold">
                            <td colspan="4">Total</td>
                            <td class="text-end"><?= CURRENCY_SYMBOL ?> <?= number_format($totalReceipts, 2) ?></td>
                            <td class="text-end"><?= CURRENCY_SYMBOL ?> <?= number_format($totalPayments, 2) ?></td>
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

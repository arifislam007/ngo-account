<?php
$breadcrumbs = '<li class="breadcrumb-item active">Donations</li>';

ob_start();
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <h1><i class="fas fa-donate me-2"></i> Donations Management</h1>
    <a href="<?= BASE_URL ?>/donations/create" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i> New Donation
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/donations" method="GET" class="row g-3">
            <div class="col-md-2">
                <input type="text" class="form-control" name="search" placeholder="Search..." value="<?= htmlspecialchars($search ?? '') ?>">
            </div>
            <div class="col-md-2">
                <select class="form-select" name="fund_id">
                    <option value="">All Funds</option>
                    <?php foreach ($funds as $fund): ?>
                    <option value="<?= $fund['id'] ?>" <?= ($fundId ?? '') == $fund['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($fund['fund_name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="type">
                    <option value="">All Types</option>
                    <option value="cash" <?= ($type ?? '') == 'cash' ? 'selected' : '' ?>>Cash</option>
                    <option value="bank_transfer" <?= ($type ?? '') == 'bank_transfer' ? 'selected' : '' ?>>Bank Transfer</option>
                    <option value="online" <?= ($type ?? '') == 'online' ? 'selected' : '' ?>>Online</option>
                    <option value="cheque" <?= ($type ?? '') == 'cheque' ? 'selected' : '' ?>>Cheque</option>
                    <option value="in_kind" <?= ($type ?? '') == 'in_kind' ? 'selected' : '' ?>>In Kind</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control" name="start_date" value="<?= htmlspecialchars($startDate ?? '') ?>">
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control" name="end_date" value="<?= htmlspecialchars($endDate ?? '') ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-2"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<?php if ($totalAmount > 0): ?>
<div class="alert alert-success d-flex align-items-center">
    <i class="fas fa-calculator me-2"></i>
    <div>
        <strong>Total Amount:</strong> <?= CURRENCY_SYMBOL ?> <?= number_format($totalAmount, 2) ?>
    </div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Donation Code</th>
                        <th>Date</th>
                        <th>Donor</th>
                        <th>Fund</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Receipt</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($donations)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No donations found</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($donations as $donation): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($donation['donation_code']) ?></code></td>
                        <td><?= date(DISPLAY_DATE_FORMAT, strtotime($donation['donation_date'])) ?></td>
                        <td>
                            <?= $donation['is_anonymous'] ? '<span class="text-muted">Anonymous</span>' : htmlspecialchars($donation['donor_name']) ?>
                        </td>
                        <td><?= htmlspecialchars($donation['fund_name'] ?? 'General') ?></td>
                        <td>
                            <span class="badge bg-<?= $donation['donation_type'] == 'cash' ? 'success' : ($donation['donation_type'] == 'online' ? 'info' : 'secondary') ?>">
                                <?= ucfirst(str_replace('_', ' ', $donation['donation_type'])) ?>
                            </span>
                        </td>
                        <td class="fw-bold text-success"><?= CURRENCY_SYMBOL ?> <?= number_format($donation['amount'], 2) ?></td>
                        <td>
                            <?php if ($donation['receipt_issued']): ?>
                            <span class="badge bg-success"><i class="fas fa-check me-1"></i> <?= htmlspecialchars($donation['receipt_number']) ?></span>
                            <?php else: ?>
                            <span class="badge bg-warning"><i class="fas fa-clock me-1"></i> Pending</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>/donations/view/<?= $donation['id'] ?>" class="btn btn-outline-primary" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <?php if (!$donation['receipt_issued']): ?>
                                <a href="<?= BASE_URL ?>/donations/receipt/<?= $donation['id'] ?>" class="btn btn-outline-success" title="Issue Receipt">
                                    <i class="fas fa-file-invoice"></i>
                                </a>
                                <?php else: ?>
                                <a href="<?= BASE_URL ?>/donations/printReceipt/<?= $donation['id'] ?>" class="btn btn-outline-success" title="Print Receipt" target="_blank">
                                    <i class="fas fa-print"></i>
                                </a>
                                <?php endif; ?>
                                <a href="<?= BASE_URL ?>/donations/edit/<?= $donation['id'] ?>" class="btn btn-outline-secondary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= BASE_URL ?>/donations/delete/<?= $donation['id'] ?>" class="btn btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this donation?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if ($pagination['totalPages'] > 1): ?>
        <nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination justify-content-center mb-0">
                <?php for ($i = 1; $i <= $pagination['totalPages']; $i++): ?>
                <li class="page-item <?= $i == $pagination['page'] ? 'active' : '' ?>">
                    <a class="page-link" href="<?= BASE_URL ?>/donations?page=<?= $i ?>">
                        <?= $i ?>
                    </a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once APP_PATH . '/views/layouts/main.php';

<?php
$breadcrumbs = '<li class="breadcrumb-item active">Expenses</li>';

ob_start();
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <h1><i class="fas fa-file-invoice-dollar me-2"></i> Expenses Management</h1>
    <div>
        <a href="<?= BASE_URL ?>/expenses/pending" class="btn btn-warning me-2">
            <i class="fas fa-clock me-2"></i> Pending Approvals
        </a>
        <a href="<?= BASE_URL ?>/expenses/create" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i> New Expense
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/expenses" method="GET" class="row g-3">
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
                <select class="form-select" name="category_id">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($categoryId ?? '') == $cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['category_name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="approval_status">
                    <option value="">All Status</option>
                    <option value="pending" <?= ($approvalStatus ?? '') == 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="approved" <?= ($approvalStatus ?? '') == 'approved' ? 'selected' : '' ?>>Approved</option>
                    <option value="rejected" <?= ($approvalStatus ?? '') == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control" name="start_date" value="<?= htmlspecialchars($startDate ?? '') ?>">
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control" name="end_date" value="<?= htmlspecialchars($endDate ?? '') ?>">
            </div>
            <div class="col-md-12">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search me-2"></i> Filter</button>
                <a href="<?= BASE_URL ?>/expenses" class="btn btn-secondary"><i class="fas fa-redo me-2"></i> Reset</a>
            </div>
        </form>
    </div>
</div>

<?php if ($totalAmount > 0): ?>
<div class="alert alert-danger d-flex align-items-center">
    <i class="fas fa-calculator me-2"></i>
    <div>
        <strong>Total Expenses:</strong> <?= CURRENCY_SYMBOL ?> <?= number_format($totalAmount, 2) ?>
    </div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Expense Code</th>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Category</th>
                        <th>Fund</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($expenses)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No expenses found</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($expenses as $expense): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($expense['expense_code']) ?></code></td>
                        <td><?= date(DISPLAY_DATE_FORMAT, strtotime($expense['expense_date'])) ?></td>
                        <td>
                            <?= htmlspecialchars(substr($expense['description'], 0, 40)) ?>
                            <?= strlen($expense['description']) > 40 ? '...' : '' ?>
                        </td>
                        <td><?= htmlspecialchars($expense['category_name'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($expense['fund_name'] ?? 'General') ?></td>
                        <td class="fw-bold text-danger"><?= CURRENCY_SYMBOL ?> <?= number_format($expense['amount'], 2) ?></td>
                        <td>
                            <span class="badge bg-<?= $expense['approval_status'] == 'approved' ? 'success' : ($expense['approval_status'] == 'pending' ? 'warning' : 'danger') ?>">
                                <?= ucfirst($expense['approval_status']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>/expenses/view/<?= $expense['id'] ?>" class="btn btn-outline-primary" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <?php if ($expense['approval_status'] == 'approved'): ?>
                                <a href="<?= BASE_URL ?>/expenses/printVoucher/<?= $expense['id'] ?>" class="btn btn-outline-success" title="Print Voucher" target="_blank">
                                    <i class="fas fa-print"></i>
                                </a>
                                <?php endif; ?>
                                <?php if ($expense['approval_status'] == 'pending'): ?>
                                <a href="<?= BASE_URL ?>/expenses/approve/<?= $expense['id'] ?>" class="btn btn-outline-success" title="Approve" onclick="return confirm('Are you sure you want to approve this expense?')">
                                    <i class="fas fa-check"></i>
                                </a>
                                <?php endif; ?>
                                <a href="<?= BASE_URL ?>/expenses/edit/<?= $expense['id'] ?>" class="btn btn-outline-secondary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= BASE_URL ?>/expenses/delete/<?= $expense['id'] ?>" class="btn btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this expense?')">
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
                    <a class="page-link" href="<?= BASE_URL ?>/expenses?page=<?= $i ?>">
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

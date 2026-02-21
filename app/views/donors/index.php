<?php
$breadcrumbs = '<li class="breadcrumb-item"><a href="' . BASE_URL . '/donors">Donors</a></li><li class="breadcrumb-item active">List</li>';

// Start output buffering
ob_start();
?>

<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-users me-2"></i>Donor Management</h1>
        <a href="<?= BASE_URL ?>/donors/create" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add New Donor
        </a>
    </div>
</div>

<?php if (isset($_SESSION['flash'])): ?>
<div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show" role="alert">
    <?= $_SESSION['flash']['message'] ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php unset($_SESSION['flash']); endif; ?>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= BASE_URL ?>/donors" class="row g-3">
            <div class="col-md-4">
                <input type="text" class="form-control" name="search" placeholder="Search donors..." value="<?= htmlspecialchars($search ?? '') ?>">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="type">
                    <option value="">All Types</option>
                    <option value="individual" <?= ($type ?? '') === 'individual' ? 'selected' : '' ?>>Individual</option>
                    <option value="organization" <?= ($type ?? '') === 'organization' ? 'selected' : '' ?>>Organization</option>
                    <option value="corporate" <?= ($type ?? '') === 'corporate' ? 'selected' : '' ?>>Corporate</option>
                    <option value="government" <?= ($type ?? '') === 'government' ? 'selected' : '' ?>>Government</option>
                    <option value="other" <?= ($type ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-2"></i>Filter</button>
            </div>
            <div class="col-md-2">
                <a href="<?= BASE_URL ?>/donors" class="btn btn-secondary w-100"><i class="fas fa-redo me-2"></i>Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Donor Code</th>
                        <th>Donor Name</th>
                        <th>Type</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Total Donations</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($donors)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No donors found</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($donors as $donor): ?>
                    <tr>
                        <td><?= htmlspecialchars($donor['donor_code']) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>/donors/view/<?= $donor['id'] ?>" class="text-decoration-none">
                                <?= htmlspecialchars($donor['donor_name']) ?>
                            </a>
                        </td>
                        <td>
                            <span class="badge bg-<?= 
                                $donor['donor_type'] === 'individual' ? 'primary' : 
                                ($donor['donor_type'] === 'corporate' ? 'success' : 
                                ($donor['donor_type'] === 'organization' ? 'info' : 'secondary')) 
                            ?>">
                                <?= ucfirst($donor['donor_type']) ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($donor['email'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($donor['phone'] ?? 'N/A') ?></td>
                        <td class="text-success fw-bold"><?= CURRENCY_SYMBOL ?> <?= number_format($donor['total_donations'] ?? 0, 2) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>/donors/view/<?= $donor['id'] ?>" class="btn btn-sm btn-outline-primary" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="<?= BASE_URL ?>/donors/edit/<?= $donor['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="<?= BASE_URL ?>/donors/delete/<?= $donor['id'] ?>" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this donor?');">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if (!empty($donors) && isset($pagination['totalPages']) && $pagination['totalPages'] > 1): ?>
<nav aria-label="Page navigation" class="mt-4">
    <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $pagination['totalPages']; $i++): ?>
        <li class="page-item <?= ($i == $pagination['page']) ? 'active' : '' ?>">
            <a class="page-link" href="<?= BASE_URL ?>/donors?page=<?= $i ?>&search=<?= urlencode($search ?? '') ?>&type=<?= urlencode($type ?? '') ?>">
                <?= $i ?>
            </a>
        </li>
        <?php endfor; ?>
    </ul>
</nav>
<?php endif; ?>

<?php
$content = ob_get_clean();
require_once APP_PATH . '/views/layouts/main.php';

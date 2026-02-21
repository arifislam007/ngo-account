<?php
$breadcrumbs = '<li class="breadcrumb-item"><a href="' . BASE_URL . '/reports">Reports</a></li><li class="breadcrumb-item active">Donor Report</li>';

// Start output buffering
ob_start();
?>

<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-users me-2"></i>Donor Report</h1>
        <a href="<?= BASE_URL ?>/reports" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Reports
        </a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card bg-primary">
            <h6 class="text-white-50">Total Donors</h6>
            <h3><?= $totalDonors ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-success">
            <h6 class="text-white-50">Total Donations</h6>
            <h3><?= CURRENCY_SYMBOL ?> <?= number_format($totalDonations, 0) ?></h3>
        </div>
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
                        <th>Donation Count</th>
                        <th>Total Donations</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($donors)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No donors found</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($donors as $donor): ?>
                    <tr>
                        <td><?= htmlspecialchars($donor['donor_code']) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>/donors/view/<?= $donor['id'] ?>"><?= htmlspecialchars($donor['donor_name']) ?></a>
                        </td>
                        <td><span class="badge bg-<?= $donor['donor_type'] === 'individual' ? 'primary' : 'info' ?>"><?= ucfirst($donor['donor_type']) ?></span></td>
                        <td><?= htmlspecialchars($donor['email'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($donor['phone'] ?? 'N/A') ?></td>
                        <td><?= $donor['donation_count'] ?? 0 ?></td>
                        <td class="text-success fw-bold"><?= CURRENCY_SYMBOL ?> <?= number_format($donor['total_donations'] ?? 0, 2) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>/donors/view/<?= $donor['id'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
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

<?php
$content = ob_get_clean();
require_once APP_PATH . '/views/layouts/main.php';

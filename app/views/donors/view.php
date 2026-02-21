<?php
$breadcrumbs = '<li class="breadcrumb-item"><a href="' . BASE_URL . '/donors">Donors</a></li><li class="breadcrumb-item active">' . htmlspecialchars($donor['donor_name']) . '</li>';

// Start output buffering
ob_start();
?>

<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-user me-2"></i><?= htmlspecialchars($donor['donor_name']) ?></h1>
        <div>
            <a href="<?= BASE_URL ?>/donors/edit/<?= $donor['id'] ?>" class="btn btn-secondary">
                <i class="fas fa-edit me-2"></i>Edit Donor
            </a>
            <a href="<?= BASE_URL ?>/donations/create?donor_id=<?= $donor['id'] ?>" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add Donation
            </a>
        </div>
    </div>
</div>

<?php if (isset($_SESSION['flash'])): ?>
<div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show" role="alert">
    <?= $_SESSION['flash']['message'] ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php unset($_SESSION['flash']); endif; ?>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle me-2"></i>Donor Information
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td><strong>Donor Code:</strong></td>
                        <td><?= htmlspecialchars($donor['donor_code']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Type:</strong></td>
                        <td><span class="badge bg-<?= 
                            $donor['donor_type'] === 'individual' ? 'primary' : 
                            ($donor['donor_type'] === 'corporate' ? 'success' : 
                            ($donor['donor_type'] === 'organization' ? 'info' : 'secondary')) 
                        ?>"><?= ucfirst($donor['donor_type']) ?></span></td>
                    </tr>
                    <tr>
                        <td><strong>Email:</strong></td>
                        <td><?= htmlspecialchars($donor['email'] ?? 'N/A') ?></td>
                    </tr>
                    <tr>
                        <td><strong>Phone:</strong></td>
                        <td><?= htmlspecialchars($donor['phone'] ?? 'N/A') ?></td>
                    </tr>
                    <tr>
                        <td><strong>Address:</strong></td>
                        <td><?= htmlspecialchars($donor['address'] ?? 'N/A') ?></td>
                    </tr>
                    <tr>
                        <td><strong>Country:</strong></td>
                        <td><?= htmlspecialchars($donor['country'] ?? 'N/A') ?></td>
                    </tr>
                    <tr>
                        <td><strong>Tax Exempt:</strong></td>
                        <td><?= $donor['tax_exempt'] ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>' ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="row">
            <div class="col-md-4">
                <div class="stat-card bg-success">
                    <h6 class="text-white-50 mb-1">Total Donations</h6>
                    <h3><?= CURRENCY_SYMBOL ?> <?= number_format($donor['total_donations'] ?? 0, 2) ?></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card bg-primary">
                    <h6 class="text-white-50 mb-1">Donation Count</h6>
                    <h3><?= $donor['donation_count'] ?? 0 ?></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card bg-info">
                    <h6 class="text-white-50 mb-1">Average Donation</h6>
                    <h3><?= CURRENCY_SYMBOL ?> <?= number_format($donor['avg_donation'] ?? 0, 2) ?></h3>
                </div>
            </div>
        </div>
        <div class="card mt-4">
            <div class="card-header">
                <i class="fas fa-history me-2"></i>Donation History
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Fund</th>
                                <th>Amount</th>
                                <th>Receipt</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($donations)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No donations yet</td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($donations as $donation): ?>
                            <tr>
                                <td><?= date(DISPLAY_DATE_FORMAT, strtotime($donation['donation_date'])) ?></td>
                                <td><?= ucfirst($donation['donation_type']) ?></td>
                                <td><?= htmlspecialchars($donation['fund_name'] ?? 'General') ?></td>
                                <td class="text-success fw-bold"><?= CURRENCY_SYMBOL ?> <?= number_format($donation['amount'], 2) ?></td>
                                <td>
                                    <?php if ($donation['receipt_issued']): ?>
                                    <a href="<?= BASE_URL ?>/donations/printReceipt/<?= $donation['id'] ?>" class="btn btn-sm btn-outline-success" target="_blank">
                                        <i class="fas fa-file-invoice"></i> <?= $donation['receipt_number'] ?>
                                    </a>
                                    <?php else: ?>
                                    <span class="badge bg-warning">Pending</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once APP_PATH . '/views/layouts/main.php';

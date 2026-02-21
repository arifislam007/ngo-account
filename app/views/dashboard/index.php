<?php
$breadcrumbs = '<li class="breadcrumb-item active">Dashboard</li>';

// Start output buffering
ob_start();
?>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card bg-primary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-white-50 mb-1">Today's Income</h6>
                    <h3 class="mb-0"><?= CURRENCY_SYMBOL ?> <?= number_format($todayDonations, 2) ?></h3>
                </div>
                <i class="fas fa-donate stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-danger">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-white-50 mb-1">Today's Expenses</h6>
                    <h3 class="mb-0"><?= CURRENCY_SYMBOL ?> <?= number_format($todayExpenses, 2) ?></h3>
                </div>
                <i class="fas fa-file-invoice-dollar stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-white-50 mb-1">This Month</h6>
                    <h3 class="mb-0"><?= CURRENCY_SYMBOL ?> <?= number_format($monthDonations, 2) ?></h3>
                </div>
                <i class="fas fa-calendar-alt stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-white-50 mb-1">Total Funds</h6>
                    <h3 class="mb-0"><?= $totalFunds ?></h3>
                </div>
                <i class="fas fa-piggy-bank stat-icon"></i>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-chart-line me-2"></i> Income vs Expenses</span>
                    <span class="text-muted">Year <?= date('Y') ?></span>
                </div>
            </div>
            <div class="card-body">
                <canvas id="incomeExpenseChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-chart-pie me-2"></i> Quick Stats
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Year Income</span>
                        <strong><?= CURRENCY_SYMBOL ?> <?= number_format($yearDonations, 0) ?></strong>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Year Expenses</span>
                        <strong><?= CURRENCY_SYMBOL ?> <?= number_format($yearExpenses, 0) ?></strong>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-danger" style="width: 100%"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Fund Balance</span>
                        <strong><?= CURRENCY_SYMBOL ?> <?= number_format($totalFundBalance, 0) ?></strong>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                </div>
                <hr>
                <div class="text-center">
                    <h5 class="text-success">Surplus: <?= CURRENCY_SYMBOL ?> <?= number_format($yearDonations - $yearExpenses, 0) ?></h5>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-history me-2"></i> Recent Donations</span>
                    <a href="<?= BASE_URL ?>/donations" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Donor</th>
                                <th>Amount</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentDonations)): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted">No recent donations</td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($recentDonations as $donation): ?>
                            <tr>
                                <td>
                                    <?= $donation['is_anonymous'] ? 'Anonymous' : htmlspecialchars($donation['donor_name']) ?>
                                </td>
                                <td class="text-success fw-bold"><?= CURRENCY_SYMBOL ?> <?= number_format($donation['amount'], 0) ?></td>
                                <td><?= date(DISPLAY_DATE_FORMAT, strtotime($donation['donation_date'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-file-invoice me-2"></i> Recent Expenses</span>
                    <a href="<?= BASE_URL ?>/expenses" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentExpenses)): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted">No recent expenses</td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($recentExpenses as $expense): ?>
                            <tr>
                                <td><?= htmlspecialchars(substr($expense['description'], 0, 30)) ?>...</td>
                                <td class="text-danger fw-bold"><?= CURRENCY_SYMBOL ?> <?= number_format($expense['amount'], 0) ?></td>
                                <td>
                                    <span class="badge bg-<?= $expense['approval_status'] == 'approved' ? 'success' : ($expense['approval_status'] == 'pending' ? 'warning' : 'danger') ?>">
                                        <?= ucfirst($expense['approval_status']) ?>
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
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-star me-2"></i> Top Donors</span>
                    <a href="<?= BASE_URL ?>/reports/donor" class="btn btn-sm btn-outline-primary">View Report</a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Donor</th>
                                <th>Type</th>
                                <th>Total Donations</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($topDonors)): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted">No donors yet</td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($topDonors as $donor): ?>
                            <tr>
                                <td><?= htmlspecialchars($donor['donor_name']) ?></td>
                                <td><?= ucfirst($donor['donor_type']) ?></td>
                                <td class="text-success fw-bold"><?= CURRENCY_SYMBOL ?> <?= number_format($donor['total_donations'], 0) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-calendar-check me-2"></i> Upcoming Events</span>
                    <a href="<?= BASE_URL ?>/events" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Event</th>
                                <th>Type</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($upcomingEvents)): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted">No upcoming events</td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($upcomingEvents as $event): ?>
                            <tr>
                                <td><?= htmlspecialchars($event['event_name']) ?></td>
                                <td><?= ucfirst($event['event_type']) ?></td>
                                <td><?= date(DISPLAY_DATE_FORMAT, strtotime($event['start_date'])) ?></td>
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

<script>
// Income vs Expenses Chart
const ctx = document.getElementById('incomeExpenseChart').getContext('2d');
const incomeExpenseChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= $chartLabels ?>,
        datasets: [
            {
                label: 'Income',
                data: <?= $chartDonations ?>,
                backgroundColor: 'rgba(40, 167, 69, 0.8)',
                borderColor: 'rgba(40, 167, 69, 1)',
                borderWidth: 1
            },
            {
                label: 'Expenses',
                data: <?= $chartExpenses ?>,
                backgroundColor: 'rgba(220, 53, 69, 0.8)',
                borderColor: 'rgba(220, 53, 69, 1)',
                borderWidth: 1
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '<?= CURRENCY_SYMBOL ?> ' + value.toLocaleString();
                    }
                }
            }
        }
    }
});
</script>

<?php
$content = ob_get_clean();
require_once APP_PATH . '/views/layouts/main.php';

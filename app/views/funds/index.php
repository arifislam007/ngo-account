<?php
$breadcrumbs = '<li class="breadcrumb-item active">Funds</li>';

ob_start();
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <h1><i class="fas fa-piggy-bank me-2"></i> Funds Management</h1>
    <a href="<?= BASE_URL ?>/funds/create" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i> Create New Fund
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/funds" method="GET" class="row g-3">
            <div class="col-md-3">
                <input type="text" class="form-control" name="search" placeholder="Search funds..." value="<?= htmlspecialchars($search ?? '') ?>">
            </div>
            <div class="col-md-2">
                <select class="form-select" name="type">
                    <option value="">All Types</option>
                    <option value="restricted" <?= ($type ?? '') == 'restricted' ? 'selected' : '' ?>>Restricted</option>
                    <option value="unrestricted" <?= ($type ?? '') == 'unrestricted' ? 'selected' : '' ?>>Unrestricted</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="category">
                    <option value="">All Categories</option>
                    <option value="education" <?= ($category ?? '') == 'education' ? 'selected' : '' ?>>Education</option>
                    <option value="skill_development" <?= ($category ?? '') == 'skill_development' ? 'selected' : '' ?>>Skill Development</option>
                    <option value="social_welfare" <?= ($category ?? '') == 'social_welfare' ? 'selected' : '' ?>>Social Welfare</option>
                    <option value="event" <?= ($category ?? '') == 'event' ? 'selected' : '' ?>>Event</option>
                    <option value="general" <?= ($category ?? '') == 'general' ? 'selected' : '' ?>>General</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="status">
                    <option value="active" <?= ($status ?? 'active') == 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="completed" <?= ($status ?? '') == 'completed' ? 'selected' : '' ?>>Completed</option>
                    <option value="suspended" <?= ($status ?? '') == 'suspended' ? 'selected' : '' ?>>Suspended</option>
                    <option value="all" <?= ($status ?? '') == 'all' ? 'selected' : '' ?>>All</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-2"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Fund Code</th>
                        <th>Fund Name</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Target</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($funds)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No funds found</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($funds as $fund): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($fund['fund_code']) ?></code></td>
                        <td>
                            <strong><?= htmlspecialchars($fund['fund_name']) ?></strong>
                            <br>
                            <small class="text-muted"><?= htmlspecialchars(substr($fund['description'] ?? '', 0, 50)) ?>...</small>
                        </td>
                        <td>
                            <span class="badge bg-<?= $fund['fund_type'] == 'restricted' ? 'info' : 'secondary' ?>">
                                <?= ucfirst($fund['fund_type']) ?>
                            </span>
                        </td>
                        <td><?= ucfirst(str_replace('_', ' ', $fund['fund_category'])) ?></td>
                        <td><?= CURRENCY_SYMBOL ?> <?= number_format($fund['target_amount'], 0) ?></td>
                        <td class="fw-bold <?= $fund['current_balance'] >= 0 ? 'text-success' : 'text-danger' ?>">
                            <?= CURRENCY_SYMBOL ?> <?= number_format($fund['current_balance'], 0) ?>
                        </td>
                        <td>
                            <span class="badge bg-<?= $fund['status'] == 'active' ? 'success' : ($fund['status'] == 'completed' ? 'primary' : 'warning') ?>">
                                <?= ucfirst($fund['status']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>/funds/view/<?= $fund['id'] ?>" class="btn btn-outline-primary" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?= BASE_URL ?>/funds/edit/<?= $fund['id'] ?>" class="btn btn-outline-secondary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= BASE_URL ?>/funds/delete/<?= $fund['id'] ?>" class="btn btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this fund?')">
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
                    <a class="page-link" href="<?= BASE_URL ?>/funds?page=<?= $i ?>&search=<?= urlencode($search ?? '') ?>&type=<?= urlencode($type ?? '') ?>&category=<?= urlencode($category ?? '') ?>">
                        <?= $i ?>
                    </a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-chart-pie me-2"></i> Fund Distribution by Category
            </div>
            <div class="card-body">
                <canvas id="fundChart" height="80"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
const fundChart = new Chart(document.getElementById('fundChart'), {
    type: 'doughnut',
    data: {
        labels: ['Education', 'Skill Development', 'Social Welfare', 'Event', 'General'],
        datasets: [{
            data: [
                <?php 
                $categories = ['education', 'skill_development', 'social_welfare', 'event', 'general'];
                foreach ($categories as $cat) {
                    $total = 0;
                    foreach ($funds as $f) {
                        if ($f['fund_category'] == $cat && $f['status'] == 'active') {
                            $total += $f['current_balance'];
                        }
                    }
                    echo $total . ',';
                }
                ?>
            ],
            backgroundColor: [
                '#198754',
                '#0d6efd',
                '#ffc107',
                '#dc3545',
                '#6c757d'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'right'
            }
        }
    }
});
</script>

<?php
$content = ob_get_clean();
require_once APP_PATH . '/views/layouts/main.php';

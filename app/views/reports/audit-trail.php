<?php
$breadcrumbs = '<li class="breadcrumb-item"><a href="' . BASE_URL . '/reports">Reports</a></li><li class="breadcrumb-item active">Audit Trail</li>';

// Start output buffering
ob_start();
?>

<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-history me-2"></i>Audit Trail</h1>
        <a href="<?= BASE_URL ?>/reports" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Reports
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= BASE_URL ?>/reports/audit-trail" class="row g-3">
            <div class="col-md-2">
                <label for="user_id" class="form-label">User</label>
                <select class="form-select" id="user_id" name="user_id">
                    <option value="">All Users</option>
                    <?php foreach ($users as $u): ?>
                    <option value="<?= $u['id'] ?>" <?= ($userId ?? '') == $u['id'] ? 'selected' : '' ?>><?= htmlspecialchars($u['full_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label for="action_type" class="form-label">Action</label>
                <select class="form-select" id="action_type" name="action_type">
                    <option value="">All Actions</option>
                    <option value="create" <?= ($actionType ?? '') == 'create' ? 'selected' : '' ?>>Create</option>
                    <option value="read" <?= ($actionType ?? '') == 'read' ? 'selected' : '' ?>>Read</option>
                    <option value="update" <?= ($actionType ?? '') == 'update' ? 'selected' : '' ?>>Update</option>
                    <option value="delete" <?= ($actionType ?? '') == 'delete' ? 'selected' : '' ?>>Delete</option>
                    <option value="login" <?= ($actionType ?? '') == 'login' ? 'selected' : 'login' ?>>Login</option>
                    <option value="logout" <?= ($actionType ?? '') == 'logout' ? 'selected' : '' ?>>Logout</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="table_name" class="form-label">Table</label>
                <select class="form-select" id="table_name" name="table_name">
                    <option value="">All Tables</option>
                    <option value="users" <?= ($tableName ?? '') == 'users' ? 'selected' : '' ?>>Users</option>
                    <option value="donors" <?= ($tableName ?? '') == 'donors' ? 'selected' : '' ?>>Donors</option>
                    <option value="donations" <?= ($tableName ?? '') == 'donations' ? 'selected' : '' ?>>Donations</option>
                    <option value="funds" <?= ($tableName ?? '') == 'funds' ? 'selected' : '' ?>>Funds</option>
                    <option value="expenses" <?= ($tableName ?? '') == 'expenses' ? 'selected' : '' ?>>Expenses</option>
                    <option value="events" <?= ($tableName ?? '') == 'events' ? 'selected' : '' ?>>Events</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date" class="form-control" id="start_date" name="start_date" value="<?= $startDate ?? '' ?>">
            </div>
            <div class="col-md-2">
                <label for="end_date" class="form-label">End Date</label>
                <input type="date" class="form-control" id="end_date" name="end_date" value="<?= $endDate ?? '' ?>">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-2"></i>Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Timestamp</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Table</th>
                    <th>Record ID</th>
                    <th>Description</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($logs)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No audit logs found</td></tr>
                <?php else: ?>
                <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?= date(DISPLAY_DATE_TIME_FORMAT, strtotime($log['created_at'])) ?></td>
                    <td><?= htmlspecialchars($log['full_name'] ?? $log['username'] ?? 'System') ?></td>
                    <td>
                        <span class="badge bg-<?= 
                            $log['action_type'] === 'create' ? 'success' : 
                            ($log['action_type'] === 'update' ? 'warning' : 
                            ($log['action_type'] === 'delete' ? 'danger' : 
                            ($log['action_type'] === 'login' ? 'info' : 'secondary'))) 
                        ?>">
                            <?= ucfirst($log['action_type']) ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($log['table_name'] ?? 'N/A') ?></td>
                    <td><?= $log['record_id'] ?? 'N/A' ?></td>
                    <td><?= htmlspecialchars($log['description'] ?? 'No description') ?></td>
                    <td><?= htmlspecialchars($log['ip_address'] ?? 'N/A') ?></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once APP_PATH . '/views/layouts/main.php';

<?php
$breadcrumbs = '<li class="breadcrumb-item active">Events</li>';

// Start output buffering
ob_start();
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <h1><i class="fas fa-calendar-alt me-2"></i> Events Management</h1>
    <a href="<?= BASE_URL ?>/events/create" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i> Create New Event
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/events" method="GET" class="row g-3">
            <div class="col-md-3">
                <input type="text" class="form-control" name="search" placeholder="Search events..." value="<?= htmlspecialchars($search ?? '') ?>">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="status">
                    <option value="">All Status</option>
                    <option value="planning" <?= ($status ?? '') == 'planning' ? 'selected' : '' ?>>Planning</option>
                    <option value="upcoming" <?= ($status ?? '') == 'upcoming' ? 'selected' : '' ?>>Upcoming</option>
                    <option value="ongoing" <?= ($status ?? '') == 'ongoing' ? 'selected' : '' ?>>Ongoing</option>
                    <option value="completed" <?= ($status ?? '') == 'completed' ? 'selected' : '' ?>>Completed</option>
                    <option value="cancelled" <?= ($status ?? '') == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" name="type">
                    <option value="">All Types</option>
                    <option value="fundraiser" <?= ($type ?? '') == 'fundraiser' ? 'selected' : '' ?>>Fundraiser</option>
                    <option value="awareness" <?= ($type ?? '') == 'awareness' ? 'selected' : '' ?>>Awareness</option>
                    <option value="workshop" <?= ($type ?? '') == 'workshop' ? 'selected' : '' ?>>Workshop</option>
                    <option value="festival" <?= ($type ?? '') == 'festival' ? 'selected' : '' ?>>Festival</option>
                    <option value="meeting" <?= ($type ?? '') == 'meeting' ? 'selected' : '' ?>>Meeting</option>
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
                        <th>Event Code</th>
                        <th>Event Name</th>
                        <th>Type</th>
                        <th>Start Date</th>
                        <th>Venue</th>
                        <th>Budget</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($events)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No events found</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($events as $event): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($event['event_code']) ?></code></td>
                        <td>
                            <strong><?= htmlspecialchars($event['event_name']) ?></strong>
                        </td>
                        <td>
                            <span class="badge bg-<?= 
                                $event['event_type'] === 'fundraiser' ? 'success' : 
                                ($event['event_type'] === 'awareness' ? 'info' : 
                                ($event['event_type'] === 'workshop' ? 'primary' : 'secondary')) 
                            ?>">
                                <?= ucfirst($event['event_type']) ?>
                            </span>
                        </td>
                        <td><?= date(DISPLAY_DATE_FORMAT, strtotime($event['start_date'])) ?></td>
                        <td><?= htmlspecialchars($event['venue'] ?? 'N/A') ?></td>
                        <td><?= CURRENCY_SYMBOL ?> <?= number_format($event['budget'] ?? 0, 0) ?></td>
                        <td>
                            <span class="badge bg-<?= 
                                $event['status'] === 'active' ? 'success' : 
                                ($event['status'] === 'completed' ? 'primary' : 
                                ($event['status'] === 'upcoming' ? 'info' : 
                                ($event['status'] === 'ongoing' ? 'warning' : 'danger'))) 
                            ?>">
                                <?= ucfirst($event['status']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>/events/view/<?= $event['id'] ?>" class="btn btn-outline-primary" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?= BASE_URL ?>/events/edit/<?= $event['id'] ?>" class="btn btn-outline-secondary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= BASE_URL ?>/events/delete/<?= $event['id'] ?>" class="btn btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this event?')">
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
        
        <?php if (!empty($pagination['totalPages']) && $pagination['totalPages'] > 1): ?>
        <nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination justify-content-center mb-0">
                <?php for ($i = 1; $i <= $pagination['totalPages']; $i++): ?>
                <li class="page-item <?= $i == $pagination['page'] ? 'active' : '' ?>">
                    <a class="page-link" href="<?= BASE_URL ?>/events?page=<?= $i ?>&search=<?= urlencode($search ?? '') ?>&status=<?= urlencode($status ?? '') ?>&type=<?= urlencode($type ?? '') ?>">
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

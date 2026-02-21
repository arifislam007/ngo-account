<?php
$breadcrumbs = '<li class="breadcrumb-item"><a href="' . BASE_URL . '/donors">Donors</a></li><li class="breadcrumb-item active">Create</li>';

// Start output buffering
ob_start();
?>

<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-user-plus me-2"></i>Add New Donor</h1>
        <a href="<?= BASE_URL ?>/donors" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to List
        </a>
    </div>
</div>

<?php if (isset($_SESSION['flash'])): ?>
<div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show" role="alert">
    <?= $_SESSION['flash']['message'] ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php unset($_SESSION['flash']); endif; ?>

<div class="card">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/donors/store" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="donor_type" class="form-label">Donor Type <span class="text-danger">*</span></label>
                    <select class="form-select" id="donor_type" name="donor_type" required>
                        <option value="">Select Type</option>
                        <option value="individual">Individual</option>
                        <option value="organization">Organization</option>
                        <option value="corporate">Corporate</option>
                        <option value="government">Government</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="donor_name" class="form-label">Donor Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="donor_name" name="donor_name" required maxlength="150">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" class="form-control" id="phone" name="phone">
                </div>
            </div>
            
            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea class="form-control" id="address" name="address" rows="3"></textarea>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="country" class="form-label">Country</label>
                    <input type="text" class="form-control" id="country" name="country" value="Bangladesh">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="nid_passport" class="form-label">NID/Passport Number</label>
                    <input type="text" class="form-control" id="nid_passport" name="nid_passport">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="preferred_contact" class="form-label">Preferred Contact Method</label>
                    <select class="form-select" id="preferred_contact" name="preferred_contact">
                        <option value="email">Email</option>
                        <option value="phone">Phone</option>
                        <option value="mail">Mail</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="tax_exempt" class="form-label">Tax Exempt</label>
                    <select class="form-select" id="tax_exempt" name="tax_exempt">
                        <option value="0">No</option>
                        <option value="1">Yes</option>
                    </select>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="notes" class="form-label">Notes</label>
                <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Additional notes about the donor..."></textarea>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="reset" class="btn btn-secondary me-md-2">
                    <i class="fas fa-redo me-2"></i>Reset
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Create Donor
                </button>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once APP_PATH . '/views/layouts/main.php';

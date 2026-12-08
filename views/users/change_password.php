<?php include BASE_PATH . '/views/layouts/header.php'; ?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Change Password</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <?php include BASE_PATH . '/views/includes/alerts.php'; ?>

            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-key mr-2"></i>Set a new password</h3>
                        </div>

                        <form action="<?php echo BASE_URL; ?>/user/changePassword/<?php echo (int)$target_user_id; ?>" method="POST">
                            <div class="card-body">
                                <div class="form-group">
                                    <label>New Password *</label>
                                    <input type="password" name="new_password" class="form-control" minlength="6" required>
                                    <small class="form-text text-muted">At least 6 characters.</small>
                                </div>

                                <div class="form-group">
                                    <label>Confirm New Password *</label>
                                    <input type="password" name="confirm_password" class="form-control" minlength="6" required>
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Password
                                </button>
                                <a href="<?php echo BASE_URL; ?>/dashboard" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include BASE_PATH . '/views/layouts/footer.php'; ?>

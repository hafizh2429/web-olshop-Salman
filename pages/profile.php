<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/helpers.php';

if (!is_logged_in()) {
    header('Location: /login');
    exit;
}

$user = current_user();

include __DIR__ . '/../components/user_dashboard_header.php';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">My Profile</h1>
</div>

<form>
    <div class="row">
        <div class="col-md-8">
            <div class="mb-3 row">
                <label for="username" class="col-sm-3 col-form-label">Username</label>
                <div class="col-sm-9">
                    <input type="text" readonly class="form-control-plaintext" id="username" value="<?= e($user['name']) ?>">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="email" class="col-sm-3 col-form-label">Email</label>
                <div class="col-sm-9">
                    <input type="email" readonly class="form-control-plaintext" id="email" value="<?= e($user['email']) ?>">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="phone" class="col-sm-3 col-form-label">Phone Number</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" id="phone">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="store_name" class="col-sm-3 col-form-label">Store Name</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" id="store_name">
                </div>
            </div>
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label">Gender</label>
                <div class="col-sm-9">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="male" value="male">
                        <label class="form-check-label" for="male">Male</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="female" value="female">
                        <label class="form-check-label" for="female">Female</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="other" value="other">
                        <label class="form-check-label" for="other">Other</label>
                    </div>
                </div>
            </div>
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label">Date of Birth</label>
                <div class="col-sm-9">
                    <div class="row">
                        <div class="col">
                            <select class="form-select">
                                <option selected>Day</option>
                                <?php for ($i = 1; $i <= 31; $i++): ?>
                                    <option value="<?= $i ?>"><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col">
                            <select class="form-select">
                                <option selected>Month</option>
                                <?php for ($i = 1; $i <= 12; $i++): ?>
                                    <option value="<?= $i ?>"><?= date('F', mktime(0, 0, 0, $i, 10)) ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col">
                            <select class="form-select">
                                <option selected>Year</option>
                                <?php for ($i = date('Y'); $i >= 1900; $i--): ?>
                                    <option value="<?= $i ?>"><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mb-3 row">
                <div class="col-sm-9 offset-sm-3">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="text-center">
                <img src="/public/admin_template/images/user.png" class="img-thumbnail rounded-circle" alt="...">
                <button type="button" class="btn btn-light mt-2">Select Image</button>
                <div class="form-text">File size: maximum 1 MB</div>
                <div class="form-text">File extension: .JPEG, .PNG</div>
            </div>
        </div>
    </div>
</form>

<?php include __DIR__ . '/../components/user_dashboard_footer.php'; ?>

<?php
// Admin Filter Form
?>

<!-- Mobile Filters -->
<div class="card mb-3 d-md-none">
    <div class="card-header" style="background:#2c303b; cursor:pointer;" data-toggle="collapse" data-target="#mobileFilters" aria-expanded="false">
        <div class="d-flex justify-content-between align-items-center">
            <strong class="text-white">Filters</strong>
            <i class="fa fa-chevron-down text-white" id="filterIcon"></i>
        </div>
    </div>
    <div class="collapse" id="mobileFilters">
        <div class="card-body">
            <form method="get" class="form-row">
                <div class="form-group col-12 col-sm-6 col-md-3">
    <label for="purok">Purok</label>
    <select name="purok" id="purok" class="form-control">
        <option value="">All Purok</option>
        <?php foreach($purokOptions as $purok): ?>
            <option value="<?= htmlspecialchars($purok); ?>" <?= ($selectedPurok==$purok?'selected':''); ?>>
                <?= htmlspecialchars($purok); ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>


                <div class="form-group col-12 col-sm-6 col-md-3">
                    <label for="min_members">Min Members</label>
                    <input type="number" min="0" name="min_members" id="min_members" class="form-control" value="<?= $minMembers !== '' ? (int)$minMembers : ''; ?>">
                </div>

                <div class="form-group col-12 col-sm-6 col-md-3">
                    <label for="max_members">Max Members</label>
                    <input type="number" min="0" name="max_members" id="max_members" class="form-control" value="<?= $maxMembers !== '' ? (int)$maxMembers : ''; ?>">
                </div>

                <div class="form-group col-12 col-sm-6 col-md-3">
                    <label for="role">Role in Family</label>
                    <select name="role" id="role" class="form-control">
                        <option value="">All Roles</option>
                        <?php foreach($roleOptions as $role): ?>
                            <option value="<?= htmlspecialchars($role); ?>" <?= ($selectedRole==$role?'selected':''); ?>><?= htmlspecialchars($role); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group col-12 col-sm-6 col-md-3">
                    <label for="sex">Sex</label>
                    <select name="sex" id="sex" class="form-control">
                        <option value="">All</option>
                        <?php foreach($sexOptions as $sex): ?>
                            <option value="<?= htmlspecialchars($sex); ?>" <?= ($selectedSex==$sex?'selected':''); ?>><?= htmlspecialchars($sex); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group col-12 col-sm-6 col-md-3">
                    <label for="min_age">Min Age</label>
                    <input type="number" min="0" max="150" name="min_age" id="min_age" class="form-control" value="<?= $minAge !== '' ? (int)$minAge : ''; ?>" placeholder="0">
                </div>

                <div class="form-group col-12 col-sm-6 col-md-3">
                    <label for="max_age">Max Age</label>
                    <input type="number" min="0" max="150" name="max_age" id="max_age" class="form-control" value="<?= $maxAge !== '' ? (int)$maxAge : ''; ?>" placeholder="150">
                </div>

                <div class="form-group col-12 d-flex align-items-end flex-wrap">
                    <button type="submit" class="btn btn-primary mr-2 mb-2">Apply Filters</button>
                    <a href="admin_resinfo2.php" class="btn btn-secondary mb-2">Reset</a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Desktop Filters -->
<form method="get" class="form-row mb-3 d-none d-md-flex">
    <div class="form-group col-12 col-sm-6 col-md-3">
        <label for="purok_desktop">Purok</label>
        <select name="purok" id="purok_desktop" class="form-control">
    <option value="">All Purok</option>
    <?php foreach($purokOptions as $purok): ?>
        <option value="<?= htmlspecialchars($purok); ?>" <?= ($selectedPurok==$purok?'selected':''); ?>>
            <?= htmlspecialchars($purok); ?>
        </option>
    <?php endforeach; ?>
</select>

    </div>

    <div class="form-group col-12 col-sm-6 col-md-3">
        <label for="min_members_desktop">Min Members</label>
        <input type="number" min="0" name="min_members" id="min_members_desktop" class="form-control" value="<?= $minMembers !== '' ? (int)$minMembers : ''; ?>">
    </div>

    <div class="form-group col-12 col-sm-6 col-md-3">
        <label for="max_members_desktop">Max Members</label>
        <input type="number" min="0" name="max_members" id="max_members_desktop" class="form-control" value="<?= $maxMembers !== '' ? (int)$maxMembers : ''; ?>">
    </div>

    <div class="form-group col-12 col-sm-6 col-md-3">
        <label for="role_desktop">Role in Family</label>
        <select name="role" id="role_desktop" class="form-control">
            <option value="">All Roles</option>
            <?php foreach($roleOptions as $role): ?>
                <option value="<?= htmlspecialchars($role); ?>" <?= ($selectedRole==$role?'selected':''); ?>><?= htmlspecialchars($role); ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group col-12 col-sm-6 col-md-3">
        <label for="sex_desktop">Sex</label>
        <select name="sex" id="sex_desktop" class="form-control">
            <option value="">All</option>
            <?php foreach($sexOptions as $sex): ?>
                <option value="<?= htmlspecialchars($sex); ?>" <?= ($selectedSex==$sex?'selected':''); ?>><?= htmlspecialchars($sex); ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group col-12 col-sm-6 col-md-3">
        <label for="min_age_desktop">Min Age</label>
        <input type="number" min="0" max="150" name="min_age" id="min_age_desktop" class="form-control" value="<?= $minAge !== '' ? (int)$minAge : ''; ?>" placeholder="0">
    </div>

    <div class="form-group col-12 col-sm-6 col-md-3">
        <label for="max_age_desktop">Max Age</label>
        <input type="number" min="0" max="150" name="max_age" id="max_age_desktop" class="form-control" value="<?= $maxAge !== '' ? (int)$maxAge : ''; ?>" placeholder="150">
    </div>

    <div class="form-group col-12 col-md-12 d-flex align-items-end flex-wrap">
        <button type="submit" class="btn btn-primary mr-2 mb-2">Apply Filters</button>
        <a href="admin_resinfo2.php" class="btn btn-secondary mb-2">Reset</a>
    </div>
</form>

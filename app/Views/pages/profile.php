<?php

/**
 * @var object $user
 */
?>
<!-- Header -->
<div class="bgSecondaryTheme text-white py-4 mb-4">
    <div class="container">
        <h1 class="mb-1">Your Profile</h1>
        <h5 class="fw-normal fst-italic mb-0"></h5>
    </div>
</div>
<div class="container">
    <div class="card">
        <div class="card-header">User Profile</div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <form action="/profileProcess" method="post" id="profile-form">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="name" name="user_name" value="<?= esc($user->user_name) ?>">
                            <label for="name">Name</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="email" name="user_email" value="<?= esc($user->user_email) ?>">
                            <label for="email">Email address</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="number" inputmode="numeric" class="form-control" id="contact" name="user_contact" value="<?= esc($user->user_contact) ?>">
                            <label for="contact">Contact</label>
                        </div>
                    </form>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="gender" value="<?= esc($user->user_gender) ?>" disabled>
                        <label for="Gender">Gender</label>
                    </div>

                </div>
                <div class="col-md-6">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control-plaintext" id="Role" value="<?= esc($user->role) ?>" disabled>
                        <label for="Role">Role</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="email" class="form-control-plaintext" id="status" value="<?= esc($user->status) ?>" disabled>
                        <label for="status">Status</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control-plaintext" id="created_at" value="<?= esc($user->created_at) ?>" disabled>
                        <label for="created_at">Created At</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control-plaintext" id="updated_at" value="<?= esc($user->updated_at) ?>" disabled>
                        <label for="updated_at">Updated At</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary" form="profile-form">Update Profile</button>
        </div>
    </div>
</div>
</div>
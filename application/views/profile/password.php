<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Ganti Password
    </h1>

    <div class="card shadow">
        <div class="card-body">

            <form action="<?= site_url('profile/update_password'); ?>" method="post">

                <div class="form-group">
                    <label>Password Baru</label>

                    <input type="password"
                           name="password_baru"
                           class="form-control"
                           required>
                </div>

                <button class="btn btn-danger">
                    Simpan Password
                </button>

            </form>

        </div>
    </div>

</div>
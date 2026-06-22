<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Profil Pengguna
    </h1>

    <div class="row">

        <div class="col-lg-4">

            <div class="card shadow mb-4">

                <div class="card-body text-center">

                    <img src="<?= base_url('assets/img/undraw_profile_2.svg') ?>"
                         class="img-fluid rounded-circle mb-3"
                         width="150">

                    <h4 class="font-weight-bold">
                        <?= $user->nama_lengkap; ?>
                    </h4>

                    <span class="badge badge-primary">
                        <?= ucfirst($user->role); ?>
                    </span>

                </div>

            </div>

        </div>

        <div class="col-lg-8">

            <div class="card shadow mb-4">

                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Informasi Pengguna
                    </h6>
                </div>

                <div class="card-body">

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Nama Lengkap</strong>
                        </div>
                        <div class="col-md-8">
                            <?= $user->nama_lengkap; ?>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Username</strong>
                        </div>
                        <div class="col-md-8">
                            <?= $user->username; ?>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Role</strong>
                        </div>
                        <div class="col-md-8">
                            <?= ucfirst($user->role); ?>
                        </div>
                    </div>

                    <hr>

                    <a href="<?= site_url('profile/edit'); ?>"
                       class="btn btn-warning">
                        <i class="fas fa-edit"></i>
                        Edit Profil
                    </a>

                    <a href="<?= site_url('profile/password'); ?>"
                       class="btn btn-danger">
                        <i class="fas fa-key"></i>
                        Ganti Password
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>
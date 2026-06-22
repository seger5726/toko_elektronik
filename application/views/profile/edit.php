<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="card shadow border-1">
    
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0">
                    <i class="fas fa-user-edit"></i> Edit Informasi Profil
                </h6>
            </div>

            <div class="card-body">

                <form action="<?= site_url('profile/update'); ?>" method="post">

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text"
                            name="nama_lengkap"
                            class="form-control form-control-lg"
                            style="font-size:15px;"
                            value="<?= $user->nama_lengkap; ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text"
                            name="username"
                            class="form-control form-control-lg"
                            style="font-size:15px;"
                            value="<?= $user->username; ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Role</label>
                        <input type="text"
                            class="form-control form-control-lg"
                            style="font-size:15px;"
                            value="<?= ucfirst($user->role); ?>"
                            readonly>
                    </div>

                    <hr>
                    <div class="text-right mt-3">
                    <button class="btn btn-primary"
                        style="font-size:15px;">    
                        <i class="fas fa-save"></i>
                        Simpan
                    </button>

                    <a href="<?= site_url('profile'); ?>"
                    class="btn btn-secondary" style="font-size:15px;">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
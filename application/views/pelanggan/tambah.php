<div class="container-fluid">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="card shadow border-0">

                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user-plus mr-2"></i>
                        Form Tambah Pelanggan
                    </h5>
                </div>

                <div class="card-body">

                    <form method="post" action="<?= site_url('pelanggan/simpan');?>">

                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nama Pelanggan</label>
                                    <input type="text"
                                           name="nama_pelanggan"
                                           class="form-control"
                                           required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Telepon</label>
                                    <input type="text"
                                           name="telepon"
                                           class="form-control"
                                           required>
                                </div>
                            </div>

                        </div>

                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat"
                                      class="form-control"
                                      rows="3"
                                      required></textarea>
                        </div>

                        <hr>

                        <button type="submit"
                                class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            Simpan
                        </button>

                        <a href="<?= site_url('pelanggan');?>"
                           class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i>
                            Kembali
                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
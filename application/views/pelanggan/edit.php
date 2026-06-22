<div class="container-fluid">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="card shadow border-0">

                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user-edit mr-2"></i>
                        Form Edit Pelanggan
                    </h5>
                </div>

                <div class="card-body">

                    <form method="post"
                          action="<?= site_url('pelanggan/update/'.$pelanggan->id_pelanggan); ?>">

                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nama Pelanggan</label>
                                    <input type="text"
                                           name="nama_pelanggan"
                                           class="form-control"
                                           value="<?= $pelanggan->nama_pelanggan; ?>"
                                           required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Telepon</label>
                                    <input type="text"
                                           name="telepon"
                                           class="form-control"
                                           value="<?= $pelanggan->telepon; ?>"
                                           required>
                                </div>
                            </div>

                        </div>

                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat"
                                      class="form-control"
                                      rows="3"
                                      required><?= $pelanggan->alamat; ?></textarea>
                        </div>

                        <hr>

                        <button type="submit"
                                class="btn btn-warning text-white">
                            <i class="fas fa-save"></i>
                            Update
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
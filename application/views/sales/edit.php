<div class="container-fluid">

```
<div class="row justify-content-center">

    <div class="col-lg-7">

        <div class="card shadow border-0">

            <div class="card-header bg-warning text-white">
                <h5 class="mb-0">
                    <i class="fas fa-user-edit mr-2"></i>
                    Form Edit Sales
                </h5>
            </div>

            <div class="card-body">

                <form method="post"
                      action="<?= site_url('sales/update/'.$sales->id_sales); ?>">

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>User Sales</label>
                                <select name="id_user"
                                        class="form-control"
                                        required>

                                    <option value="">
                                        -- Pilih User --
                                    </option>

                                    <?php foreach($users as $u): ?>
                                        <option value="<?= $u->id_user; ?>"
                                            <?= $u->id_user == $sales->id_user ? 'selected' : ''; ?>>
                                            <?= $u->username; ?>
                                        </option>
                                    <?php endforeach; ?>

                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kode Sales</label>
                                <input type="text"
                                       name="kode_sales"
                                       class="form-control"
                                       value="<?= $sales->kode_sales; ?>"
                                       required>
                            </div>
                        </div>

                    </div>

                    <div class="form-group">
                        <label>Nama Sales</label>
                        <input type="text"
                               name="nama_sales"
                               class="form-control"
                               value="<?= $sales->nama_sales; ?>"
                               required>
                    </div>

                    <hr>

                    <button type="submit"
                            class="btn btn-warning text-white">
                        <i class="fas fa-save"></i>
                        Update
                    </button>

                    <a href="<?= site_url('sales');?>"
                       class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>

                </form>

            </div>

        </div>

    </div>

</div>
```

</div>

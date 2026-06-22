<div class="card shadow">
    <div class="card-body">

        <form method="get"
              action="<?= site_url('sales_order/cetak_sales_order'); ?>"
              target="_blank">

            <div class="form-group">
                <label>Bulan</label>

                <input type="month"
                       name="bulan"
                       class="form-control">
            </div>

            <button type="submit"
                    class="btn btn-primary">

                Cetak Laporan
            </button>

        </form>

    </div>
</div>
<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<?php if (session()->getFlashData('success')): ?>
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <?= session()->getFlashData('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-6">
        <?= form_open('buy') ?>
        <?= form_hidden('username', session()->get('username')) ?>
        <?= form_hidden('total_harga', (string) $total) ?>

        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control" id="nama" name="nama"
                value="<?= old('nama', session()->get('username')) ?>" readonly>
        </div>
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <input type="text" class="form-control" id="alamat" name="alamat"
                value="<?= old('alamat') ?>" required>
        </div>
        <div class="mb-3">
            <label for="kelurahan" class="form-label">Kelurahan</label>
            <?= form_dropdown('kelurahan', ['' => ''], old('kelurahan'), [
                'id' => 'kelurahan',
                'class' => 'form-select',
                'required' => 'required',
            ]) ?>
        </div>
        <div class="mb-3">
            <label for="layanan" class="form-label">Layanan</label>
            <?= form_dropdown('layanan', ['' => '-- Pilih kelurahan terlebih dahulu --'], old('layanan'), [
                'id' => 'layanan',
                'class' => 'form-select',
                'required' => 'required',
            ]) ?>
        </div>
        <div class="mb-3">
            <label for="ongkir" class="form-label">Ongkir</label>
            <input type="number" class="form-control" id="ongkir" name="ongkir"
                value="<?= old('ongkir', 0) ?>" readonly required>
        </div>
    </div>

    <div class="col-lg-6">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item):
                    $hargaAsli = (float) $item['price'];
                    $hargaDiskon = $diskon > 0 ? max($hargaAsli - $diskon, 0) : $hargaAsli;
                    $subtotalDiskon = $hargaDiskon * $item['qty'];
                ?>
                    <tr>
                        <td><?= $item['name'] ?></td>
                        <td>
                            <?php if ($diskon > 0): ?>
                                <span class="text-danger"><del><?= number_to_currency($hargaAsli, 'IDR') ?></del></span><br>
                                <?= number_to_currency($hargaDiskon, 'IDR') ?>
                            <?php else: ?>
                                <?= number_to_currency($hargaAsli, 'IDR') ?>
                            <?php endif; ?>
                        </td>
                        <td><?= $item['qty'] ?></td>
                        <td><?= number_to_currency($subtotalDiskon, 'IDR') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="alert alert-info">
            Subtotal = <?= number_to_currency($total, 'IDR') ?><br>
            Total = <span id="total"><?= number_to_currency($total, 'IDR') ?></span>
        </div>
        <button type="submit" class="btn btn-primary">Buat Pesanan</button>
        <?= form_close() ?>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function () {
    let ongkir = 0;
    const subtotal = <?= (int) $total ?>;

    function formatRupiah(amount) {
        return 'IDR ' + amount.toLocaleString('id-ID');
    }

    function hitungTotal() {
        $('#total').text(formatRupiah(subtotal + ongkir));
        $('input[name="total_harga"]').val(subtotal + ongkir);
    }

    $('#kelurahan').select2({
        theme: 'bootstrap-5',
        ajax: {
            url: '<?= site_url('ajax/destinations') ?>',
            dataType: 'json',
            delay: 300,
            cache: true,
            data: function (params) {
                return { q: params.term };
            },
            processResults: function (data) {
                return { results: data.results };
            }
        },
        placeholder: 'Cari kelurahan...',
        minimumInputLength: 2,
        width: '100%'
    });

    $('#kelurahan').on('change', function () {
        const idKelurahan = $(this).val();
        $('#layanan').empty();
        ongkir = 0;
        $('#ongkir').val(0);
        hitungTotal();
        console.log(idKelurahan);

        if (!idKelurahan) {
            $('#layanan').append('<option value="">-- Pilih kelurahan terlebih dahulu --</option>');
            return;
        }

        $.get('<?= site_url('ajax/cost') ?>', { destination: idKelurahan }, function (data) {
            $('#layanan').append('<option value="">-- Pilih Layanan --</option>');

            $.each(data.data || [], function (i, item) {
                const label = item.description + ' (' + item.service + ') : estimasi ' + item.etd;
                $('#layanan').append(
                    $('<option></option>')
                        .val(item.service)
                        .attr('data-cost', item.cost)
                        .text(label)
                );
            });
        });
    });

    $('#layanan').on('change', function () {
        ongkir = parseInt($(this).find(':selected').data('cost'), 10) || 0;
        $('#ongkir').val(ongkir);
        hitungTotal();
    });
});
</script>
<?= $this->endSection() ?>

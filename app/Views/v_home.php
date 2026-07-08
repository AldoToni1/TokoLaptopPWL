<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<?php
if (session()->getFlashData('success')) {
    ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashData('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php
}
?>

<div class="row">
    <?php
    $diskon = session()->get('diskon') ?? 0;
    foreach ($products as $key => $item):
        $hargaAsli   = (float) $item['harga'];
        $hargaBayar  = $diskon > 0 ? max($hargaAsli - $diskon, 0) : $hargaAsli;
    ?>
        <div class="col-lg-6">
            <?= form_open('keranjang') ?>
            <?php
            echo form_hidden('id', (string) $item['id']);
            echo form_hidden('nama', $item['nama']);
            echo form_hidden('harga', (string) $hargaAsli);
            echo form_hidden('foto', $item['foto']);
            ?>
            <div class="card">
                <div class="card-body">
                    <img src="<?= base_url() . "img/" . $item['foto'] ?>" alt="..." width="50%">
                    <h5 class="card-title">
                        <?= $item['nama'] ?>
                        <?php if ($diskon > 0): ?>
                            <span class="text-danger"><del><?= number_to_currency($hargaAsli, 'IDR') ?></del></span>
                            <?= number_to_currency($hargaBayar, 'IDR') ?>
                        <?php else: ?>
                            <?= number_to_currency($hargaAsli, 'IDR') ?>
                        <?php endif; ?>
                    </h5>
                    <button type="submit" class="btn btn-info rounded-pill">Beli</button>
                </div>
            </div>
            <?= form_close() ?>
        </div>
    <?php endforeach ?>
</div>
<?= $this->endSection() ?>
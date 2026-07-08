<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<?php if (session()->getFlashData('success')): ?>
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <?= session()->getFlashData('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashData('failed')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= session()->getFlashData('failed') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

History Transaksi Pembelian
<hr>

<div class="table-responsive">
    <table class="table datatable">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">ID Pembelian</th>
                <th scope="col">Pembeli</th>
                <th scope="col">Waktu Pembelian</th>
                <th scope="col">Total Bayar</th>
                <th scope="col">Alamat</th>
                <th scope="col">Status</th>
                <th scope="col" style="min-width: 200px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($transactions)): ?>
                <?php foreach ($transactions as $index => $item): ?>
                    <tr>
                        <th scope="row"><?= $index + 1 ?></th>
                        <td><?= $item['id'] ?></td>
                        <td><?= $item['username'] ?></td>
                        <td><?= $item['created_at'] ?></td>
                        <td><?= number_to_currency($item['total_harga'], 'IDR') ?></td>
                        <td><?= $item['alamat'] ?></td>
                        <td>
                            <?= ((int) $item['status'] === 1)
                                ? '<span class="badge bg-primary">Sudah Selesai</span>'
                                : '<span class="badge bg-warning text-dark">Belum Selesai</span>' ?>
                        </td>
                        <td class="text-nowrap">
                            <div class="d-inline-flex gap-1">
                                <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#detailModal-<?= $item['id'] ?>">
                                    Detail
                                </button>
                                <a href="<?= base_url('pembelian/status/' . $item['id']) ?>" class="btn btn-info btn-sm">
                                    Ubah Status
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if (!empty($transactions)): ?>
    <?php foreach ($transactions as $item): ?>
        <div class="modal fade" id="detailModal-<?= $item['id'] ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Detail Transaksi #<?= $item['id'] ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <?php if (!empty($products[$item['id']])): ?>
                            <?php foreach ($products[$item['id']] as $index2 => $item2): ?>
                                <?= ($index2 + 1) . ')' ?>

                                <?php
                                $imagePath = FCPATH . 'img/' . $item2['foto'];

                                if (!empty($item2['foto']) && file_exists($imagePath)):
                                ?>
                                    <div class="my-2">
                                        <img src="<?= base_url('img/' . $item2['foto']) ?>" width="100" class="img-thumbnail">
                                    </div>
                                <?php endif; ?>

                                <strong><?= $item2['nama'] ?></strong>
                                <?php
                                $hargaAsli = (float) $item2['harga'];
                                $jumlah = (int) $item2['jumlah'];
                                $subtotal = (float) $item2['subtotal_harga'];
                                $diskonLine = (float) ($item2['diskon'] ?? 0);
                                $diskonPerItem = $diskonLine > 0 ? $diskonLine / $jumlah : 0;
                                $adaDiskon = $diskonLine > 0 || $subtotal < ($hargaAsli * $jumlah);
                                $hargaBayar = $adaDiskon
                                    ? ($diskonPerItem > 0 ? max($hargaAsli - $diskonPerItem, 0) : $subtotal / $jumlah)
                                    : $hargaAsli;
                                ?>
                                <?php if ($adaDiskon): ?>
                                    <span class="text-danger"><del><?= number_to_currency($hargaAsli, 'IDR') ?></del></span>
                                    <?= number_to_currency($hargaBayar, 'IDR') ?>
                                <?php else: ?>
                                    <?= number_to_currency($hargaAsli, 'IDR') ?>
                                <?php endif; ?>
                                <br>
                                <?= '(' . $jumlah . ' pcs)' ?><br>
                                <?= number_to_currency($subtotal, 'IDR') ?>
                                <hr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        Ongkir <?= number_to_currency($item['ongkir'], 'IDR') ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?= $this->endSection() ?>

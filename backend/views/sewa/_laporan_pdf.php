<?php
/** @var array $bookings */
/** @var int $totalPenyewaan */
/** @var string $tanggal */
/** @var int $totalKeseluruhan */

$tanggal = isset($tanggal) ? $tanggal : date('Y-m-d');
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Laporan Penyewaan</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 12px; color:#111; }
        h2 { margin-bottom: 4px; }
        p.meta { margin-top:0; margin-bottom:12px; }
        table { border-collapse: collapse; width: 100%; }
        table th, table td { border: 1px solid #333; padding: 6px 8px; vertical-align: middle; }
        table thead th { background: #efefef; text-align: left; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row td { font-weight: 700; background: #f7f7f7; }
    </style>
</head>
<body>
<h2>Laporan Semua Penyewaan</h2>
<p class="meta">Tanggal generate: <?= \yii\helpers\Html::encode($tanggal) ?></p>

<table>
    <thead>
    <tr>
        <th style="width:40px;">#</th>
        <th>Nama Lapangan</th>
        <th>Jam Sewa</th>
        <th style="width:80px;" class="text-center">Durasi (jam)</th>
        <th style="width:120px;" class="text-right">Biaya (Rp)</th>
        <th style="width:100px;" class="text-center">Status</th>
    </tr>
    </thead>
    <tbody>
    <?php if (!empty($bookings)): ?>
        <?php foreach ($bookings as $i => $b): ?>
            <?php
            // durasi
            $durasi = null;
            if (!empty($b->durasi)) {
                $durasi = $b->durasi;
            } elseif (!empty($b->start_time) && !empty($b->end_time)) {
                $durasi = (strtotime($b->end_time) - strtotime($b->start_time)) / 3600;
            }

            // biaya per row
            if (isset($b->total_harga) && $b->total_harga !== null) {
                $hargaRow = (int)$b->total_harga;
            } else {
                $hargaPerJam = isset($b->lapangan->harga) ? (int)$b->lapangan->harga : 0;
                if ($durasi !== null) {
                    $hargaRow = (int)round($hargaPerJam * $durasi);
                } else {
                    $hargaRow = $hargaPerJam;
                }
            }

            $statusText = isset($b->status) ? ucfirst($b->status) : '-';
            ?>
            <tr>
                <td class="text-center"><?= $i + 1 ?></td>
                <td><?= \yii\helpers\Html::encode($b->nama_lapangan ?? ($b->lapangan->nama_lapangan ?? '-')) ?></td>
                <td>
                    <?= !empty($b->start_time) ? date('H:i', strtotime($b->start_time)) : '-' ?>
                    -
                    <?= !empty($b->end_time) ? date('H:i', strtotime($b->end_time)) : (strpos($b->jam ?? '', ' - ') !== false ? explode(' - ', $b->jam)[1] : '-') ?>
                </td>
                <td class="text-center"><?= $durasi !== null ? (float)$durasi : '-' ?></td>
                <td class="text-right"><?= number_format($hargaRow, 0, ',', '.') ?></td>
                <td class="text-center"><?= \yii\helpers\Html::encode($statusText) ?></td>
            </tr>
        <?php endforeach; ?>
        <!-- total baris -->
        <tr class="total-row">
            <td colspan="4" style="text-align:right;">TOTAL KESELURUHAN</td>
            <td class="text-right"><?= number_format($totalKeseluruhan ?? 0, 0, ',', '.') ?></td>
            <td></td>
        </tr>
    <?php else: ?>
        <tr>
            <td colspan="6" class="text-center" style="padding:16px;">Tidak ada data penyewaan.</td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>
</body>
</html>

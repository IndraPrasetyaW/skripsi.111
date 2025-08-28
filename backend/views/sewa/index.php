<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var array $data */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Data Penyewaan';
?>
<div class="container py-3">
    <h2 class="mb-4"><?= Html::encode($this->title) ?></h2>

    <div class="mb-3">
        <a href="<?= Url::to(['sewa/download-laporan']) ?>" class="btn btn-primary btn-sm">Download Laporan Hari Ini (PDF)</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nama Lapangan</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th class="text-end">Biaya (Rp)</th>
                <th>Status Pembayaran</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
            <?php if (!empty($data)): ?>
                <?php foreach ($data as $i => $item): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= Html::encode($item->nama_lapangan) ?></td>
                        <td><?= date('d M Y', strtotime($item->tanggal)) ?></td>
                        <td>
                            <?= date('H:i', strtotime($item->start_time)) ?> -
                            <?= date('H:i', strtotime($item->end_time ?? (explode(' - ', $item->jam)[1] ?? $item->start_time))) ?>
                        </td>
                        <td class="text-end">
                            <?php
                            // prefer total_harga column if available
                            if (isset($item->total_harga) && $item->total_harga !== null) {
                                echo number_format($item->total_harga, 0, ',', '.');
                            } else {
                                // fallback: calculate from lapangan->harga * duration
                                $harga = $item->lapangan->harga ?? 0;
                                if (!empty($item->start_time) && !empty($item->end_time)) {
                                    $secs = strtotime($item->end_time) - strtotime($item->start_time);
                                    $hours = $secs / 3600;
                                    echo number_format((int)($harga * $hours), 0, ',', '.');
                                } else {
                                    echo number_format($harga, 0, ',', '.');
                                }
                            }
                            ?>
                        </td>
                        <td>
                            <?php $s = strtolower($item->status); ?>
                            <?php if (in_array($s, ['success','settlement','capture','berhasil'])): ?>
                                <span class="badge bg-success">Berhasil</span>
                            <?php elseif ($s === 'pending'): ?>
                                <span class="badge bg-warning text-dark">Menunggu</span>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?= Html::encode(ucfirst($item->status)) ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= Url::to(['sewa/view', 'id' => $item->id]) ?>" class="btn btn-sm btn-info">Lihat</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data penyewaan</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

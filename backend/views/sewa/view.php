<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var backend\models\Booking $model */

$this->title = 'Detail Booking #' . ($model->id ?? '');
$this->params['breadcrumbs'][] = ['label' => 'Data Penyewaan', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container py-3">
    <div class="d-flex justify-content-between align-items-start mb-3">
        <h3 class="mb-0"><?= Html::encode($this->title) ?></h3>
        <div>
            <?= Html::a('Kembali', ['index'], ['class' => 'btn btn-outline-secondary me-2']) ?>
            <?php if (!in_array(strtolower($model->status), ['success','settlement','capture'])): ?>
                <?= Html::a('Tandai Lunas', ['mark-paid', 'id' => $model->id], [
                    'class' => 'btn btn-success me-2',
                    'data' => [
                        'method' => 'post',
                        'confirm' => 'Yakin ingin menandai booking ini lunas?',
                    ],
                ]) ?>
            <?php endif; ?>
            <?= Html::a('Hapus', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'method' => 'post',
                    'confirm' => 'Yakin ingin menghapus booking ini? Tindakan ini tidak bisa dibatalkan.',
                ],
            ]) ?>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <?php if (!empty($model->lapangan) && !empty($model->lapangan->gambar)): ?>
                    <?= Html::img('@web/uploads/' . $model->lapangan->gambar, [
                        'class' => 'card-img-top img-fluid',
                        'style' => 'height:300px; object-fit:cover;',
                        'alt' => $model->lapangan->nama_lapangan
                    ]) ?>
                <?php else: ?>
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height:300px;">
                        <span class="text-muted">No Image</span>
                    </div>
                <?php endif; ?>

                <div class="card-body">
                    <h5 class="card-title"><?= Html::encode($model->nama_lapangan ?? ($model->lapangan->nama_lapangan ?? '-')) ?></h5>
                    <p class="mb-1"><strong>Lokasi:</strong> <?= Html::encode($model->lapangan->lokasi ?? '-') ?></p>
                    <p class="small text-muted mb-0">Dibuat: <?= Html::encode(date('d M Y H:i', strtotime($model->created_at ?? ''))) ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-3 shadow-sm h-100">
                <h6 class="mb-3">Informasi Booking</h6>

                <dl class="row">
                    <dt class="col-sm-5">Order ID</dt>
                    <dd class="col-sm-7"><?= Html::encode($model->order_id ?? '-') ?></dd>

                    <dt class="col-sm-5">Tanggal</dt>
                    <dd class="col-sm-7"><?= Html::encode(date('d M Y', strtotime($model->tanggal ?? ''))) ?></dd>

                    <dt class="col-sm-5">Waktu</dt>
                    <dd class="col-sm-7">
                        <?= Html::encode(date('H:i', strtotime($model->start_time ?? ''))) ?> -
                        <?= Html::encode(date('H:i', strtotime($model->end_time ?? ''))) ?>
                    </dd>

                    <dt class="col-sm-5">Durasi (jam)</dt>
                    <dd class="col-sm-7">
                        <?php
                        if (isset($model->durasi)) {
                            echo Html::encode($model->durasi);
                        } elseif (!empty($model->start_time) && !empty($model->end_time)) {
                            $secs = strtotime($model->end_time) - strtotime($model->start_time);
                            echo Html::encode($secs / 3600);
                        } else {
                            echo '-';
                        }
                        ?>
                    </dd>

                    <dt class="col-sm-5">Harga / jam</dt>
                    <dd class="col-sm-7"><?= number_format($model->harga_per_jam ?? ($model->lapangan->harga ?? 0), 0, ',', '.') ?></dd>

                    <dt class="col-sm-5">Total Harga</dt>
                    <dd class="col-sm-7">
                        <?php
                        if (isset($model->total_harga)) {
                            echo 'Rp ' . number_format($model->total_harga, 0, ',', '.');
                        } else {
                            $harga = $model->harga_per_jam ?? ($model->lapangan->harga ?? 0);
                            $dur = isset($model->durasi) ? $model->durasi : ((strtotime($model->end_time)-strtotime($model->start_time))/3600);
                            echo 'Rp ' . number_format((int)($harga * $dur), 0, ',', '.');
                        }
                        ?>
                    </dd>

                    <dt class="col-sm-5">Status</dt>
                    <dd class="col-sm-7">
                        <?php $s = strtolower($model->status); ?>
                        <?php if (in_array($s, ['success','settlement','capture','berhasil'])): ?>
                            <span class="badge bg-success">Berhasil</span>
                        <?php elseif ($s === 'pending'): ?>
                            <span class="badge bg-warning text-dark">Menunggu</span>
                        <?php elseif (in_array($s, ['cancelled','deny','expire','batal'])): ?>
                            <span class="badge bg-danger">Batal</span>
                        <?php else: ?>
                            <span class="badge bg-secondary"><?= Html::encode(ucfirst($model->status)) ?></span>
                        <?php endif; ?>
                    </dd>

                    <dt class="col-sm-5">Paid At</dt>
                    <dd class="col-sm-7"><?= $model->paid_at ? Html::encode(date('d M Y H:i', strtotime($model->paid_at))) : '-' ?></dd>

                    <dt class="col-sm-5">Reserved Until</dt>
                    <dd class="col-sm-7"><?= $model->reserved_until ? Html::encode(date('d M Y H:i', strtotime($model->reserved_until))) : '-' ?></dd>
                </dl>

                <?php if (!empty($model->bukti_bayar_path) || (!empty($model->bukti_upload))): ?>
                    <hr>
                    <h6>Bukti Pembayaran</h6>
                    <?php
                    $imgPath = null;
                    if (!empty($model->bukti_bayar_path)) $imgPath = '@web/' . ltrim($model->bukti_bayar_path, '/');
                    if (!$imgPath && !empty($model->bukti_upload)) $imgPath = '@web/uploads/' . $model->bukti_upload;
                    ?>
                    <?php if ($imgPath): ?>
                        <?= Html::a(Html::img($imgPath, ['class'=>'img-fluid', 'style'=>'max-height:300px; object-fit:contain;']), $imgPath, ['target'=>'_blank']) ?>
                    <?php endif; ?>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

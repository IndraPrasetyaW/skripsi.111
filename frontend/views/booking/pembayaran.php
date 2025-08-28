<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** Variabel yang diharapkan dari controller:
 *  - $lapangan (model Lapangan)
 *  - $selectedDate (string 'YYYY-MM-DD')
 *  - $selectedTime (string 'HH:MM - HH:MM')
 *  - $totalHarga (optional, tampil sebagai perkiraan)
 */
$this->title = 'Pembayaran';
?>
<div class="container py-3" style="margin-top:80px;">
    <div class="d-flex justify-content-between align-items-start mb-3">
        <h3 class="mb-0"><?= Html::encode($this->title) ?></h3>
        <div>
            <a href="<?= Url::to(['booking/index', 'id' => $lapangan->id ?? null, 'date' => $selectedDate ?? date('Y-m-d')]) ?>" class="btn btn-outline-secondary me-2">Kembali</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <?php if (!empty($lapangan) && !empty($lapangan->gambar)): ?>
                    <?= Html::img('@web/uploads/' . $lapangan->gambar, [
                        'class' => 'card-img-top img-fluid',
                        'style' => 'height:300px; object-fit:cover;',
                        'alt' => $lapangan->nama_lapangan
                    ]) ?>
                <?php else: ?>
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height:300px;">
                        <span class="text-muted">No Image</span>
                    </div>
                <?php endif; ?>

                <div class="card-body">
                    <h5 class="card-title"><?= Html::encode($lapangan->nama_lapangan ?? '-') ?></h5>
                    <p class="mb-1"><strong>Lokasi:</strong> <?= Html::encode($lapangan->lokasi ?? '-') ?></p>
                    <p class="small text-muted mb-0">Tanggal pilih: <?= Html::encode($selectedDate ?? '-') ?></p>
                    <p class="small text-muted mb-0">Waktu pilih: <?= Html::encode($selectedTime ?? '-') ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-3 shadow-sm h-100">
                <h6 class="mb-3">Rincian Pemesanan & Pembayaran</h6>

                <?php
                // Hitung durasi & total harga untuk display (frontend-only, server juga akan menghitung ulang saat create-reservation-ajax)
                $durasi = null;
                $displayTime = $selectedTime;
                $hargaPerJam = isset($lapangan->harga) ? (int)$lapangan->harga : 0;

                // Bersihkan waktu dari informasi harga jika ada
                if (!empty($selectedTime) && strpos($selectedTime, ' - ') !== false) {
                    list($startTime, $endTime) = array_map('trim', explode(' - ', $selectedTime));

                    // Bersihkan end_time dari format harga jika ada (contoh: "18:00Rp 90.000" -> "18:00")
                    if (preg_match('/^(\d{2}:\d{2}(?::\d{2})?)/', $endTime, $matches)) {
                        $endTime = $matches[1];
                    }

                    // Rebuild waktu yang bersih
                    $displayTime = $startTime . ' - ' . $endTime;

                    // Hitung durasi
                    try {
                        $startDateTime = new DateTime($startTime);
                        $endDateTime = new DateTime($endTime);
                        $interval = $startDateTime->diff($endDateTime);
                        $durasi = $interval->h + ($interval->i / 60);

                        // Format durasi untuk tampilan
                        if ($durasi == (int)$durasi) {
                            $durasi = (int)$durasi; // Tampilkan sebagai integer jika bulat
                        } else {
                            $durasi = number_format($durasi, 1); // Satu desimal jika ada pecahan
                        }
                    } catch (Exception $e) {
                        // Fallback calculation
                        if (@strtotime($startTime) && @strtotime($endTime)) {
                            $durasi = (strtotime($endTime) - strtotime($startTime)) / 3600;
                            $durasi = $durasi == (int)$durasi ? (int)$durasi : number_format($durasi, 1);
                        }
                    }
                }

                // Calculate average price per hour for display (akan di-override oleh controller calculation)
                $displayTotal = isset($totalHarga) ? (int)$totalHarga : ($durasi !== null ? (int)round($hargaPerJam * $durasi) : $hargaPerJam);
                $avgHargaPerJam = $durasi !== null && $durasi > 0 ? (int)round($displayTotal / $durasi) : $hargaPerJam;
                ?>

                <dl class="row">
                    <dt class="col-sm-5">Nama Lapangan</dt>
                    <dd class="col-sm-7"><?= Html::encode($lapangan->nama_lapangan ?? '-') ?></dd>

                    <dt class="col-sm-5">Tanggal</dt>
                    <dd class="col-sm-7"><?= Html::encode($selectedDate ?? '-') ?></dd>

                    <dt class="col-sm-5">Waktu</dt>
                    <dd class="col-sm-7"><?= Html::encode($displayTime ?? '-') ?></dd>

                    <dt class="col-sm-5">Durasi (jam)</dt>
                    <dd class="col-sm-7"><?= $durasi !== null ? Html::encode($durasi) : '-' ?></dd>

                    <dt class="col-sm-5">Harga rata-rata / jam</dt>
                    <dd class="col-sm-7">Rp <?= number_format($avgHargaPerJam,0,',','.') ?></dd>

                    <dt class="col-sm-5">Total (perkiraan)</dt>
                    <dd class="col-sm-7"><strong id="display-total">Rp <?= number_format($displayTotal,0,',','.') ?></strong></dd>
                </dl>

                <div class="mt-3">
                    <button id="pay-button" class="btn btn-success">Bayar Sekarang</button>
                    <a href="<?= Url::to(['booking/index', 'id' => $lapangan->id ?? null, 'date' => $selectedDate ?? date('Y-m-d')]) ?>" class="btn btn-secondary ms-2">Batal</a>
                </div>

                <p class="text-muted small mt-3">Catatan: data akan disimpan ke server saat Anda menekan <strong>Bayar Sekarang</strong>. Jika Anda menutup popup pembayaran tanpa menyelesaikan, reservation akan dibatalkan.</p>
            </div>
        </div>
    </div>
</div>

<!-- Snap JS (sandbox key, ganti dengan key anda jika perlu) -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="Mid-client-kiYQALz44zPRGk0XtntD8kn0"></script>

<script>
    (function(){
        const payBtn = document.getElementById('pay-button');
        const lapanganId = '<?= addslashes($lapangan->id ?? '') ?>';
        const selectedDate = '<?= addslashes($selectedDate ?? '') ?>';
        const selectedTime = '<?= addslashes($selectedTime ?? '') ?>';

        // CSRF token
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

        function setBtn(state, text) {
            payBtn.disabled = !!state;
            if (text) payBtn.textContent = text;
        }

        payBtn.addEventListener('click', function(){
            setBtn(true, 'Mempersiapkan pembayaran...');

            const payload = {
                id: lapanganId,
                date: selectedDate,
                time: selectedTime
            };

            fetch('<?= Url::to(['booking/create-reservation-ajax']) ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                    'X-CSRF-Token': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new URLSearchParams(payload).toString()
            }).then(r => r.json()).then(res => {
                if (!res || !res.ok) {
                    alert(res && res.message ? res.message : 'Gagal membuat reservation. Silakan coba lagi.');
                    setBtn(false, 'Bayar Sekarang');
                    return;
                }

                // Update tampilan total jika server mengembalikan angka (lebih akurat)
                if (res.totalHarga !== undefined) {
                    const el = document.getElementById('display-total');
                    el.textContent = 'Rp ' + Number(res.totalHarga).toLocaleString('id-ID');
                }

                const snapToken = res.snapToken;
                const orderId = res.orderId;

                // panggil midtrans snap
                snap.pay(snapToken, {
                    onSuccess: function(result){
                        try { localStorage.removeItem('bookingDraft'); } catch(e){}
                        window.location.href = '<?= Url::to(['booking/success']) ?>' + '?order_id=' + encodeURIComponent(orderId);
                    },
                    onPending: function(result){
                        try { localStorage.removeItem('bookingDraft'); } catch(e){}
                        window.location.href = '<?= Url::to(['booking/success']) ?>' + '?order_id=' + encodeURIComponent(orderId);
                    },
                    onError: function(result){
                        console.error('midtrans error', result);
                        alert('Terjadi kesalahan saat membuka metode pembayaran.');
                        setBtn(false, 'Bayar Sekarang');
                    },
                    onClose: function(){
                        // release reservation via ajax
                        fetch('<?= Url::to(['booking/release-reservation']) ?>', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-Token': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: JSON.stringify({})
                        }).then(r => r.json()).then(d => {
                            console.log('release', d);
                            alert('Anda menutup popup tanpa membayar. Reservation dibatalkan.');
                            window.location.href = '<?= Url::to(['booking/index', 'id' => $lapangan->id ?? '', 'date' => $selectedDate ?? date('Y-m-d')]) ?>';
                        }).catch(e => {
                            console.error(e);
                            window.location.href = '<?= Url::to(['booking/index', 'id' => $lapangan->id ?? '', 'date' => $selectedDate ?? date('Y-m-d')]) ?>';
                        });
                    }
                });

            }).catch(err => {
                console.error(err);
                alert('Gagal membuat reservation. Silakan coba lagi.');
                setBtn(false, 'Bayar Sekarang');
            });
        });
    })();
</script>
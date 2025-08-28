<?php

use yii\helpers\Url;
use yii\helpers\Html;

$this->registerCssFile(Url::to('@web/css/lapangan.css'));
$this->registerCssFile("https://cdn.jsdelivr.net/npm/bulma@0.9.3/css/bulma.min.css");
$this->registerCssFile("https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.css");
$this->registerJsFile("https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.js", ['depends' => [\yii\web\JqueryAsset::className()]]); // FullCalendar JS

$this->title = 'Booking Lapangan';
$duration = Yii::$app->request->get('duration', 1); // default 1 jam

$this->registerCss("
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f4f7f8;
        color: #333;
    }
    
.price-box {
    margin-top: 10px;
    margin-bottom: 20px;
    text-align: left; /* tombol tetap sejajar normal, tidak center */
}

.cek-btn {
    display: inline-block;
    padding: 10px 20px;
    font-size: 16px;
    border-radius: 8px;
}

/* Supaya scroll ke target tidak ketutupan navbar */
#booking-index {
    scroll-margin-top: 90px; /* sesuaikan tinggi navbar */
}

    .time-box {
        border: 1px solid #e0e0e0;
        padding: 20px;
        border-radius: 12px;
        background-color: #fff;
        display: none;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .search-results {
        border: 1px solid #e0e0e0;
        padding: 20px;
        border-radius: 12px;
        background-color: #fff;
        display: none;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        margin-top: 20px;
    }

    .time-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
    }

    .time-slot {
        background-color: #e0f7fa;
        padding: 15px;
        border-radius: 8px;
        flex: 1 1 calc(25% - 15px);
        text-align: center;
        min-width: 180px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.3s ease;
        position: relative;
    }

    .time-slot small {
        display: block;
        margin-top: 5px;
        font-weight: bold;
        color: #2e7d32;
        font-size: 0.9em;
    }

    .time-slot:hover {
        background-color: #b2ebf2;
        transform: translateY(-3px);
    }

    .time-slot.past {
        background-color: #f5f5f5;
        color: #999;
        cursor: not-allowed;
        opacity: 0.5;
    }

    .time-slot.past:hover {
        background-color: #f5f5f5;
        transform: none;
    }

    #continue-payment-button {
        display: none;
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        max-width: 100%;
        padding: 20px;
        background-color: #28a745;
        color: #fff;
        font-size: 1.3em;
        font-weight: bold;
        text-align: center;
        border: none;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
        box-shadow: 0 -4px 15px rgba(0, 0, 0, 0.2);
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.3s ease;
        z-index: 1000;
    }

    #continue-payment-button:hover {
        background-color: #218838;
        transform: translateY(-2px);
    }

    .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.6); justify-content: center; align-items: center; z-index: 1000; }
    .modal-content { background-color: #fff; padding: 30px; width: 90%; max-width: 500px; border-radius: 12px; text-align: center; box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3); animation: fadeIn 0.3s ease; }

    .close-btn { position: absolute; top: 15px; right: 20px; font-size: 1.5em; cursor: pointer; color: #888; }
    .close-btn:hover { color: #333; }

    .selected { background-color: #007bff; color: #fff; border: 2px solid #0056b3; box-shadow: 0 0 10px rgba(0, 123, 255, 0.5); }

    .left-image img { max-width: 70%; height: auto; margin: 40px auto; margin-left: 30%; }
    .price-box { max-width: 40%; height: auto; margin: 70% auto; margin-right: 50%; }

    .left-image h2 { font-size: 28px; font-weight: bold; color: #333; margin-top: 80px; margin-left: 20px; }
    .left-image div { margin: 10px 0; }
    .left-image span { display: inline-block; margin: 0 10px; color: #777; font-size: 16px; }
    .left-image h5 { margin-top: 20px; font-size: 20px; font-weight: bold; color: #333; margin-bottom: 10px; text-align: left; margin-left: 20px; }
    .left-image p { color: #555; line-height: 1.6; text-align: left; margin-left: 20px; }

    .facilities-list { display: flex; flex-direction: column; align-items: flex-start; margin-top: 10px; }
    .facilities-icons { margin-right: 8px; }

    .booking-index { margin-left: 20px; }

    .time-slots-container {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 10px;
    }

    .time-slot.booked {
        background-color: #f8d7da;
        color: #721c24;
        cursor: not-allowed;
        opacity: 0.7;
        position: relative;
    }
    
    .time-slot.booked .status {
        font-size: 0.8em;
        font-weight: bold;
        color: red;
        display: block;
        margin-top: 5px;
    }

    .time-slot.available { background-color: #d4edda; }

    .time-slot:hover { background-color: #e2e3e5; }

    .status {
        display: block;
        margin-top: 5px;
        color: red;
        font-weight: bold;
    }

    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    
    main {
    min-height: 100dvh; /* penuh layar */
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px 15px; /* aman di desktop & mobile */
    box-sizing: border-box;
}

.success-card {
    max-width: 500px;
    width: 100%;
    background: #fff;
    border-radius: 1rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}



");

$jamLapangan = [];
foreach ($jadwals as $jadwal) {
    $jamLapangan[] = $jadwal->jam_mulai;
}
?>

<div class="mt-4">
    <div class="row">
        <div class="col-md-8">
            <div class="left-image">
                <?php if ($lapangan !== null): ?>
                    <h2><?= Html::encode($lapangan->nama_lapangan) ?></h2>
                    <div>
                        <span>⭐ 4.7</span>
                        <span><?= Html::encode($lapangan->lokasi) ?></span>
                    </div>
                    <?php if (!empty($lapangan->gambar)): ?>
                        <img src="<?= Yii::getAlias('@web/uploads/') . $lapangan->gambar ?>" class="img-fluid"
                             alt="Gambar <?= Html::encode($lapangan->nama_lapangan) ?>">
                    <?php else: ?>
                        <p>Gambar tidak tersedia.</p>
                    <?php endif; ?>
                    <div class="mt-3">
                        <h5>Deskripsi</h5>
                        <p><?= Html::encode($lapangan->keterangan) ?></p>
                        <div class="mt-4">
                            <h5>Fasilitas</h5>
                            <div class="facilities-list">
                                <p><i class="facilities-icons">🍽️</i> <?= Html::encode($lapangan->fasilitas) ?></p>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <p>Data lapangan tidak ditemukan.</p>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-4">
            <div class="price-box">
                <a href="#booking-index" class="btn btn-primary">Cek Ketersediaan</a>
            </div>
        </div>
    </div>
</div>

<div id="booking-index" class="booking-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="form-group">
        <label for="date">Pilih Tanggal:</label>
        <input type="date" id="date" name="date" value="<?= $selectedDate ?>" class="form-control"/>
    </div>

    <div class="form-group mt-2">
        <label for="time">Pilih Waktu:</label>
        <select id="time" name="time" class="form-control">
            <option value="pagi" <?= $selectedTime == 'pagi' ? 'selected' : '' ?>>Pagi (07:00 - 14:00) - Rp 25.000/jam
            </option>
            <option value="sore" <?= $selectedTime == 'sore' ? 'selected' : '' ?>>Sore (14:00 - 18:00) - Rp 30.000/jam
            </option>
            <option value="malam" <?= $selectedTime == 'malam' ? 'selected' : '' ?>>Malam (18:00 - 22:00) - Rp
                35.000/jam
            </option>
        </select>
    </div>

    <div class="form-group mt-2">
        <label for="duration">Pilih Durasi (Jam):</label>
        <select id="duration" name="duration" class="form-control">
            <option value="1" <?= $duration == 1 ? 'selected' : '' ?>>1 Jam</option>
            <option value="2" <?= $duration == 2 ? 'selected' : '' ?>>2 Jam</option>
            <option value="3" <?= $duration == 3 ? 'selected' : '' ?>>3 Jam</option>
        </select>
    </div>

    <button id="search-button" class="btn btn-primary mt-2">Cari</button>

    <!-- Search Results Section -->
    <div class="search-results" id="search-results">
        <h4>Hasil Pencarian</h4>
        <div id="search-info">
            <p><strong>Tanggal:</strong> <span id="selected-date-display"></span></p>
            <p><strong>Waktu:</strong> <span id="selected-time-display"></span></p>
            <p><strong>Durasi:</strong> <span id="selected-duration-display"></span> Jam</p>
        </div>
        <button id="show-schedule" class="btn btn-success mt-2">Tampilkan Jam</button>
    </div>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6">
                <?php if (!empty($lapangan->gambar)): ?>
                    <img src="<?= Yii::getAlias('@web/uploads/') . $lapangan->gambar ?>" class="img-fluid"
                         alt="Gambar <?= Html::encode($lapangan->nama_lapangan) ?>">
                <?php else: ?>
                    <p>Gambar lapangan tidak tersedia.</p>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <div class="border p-3">
                    <h3>Keterangan Foto</h3>
                    <p><?= Html::encode($lapangan->keterangan) ?></p>
                </div>
                <div class="time-box mt-3">
                    <h4>Jadwal Jam Tersedia</h4>
                    <div class="time-slots-container">
                        <!-- Slot waktu akan diisi oleh JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<button id="continue-payment-button" class="btn btn-success" style="display:none;">
    Lanjut ke Pembayaran
</button>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const timeBox = document.querySelector('.time-box');
        const searchResults = document.getElementById('search-results');
        const searchButton = document.getElementById('search-button');
        const showScheduleButton = document.getElementById('show-schedule');
        const continueButton = document.getElementById('continue-payment-button');

        const jamLapangan = <?= json_encode($jamLapangan) ?>;
        const bookedTimes = <?= json_encode($bookedTimes) ?>; // array objek {date:'YYYY-MM-DD', time:'HH:MM'}

        function getTimeRange(timeSelection) {
            switch (timeSelection) {
                case 'pagi': return {start: 7, end: 14, label: 'Pagi (07:00 - 14:00)', price: 25000};
                case 'sore': return {start: 14, end: 18, label: 'Sore (14:00 - 18:00)', price: 30000};
                case 'malam': return {start: 18, end: 22, label: 'Malam (18:00 - 22:00)', price: 35000};
                default: return {start: 7, end: 22, label: 'Semua Waktu', price: 25000};
            }
        }

        function getPriceByHour(hour) {
            if (hour >= 7 && hour < 14) return 25000;
            if (hour >= 14 && hour < 18) return 30000;
            if (hour >= 18 && hour < 22) return 35000;
            return 25000;
        }

        function calculateTotalPrice(startTime, endTime) {
            const startHour = parseInt(startTime.split(':')[0]);
            const endHour = parseInt(endTime.split(':')[0]);
            let totalPrice = 0;
            for (let hour = startHour; hour < endHour; hour++) totalPrice += getPriceByHour(hour);
            return totalPrice;
        }

        function isTimeSlotPast(date, startTime) {
            const now = new Date();
            const selectedDate = new Date(date);
            if (selectedDate.toDateString() !== now.toDateString()) return selectedDate < now;
            return parseInt(startTime.split(':')[0]) <= now.getHours();
        }

        // Tombol Cari
        searchButton.addEventListener('click', function () {
            const selectedDate = document.getElementById('date').value;
            const selectedTime = document.getElementById('time').value;
            const selectedDuration = document.getElementById('duration').value;

            if (!selectedDate) { alert('Pilih tanggal terlebih dahulu.'); return; }

            const timeRange = getTimeRange(selectedTime);
            document.getElementById('selected-date-display').textContent = selectedDate;
            document.getElementById('selected-time-display').textContent = timeRange.label;
            document.getElementById('selected-duration-display').textContent = selectedDuration;

            searchResults.style.display = 'block';
            searchResults.scrollIntoView({behavior: 'smooth'});
        });

        // Tombol Tampilkan Jadwal
        showScheduleButton.addEventListener('click', function () {
            const selectedDate = document.getElementById('date').value;
            const selectedTime = document.getElementById('time').value;
            const duration = parseInt(document.getElementById('duration').value);
            const container = document.querySelector('.time-slots-container');
            container.innerHTML = '';

            if (!selectedDate) { alert('Pilih tanggal terlebih dahulu.'); return; }

            const timeRange = getTimeRange(selectedTime);

            const filteredJam = jamLapangan.filter(jam => {
                const hour = parseInt(jam.split(':')[0]);
                return hour >= timeRange.start && hour <= timeRange.end;
            });

            for (let i = 0; i <= filteredJam.length - duration; i++) {
                const start = filteredJam[i].trim();
                const startHour = parseInt(start.split(':')[0]);
                const endHour = startHour + duration;
                if (endHour > timeRange.end) continue;

                const label = `${start} - ${String(endHour).padStart(2,'0')}:00`;
                const totalPrice = calculateTotalPrice(start, `${String(endHour).padStart(2,'0')}:00`);
                const priceLabel = `Rp ${totalPrice.toLocaleString('id-ID')}`;

                const div = document.createElement('div');
                div.className = 'time-slot';

                // Cek durasi untuk slot booked
                let isBooked = false;
                for (let d = 0; d < duration; d++) {
                    const checkHour = startHour + d;
                    const checkHourStr = String(checkHour).padStart(2,'0') + ':00';
                    if (bookedTimes.some(bt => bt.date === selectedDate && bt.time === checkHourStr)) {
                        isBooked = true;
                        break;
                    }
                }

                const isPast = isTimeSlotPast(selectedDate, start);

                if (isBooked) {
                    div.classList.add('booked');
                    div.innerHTML = `${label}<br><span class="status">Booked</span>`;
                    div.title = 'Jam ini sudah dibooking.';
                } else if (isPast) {
                    div.classList.add('past');
                    div.innerHTML = `${label}<br><span class="status">Sudah Lewat</span>`;
                    div.title = 'Waktu ini sudah terlewat.';
                } else {
                    div.classList.add('available');
                    div.innerHTML = `${label}<br><small>${priceLabel}</small>`;
                    div.dataset.timeSlot = label;
                    div.addEventListener('click', function () {
                        const prev = container.querySelector('.selected');
                        if (prev) prev.classList.remove('selected');
                        div.classList.add('selected');
                        continueButton.style.display = 'block';
                    });
                }

                container.appendChild(div);
            }

            if (container.children.length === 0) {
                container.innerHTML = '<p>Tidak ada jadwal tersedia untuk waktu dan durasi yang dipilih.</p>';
            }

            timeBox.style.display = 'block';
            setTimeout(() => timeBox.scrollIntoView({behavior: 'smooth'}), 100);
        });

        // Tombol Lanjut ke Pembayaran
        continueButton.addEventListener('click', function () {
            const selectedSlot = document.querySelector('.time-slot.selected');
            if (!selectedSlot) { alert('Pilih jam terlebih dahulu.'); return; }

            continueButton.disabled = true;
            continueButton.textContent = 'Memproses...';

            const lapanganId = <?= (int)$lapangan->id ?>;
            const selectedDate = document.getElementById('date').value;
            const selectedTime = selectedSlot.dataset.timeSlot;

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?= Url::to(['booking/pembayaran']) ?>';

            const csrfParam = '<?= Yii::$app->request->csrfParam ?>';
            const csrfToken = '<?= Yii::$app->request->csrfToken ?>';
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = csrfParam;
            csrfInput.value = csrfToken;
            form.appendChild(csrfInput);

            const fId = document.createElement('input');
            fId.type = 'hidden';
            fId.name = 'id';
            fId.value = lapanganId;
            form.appendChild(fId);

            const fDate = document.createElement('input');
            fDate.type = 'hidden';
            fDate.name = 'date';
            fDate.value = selectedDate;
            form.appendChild(fDate);

            const fTime = document.createElement('input');
            fTime.type = 'hidden';
            fTime.name = 'time';
            fTime.value = selectedTime;
            form.appendChild(fTime);

            const fDuration = document.createElement('input');
            fDuration.type = 'hidden';
            fDuration.name = 'duration';
            fDuration.value = document.getElementById('duration').value;
            form.appendChild(fDuration);

            document.body.appendChild(form);
            form.submit();

            setTimeout(() => {
                continueButton.disabled = false;
                continueButton.textContent = 'Lanjut ke Pembayaran';
            }, 5000);
        });
    });
</script>


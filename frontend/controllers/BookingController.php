<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use frontend\models\Booking;
use frontend\models\Lapangan;
use frontend\models\Jadwal;
use Midtrans\Snap;
use Midtrans\Config;
use yii\db\Expression;
use Midtrans\Transaction;

class BookingController extends Controller
{
    // NOTE: kalau ingin mencegah guest mengakses, tambahkan access control

    public function actionIndex($id)
    {
        if (!$id) {
            throw new BadRequestHttpException('ID lapangan tidak ditemukan.');
        }

        $selectedDate = Yii::$app->request->get('date', date('Y-m-d'));
        $selectedTime = Yii::$app->request->get('time', 'pagi');
        $duration = Yii::$app->request->get('duration', 1);

        // Ambil lapangan
        $lapangan = Lapangan::findOne($id);
        if ($lapangan === null) {
            throw new NotFoundHttpException('Lapangan tidak ditemukan.');
        }

        // Ambil semua booking untuk lapangan ini
        $allBookings = Booking::find()
            ->where(['lapangan_id' => $id])
            ->andWhere(['IN', 'status', ['reserved', 'pending', 'settlement', 'success', 'capture']])
            ->all();

        // Convert ke array {date, time} per jam
        $bookedTimes = [];
        foreach ($allBookings as $booking) {
            $tanggal = $booking->tanggal;
            $startTimes = [];

            if (!empty($booking->start_time) && !empty($booking->end_time)) {
                $start = new \DateTime($booking->start_time);
                $end = new \DateTime($booking->end_time);
                while ($start < $end) {
                    $startTimes[] = $start->format('H:i');
                    $start->add(new \DateInterval('PT1H'));
                }
            } elseif (!empty($booking->jam) && strpos($booking->jam, ' - ') !== false) {
                list($startStr, $endStr) = explode(' - ', $booking->jam);
                $start = new \DateTime(trim($startStr));
                $end = new \DateTime(trim($endStr));
                while ($start < $end) {
                    $startTimes[] = $start->format('H:i');
                    $start->add(new \DateInterval('PT1H'));
                }
            } else {
                $startTimes[] = $booking->jam;
            }

            foreach ($startTimes as $time) {
                $bookedTimes[] = [
                    'date' => $tanggal,
                    'time' => $time
                ];
            }
        }

        // Ambil semua jadwal master
        $jadwals = Jadwal::find()->all();
        $filteredJadwals = $jadwals;

        if (Yii::$app->request->get('search')) {
            $filteredJadwals = $this->filterJadwalByTime($jadwals, $selectedTime);
        }

        return $this->render('index', [
            'bookedTimes' => $bookedTimes,
            'selectedDate' => $selectedDate,
            'jadwals' => $filteredJadwals,
            'lapangan' => $lapangan,
            'selectedTime' => $selectedTime,
            'duration' => $duration,
        ]);
    }



    /**
     * Helper method to filter jadwal by time selection
     */
    private function filterJadwalByTime($jadwals, $selectedTime)
    {
        return array_filter($jadwals, function ($jadwal) use ($selectedTime) {
            // Ambil jam dari jadwal (asumsi format jam_mulai atau jam)
            $jamField = isset($jadwal->jam_mulai) ? $jadwal->jam_mulai : $jadwal->jam;
            $jam = (int)substr($jamField, 0, 2);

            switch ($selectedTime) {
                case 'pagi':
                    return $jam >= 7 && $jam < 14;
                case 'sore':
                    return $jam >= 14 && $jam < 18;
                case 'malam':
                    return $jam >= 18 && $jam < 22;
                default:
                    return false;
            }
        });
    }

    /**
     * Get price per hour based on time session
     */
    private function getPriceByTimeSession($startTime)
    {
        $hour = (int)substr($startTime, 0, 2);

        if ($hour >= 7 && $hour < 14) {
            return 25000; // Pagi
        } elseif ($hour >= 14 && $hour < 18) {
            return 30000; // Sore
        } elseif ($hour >= 18 && $hour < 22) {
            return 35000; // Malam
        }

        return 25000; // Default
    }

    /**
     * Calculate total price considering different session rates
     */
    private function calculateTotalPrice($startTime, $endTime)
    {
        $totalPrice = 0;

        // Clean input strings dari kemungkinan karakter tambahan
        $startTime = preg_replace('/[^0-9:]/', '', $startTime);
        $endTime = preg_replace('/[^0-9:]/', '', $endTime);

        try {
            $currentTime = new \DateTime($startTime);
            $endDateTime = new \DateTime($endTime);

            while ($currentTime < $endDateTime) {
                $hourPrice = $this->getPriceByTimeSession($currentTime->format('H:i'));
                $totalPrice += $hourPrice;
                $currentTime->add(new \DateInterval('PT1H'));
            }
        } catch (\Exception $e) {
            // Fallback: hitung berdasarkan jam start dan durasi
            $startHour = (int)substr($startTime, 0, 2);
            $endHour = (int)substr($endTime, 0, 2);

            for ($hour = $startHour; $hour < $endHour; $hour++) {
                $totalPrice += $this->getPriceByTimeSession(sprintf('%02d:00', $hour));
            }
        }

        return $totalPrice;
    }

    /**
     * Membuat reservation & generate snap token
     * Harap dipanggil via POST (form submission) agar state valid.
     */
    public function actionPembayaran()
    {
        $req = Yii::$app->request;
        if (!$req->isPost) {
            throw new BadRequestHttpException('Akses tidak valid.');
        }

        $id = $req->post('id');
        $date = $req->post('date');
        $time = $req->post('time');

        if (!$id || !$date || !$time) {
            Yii::$app->session->setFlash('error', 'Data booking tidak lengkap.');
            return $this->redirect(['booking/index', 'id' => $id, 'date' => $date]);
        }

        $lapangan = Lapangan::findOne($id);
        if ($lapangan === null) {
            throw new NotFoundHttpException("Lapangan tidak ditemukan");
        }

        // Parse waktu untuk menghitung durasi dan total harga
        if (strpos($time, ' - ') !== false) {
            list($start_time, $end_time) = array_map('trim', explode(' - ', $time));

            // Clean end_time dari format harga jika ada (contoh: "18:00Rp 90.000" -> "18:00")
            if (preg_match('/^(\d{2}:\d{2}(?::\d{2})?)/', $end_time, $matches)) {
                $end_time = $matches[1];
            }

            // Pastikan format waktu konsisten (tambahkan :00 jika perlu)
            if (substr_count($start_time, ':') == 1) {
                $start_time .= ':00';
            }
            if (substr_count($end_time, ':') == 1) {
                $end_time .= ':00';
            }

            // Hitung total harga berdasarkan sesi waktu yang berbeda
            $totalHarga = $this->calculateTotalPrice($start_time, $end_time);
            $durationInSeconds = strtotime($end_time) - strtotime($start_time);
            $durationInHours = $durationInSeconds / 3600;
        } else {
            // Fallback jika format waktu berbeda
            $durationInHours = 1;
            $totalHarga = $this->getPriceByTimeSession($time);
        }

        return $this->render('pembayaran', [
            'lapangan' => $lapangan,
            'selectedDate' => $date,
            'selectedTime' => $time,
            'totalHarga' => $totalHarga,
            'durationInHours' => $durationInHours,
        ]);
    }

    /**
     * AJAX endpoint untuk membuat reservation
     * Dipanggil dari JavaScript di halaman pembayaran
     */
    public function actionCreateReservationAjax()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $req = Yii::$app->request;
        if (!$req->isPost || !$req->isAjax) {
            return ['ok' => false, 'message' => 'Request tidak valid'];
        }

        $id = $req->post('id');
        $date = $req->post('date');
        $time = $req->post('time');

        if (!$id || !$date || !$time) {
            return ['ok' => false, 'message' => 'Data booking tidak lengkap'];
        }

        $lapangan = Lapangan::findOne($id);
        if (!$lapangan) {
            return ['ok' => false, 'message' => 'Lapangan tidak ditemukan'];
        }

        // Validasi tanggal tidak boleh di masa lalu
        $selectedDate = new \DateTime($date);
        $today = new \DateTime('today'); // jam 00:00 hari ini

        if ($selectedDate < $today) {
            return ['ok' => false, 'message' => 'Tidak dapat membooking untuk tanggal yang sudah lewat'];
        }
        // Parse start & end time
        if (strpos($time, ' - ') !== false) {
            list($start_time, $end_time) = array_map('trim', explode(' - ', $time));
            if (substr_count($start_time, ':') == 1) $start_time .= ':00';
            if (substr_count($end_time, ':') == 1) $end_time .= ':00';
        } else {
            return ['ok' => false, 'message' => 'Format waktu tidak valid'];
        }

        // Ambil booking di tanggal yang sama
        $existingBookings = Booking::find()
            ->where(['lapangan_id' => $lapangan->id, 'tanggal' => $date])
            ->andWhere(['IN', 'status', ['reserved', 'pending', 'settlement', 'success', 'capture']])
            ->all();

        // Convert setiap booking ke array jam per jam
        $bookedHours = [];
        foreach ($existingBookings as $b) {
            if (!empty($b->start_time) && !empty($b->end_time)) {
                $start = new \DateTime($b->start_time);
                $end = new \DateTime($b->end_time);
                while ($start < $end) {
                    $bookedHours[] = $start->format('H:i');
                    $start->add(new \DateInterval('PT1H'));
                }
            } elseif (!empty($b->jam) && strpos($b->jam, ' - ') !== false) {
                list($startStr, $endStr) = explode(' - ', $b->jam);
                $start = new \DateTime(trim($startStr));
                $end = new \DateTime(trim($endStr));
                while ($start < $end) {
                    $bookedHours[] = $start->format('H:i');
                    $start->add(new \DateInterval('PT1H'));
                }
            } else {
                $bookedHours[] = $b->jam;
            }
        }
        $bookedHours = array_unique($bookedHours);

        // Convert requested time ke array jam per jam
        $requestedHours = [];
        $start = new \DateTime($start_time);
        $end = new \DateTime($end_time);
        while ($start < $end) {
            $requestedHours[] = $start->format('H:i');
            $start->add(new \DateInterval('PT1H'));
        }

        // Cek bentrok
        $conflict = array_intersect($bookedHours, $requestedHours);
        if (!empty($conflict)) {
            return ['ok' => false, 'message' => 'Jam tersebut sudah dibooking untuk tanggal ini. Silakan pilih jam lain.'];
        }

        // Jika tidak bentrok, lanjut buat booking (sama seperti sebelumnya)
        $durationInSeconds = strtotime($end_time) - strtotime($start_time);
        $durationInHours = $durationInSeconds / 3600;
        $totalHarga = $this->calculateTotalPrice($start_time, $end_time);
        $avgPricePerHour = $totalHarga / $durationInHours;

        $order_id = 'ORDER-' . time() . '-' . $lapangan->id . '-' . rand(1000, 9999);

        $booking = new Booking();
        $booking->order_id = $order_id;
        $booking->lapangan_id = $lapangan->id;
        $booking->tanggal = $date;
        $booking->jam = $time;
        $booking->nama_lapangan = $lapangan->nama_lapangan;
        $booking->start_time = $start_time;
        $booking->end_time = $end_time;
        $booking->durasi = $durationInHours;
        $booking->harga_per_jam = (int)$avgPricePerHour;
        $booking->total_harga = (int)$totalHarga;
        $booking->status = 'pending';
        $booking->reserved_until = date('Y-m-d H:i:s', time() + 15 * 60);

        if (!Yii::$app->user->isGuest) {
            $booking->user_id = Yii::$app->user->id;
        }

        if (!$booking->save(false)) {
            return ['ok' => false, 'message' => 'Gagal menyimpan booking'];
        }

        Yii::$app->session->set('currentOrderId', $order_id);

        // Generate snap token Midtrans (sama seperti sebelumnya)
        Config::$serverKey = getenv('MIDTRANS_SERVER_KEY') ?: 'Mid-server-kiYQALz44zPRGk0XtntD8kn0';
        Config::$isProduction = (getenv('MIDTRANS_ENVIRONMENT') === 'production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $midtransTransaction = [
            'transaction_details' => [
                'order_id' => $order_id,
                'gross_amount' => (int)$totalHarga,
            ],
            'item_details' => [
                [
                    'id' => $lapangan->id,
                    'price' => (int)$totalHarga,
                    'quantity' => 1,
                    'name' => "Booking {$lapangan->nama_lapangan} - {$date} {$time}",
                ]
            ],
            'customer_details' => [
                'first_name' => Yii::$app->user->isGuest ? 'Pelanggan' : Yii::$app->user->identity->username,
                'email' => Yii::$app->user->isGuest ? 'pelanggan@example.com' : Yii::$app->user->identity->email,
            ],
            'callbacks' => [
                'finish' => Yii::$app->urlManager->createAbsoluteUrl(['booking/success', 'order_id' => $order_id]),
            ]
        ];

        $snapToken = Snap::getSnapToken($midtransTransaction);

        return [
            'ok' => true,
            'snapToken' => $snapToken,
            'orderId' => $order_id,
            'totalHarga' => $totalHarga,
            'message' => 'Reservation berhasil dibuat'
        ];
    }


    /**
     * Release reservation terkait current session (dipanggil via AJAX dari frontend)
     */
    public function actionReleaseReservation()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $currentOrderId = Yii::$app->session->get('currentOrderId');
        if (!$currentOrderId) {
            return ['ok' => false, 'message' => 'No current order'];
        }

        $booking = Booking::findOne(['order_id' => $currentOrderId]);
        if (!$booking) {
            Yii::$app->session->remove('currentOrderId');
            return ['ok' => false, 'message' => 'Booking not found'];
        }

        if (in_array($booking->status, ['reserved', 'pending'])) {
            $booking->status = 'cancelled';
            $booking->reserved_until = null;
            $booking->save(false);
            Yii::$app->session->remove('currentOrderId');
            return ['ok' => true, 'message' => 'Reservation released'];
        }

        return ['ok' => false, 'message' => 'Tidak dapat release (status: ' . $booking->status . ')'];
    }

    /**
     * Midtrans notification (server-to-server)
     */
    public function actionNotification()
    {
        // Baca payload mentah
        $json_result = file_get_contents('php://input');
        Yii::info('Midtrans raw notification: ' . $json_result, __METHOD__);

        $result = json_decode($json_result);
        if (!$result || !isset($result->order_id)) {
            Yii::error('Midtrans notification tanpa order_id atau payload kosong', __METHOD__);
            return 'ERROR';
        }

        $order_id = $result->order_id;
        $transaction_status = isset($result->transaction_status) ? $result->transaction_status : null;

        // Cari booking terkait
        $booking = Booking::findOne(['order_id' => $order_id]);
        if (!$booking) {
            Yii::error("Booking tidak ditemukan untuk order_id: {$order_id}", __METHOD__);
            return 'NOT_FOUND';
        }

        // Jika sudah settled sebelumnya, ignore untuk idempotency
        if (in_array($booking->status, ['settlement', 'capture', 'success']) &&
            in_array($transaction_status, ['settlement', 'capture'])) {
            Yii::info("Notifikasi duplikat untuk order_id {$order_id} (sudah settlement).", __METHOD__);
            return 'OK';
        }

        // Map Midtrans status ke status internal
        try {
            if (in_array($transaction_status, ['settlement', 'capture'])) {
                $booking->status = 'success';
                $booking->reserved_until = null;
                $booking->paid_at = date('Y-m-d H:i:s');
                $booking->save(false);

                // Optional: update jadwal jika ada tabel jadwal per tanggal
                $this->updateJadwalStatus($booking);

            } elseif ($transaction_status === 'pending') {
                $booking->status = 'pending';
                $booking->save(false);
            } elseif (in_array($transaction_status, ['deny', 'cancel', 'expire'])) {
                // Batal atau kadaluarsa -> release reservation
                $booking->status = 'cancelled';
                $booking->reserved_until = null;
                $booking->save(false);
            } else {
                // Fallback: simpan status apa pun yang masuk
                $booking->status = $transaction_status;
                $booking->save(false);
            }

            // Tulis log notifikasi untuk audit
            file_put_contents(
                Yii::getAlias('@runtime') . '/midtrans_notification.log',
                date('Y-m-d H:i:s') . ' | order_id: ' . $order_id . ' | status: ' . $transaction_status . ' | raw: ' . $json_result . PHP_EOL,
                FILE_APPEND
            );

        } catch (\Exception $e) {
            Yii::error("Exception saat proses notification untuk order {$order_id}: " . $e->getMessage(), __METHOD__);
            return 'ERROR';
        }

        return 'OK';
    }

    /**
     * ✅ PERUBAHAN: Helper method to update jadwal status untuk tanggal spesifik
     */
    private function updateJadwalStatus($booking)
    {
        try {
            // Coba beberapa kemungkinan struktur tabel jadwal
            $jamKolom = null;
            $tableSchema = \Yii::$app->db->getTableSchema('jadwal');

            if ($tableSchema && $tableSchema->getColumn('jam_mulai')) {
                $jamKolom = 'jam_mulai';
            } elseif ($tableSchema && $tableSchema->getColumn('start_time')) {
                $jamKolom = 'start_time';
            }

            if ($jamKolom) {
                // ✅ Cari jadwal untuk tanggal dan jam spesifik
                $jadwal = Jadwal::find()
                    ->where([
                        'lapangan_id' => $booking->lapangan_id,
                        'tanggal' => $booking->tanggal, // ← Filter berdasarkan tanggal spesifik
                        $jamKolom => $booking->start_time
                    ])->one();

                if ($jadwal) {
                    $jadwal->status = 'booked';
                    $jadwal->save(false);
                }
            }
        } catch (\Exception $e) {
            Yii::error("Gagal update jadwal untuk order {$booking->order_id}: " . $e->getMessage(), __METHOD__);
        }
    }

    public function actionSuccess($order_id = null)
    {
        if (!$order_id) {
            $order_id = Yii::$app->session->get('currentOrderId');
        }

        $booking = $order_id ? Booking::findOne(['order_id' => $order_id]) : null;

        if (!$booking) {
            return $this->render('not-found');
        }

        if (!in_array($booking->status, ['settlement', 'capture', 'success'])) {
            $booking->status = 'success';
            $booking->reserved_until = null;
            $booking->paid_at = date('Y-m-d H:i:s');
            $booking->save(false);

            $this->updateJadwalStatus($booking);
        }

        Yii::$app->session->remove('currentOrderId');

        // 🔹 sekarang render view success
        return $this->render('success', [
            'booking' => $booking,
        ]);
    }

    public function actionCalendar($id)
    {
        $lapangan = Lapangan::findOne($id);
        if (!$lapangan) {
            throw new NotFoundHttpException('Lapangan tidak ditemukan.');
        }

        // Ambil semua booking lapangan ini
        $bookings = Booking::find()
            ->where(['lapangan_id' => $id])
            ->andWhere(['IN', 'status', ['reserved', 'pending', 'settlement', 'success', 'capture']])
            ->all();

        // Konversi ke array events untuk FullCalendar
        $events = [];
        foreach ($bookings as $booking) {
            $events[] = [
                'title' => 'Booked',
                'start' => $booking->tanggal,
                'allDay' => true,
            ];
        }

        return $this->render('calendar', [
            'lapangan' => $lapangan,
            'events' => $events,
        ]);
    }

    public function actionBookedDates($id)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $bookings = Booking::find()
            ->select(['tanggal', 'status'])
            ->where(['lapangan_id' => $id])
            ->andWhere(['IN', 'status', ['reserved','pending','settlement','success','capture']])
            ->all();

        $events = [];
        foreach ($bookings as $b) {
            $events[] = [
                'title' => 'Booked',
                'start' => $b->tanggal,
                'allDay' => true,
                'color' => '#ff4d4d',
            ];
        }

        return $events;
    }


}
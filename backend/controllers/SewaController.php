<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use backend\models\Booking;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use Mpdf\Mpdf;
use yii\db\Expression;

class SewaController extends Controller
{
    public function actionIndex()
    {
        $query = Booking::find()
            ->joinWith('lapangan')
            ->orderBy(['booking.tanggal' => SORT_DESC, 'booking.start_time' => SORT_ASC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
        ]);

        $models = $dataProvider->getModels();

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'data' => $models,
        ]);
    }

    public function actionView($id)
    {
        $model = Booking::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Booking tidak ditemukan');
        }
        return $this->render('view', ['model' => $model]);
    }

    public function actionMarkPaid($id)
    {
        $model = Booking::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Booking tidak ditemukan');
        }

        $model->status = 'success';
        $model->paid_at = date('Y-m-d H:i:s');
        $model->save(false);

        Yii::$app->session->setFlash('success', 'Booking berhasil ditandai lunas.');
        return $this->redirect(['index']);
    }

    public function actionDelete($id)
    {
        $model = Booking::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Booking tidak ditemukan');
        }

        $model->delete();

        Yii::$app->session->setFlash('success', 'Data booking berhasil dihapus.');
        return $this->redirect(['index']);
    }

    /**
     * Render laporan (HTML) untuk hari ini — hanya booking yang sudah dibayar (final)
     */
    public function actionPrintLaporan()
    {
        $hariIni = date('Y-m-d');

        list($bookings, $totalPenyewaan) = $this->getBookingsForDate($hariIni);

        return $this->renderPartial('laporan', [
            'bookings' => $bookings,
            'totalPenyewaan' => $totalPenyewaan,
            'tanggal' => $hariIni,
        ]);
    }

    /**
     * Download laporan PDF untuk hari ini.
     */
    public function actionDownloadLaporan()
    {
        // Ambil semua booking (tanpa filter tanggal/status) — join lapangan supaya kita bisa ambil harga
        $bookings = Booking::find()
            ->joinWith('lapangan')
            ->orderBy(['booking.tanggal' => SORT_ASC, 'booking.start_time' => SORT_ASC])
            ->all();

        // Hitung total keseluruhan
        $totalKeseluruhan = 0;
        foreach ($bookings as $b) {
            // pakai total_harga jika ada, jika tidak hitung fallback dari lapangan->harga * durasi
            if (isset($b->total_harga) && $b->total_harga !== null) {
                $totalKeseluruhan += (int)$b->total_harga;
            } else {
                $hargaPerJam = isset($b->lapangan->harga) ? (int)$b->lapangan->harga : 0;
                if (!empty($b->start_time) && !empty($b->end_time)) {
                    $durasi = (strtotime($b->end_time) - strtotime($b->start_time)) / 3600;
                    $totalKeseluruhan += (int)round($hargaPerJam * $durasi);
                } else {
                    // fallback, hitung sebagai 1 jam jika tidak ada waktu
                    $totalKeseluruhan += $hargaPerJam;
                }
            }
        }

        $tanggalGenerate = date('Y-m-d');

        $html = $this->renderPartial('_laporan_pdf', [
            'bookings' => $bookings,
            'totalPenyewaan' => count($bookings),
            'tanggal' => $tanggalGenerate,
            'totalKeseluruhan' => $totalKeseluruhan,
        ]);

        $mpdf = new \Mpdf\Mpdf();
        $mpdf->WriteHTML($html);
        return $mpdf->Output('Laporan-Semua-Penyewaan.pdf', \Mpdf\Output\Destination::DOWNLOAD);
    }


    /**
     * Helper: ambil bookings untuk tanggal tertentu, hanya yang berstatus final.
     * Menggunakan DATE(booking.tanggal) supaya cocok baik untuk DATE maupun DATETIME.
     * Menggunakan case-insensitive check untuk status.
     *
     * @param string $date 'YYYY-MM-DD'
     * @return array [bookingsArray, totalCount]
     */
    protected function getBookingsForDate($date)
    {
        // statuses yang dianggap "final / dibayar"
        $statuses = ['success', 'settlement', 'capture', 'berhasil'];

        // buat placeholders supaya bisa pakai Expression dengan parameter terikat (case-insensitive)
        $placeholders = [];
        $params = [':tanggal' => $date];
        foreach ($statuses as $i => $s) {
            $ph = ':st' . $i;
            $placeholders[] = $ph;
            $params[$ph] = $s;
        }
        $inExpr = 'LOWER(booking.status) IN (' . implode(',', $placeholders) . ')';

        $query = Booking::find()
            ->joinWith('lapangan')
            ->where(new Expression('DATE(booking.tanggal) = :tanggal', [':tanggal' => $date]))
            ->andWhere(new Expression($inExpr, $params))
            ->orderBy(['booking.start_time' => SORT_ASC]);

        $bookings = $query->all();
        $total = count($bookings);

        return [$bookings, $total];
    }
}

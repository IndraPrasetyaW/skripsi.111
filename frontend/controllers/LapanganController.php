<?php
namespace frontend\controllers;

use frontend\models\Lapangan;
use frontend\models\LapanganSearch;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class LapanganController extends Controller
{
    public function actionIndex()
    {
        $searchModel = new LapanganSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    protected function findModel($id)
    {
        if (($model = Lapangan::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}

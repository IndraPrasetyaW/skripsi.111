<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var frontend\models\Lapangan $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Lapangans', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<style>
    .lapangan-view {
        max-width: 800px;
        margin: 50px auto;
        padding: 20px;
        border: 1px solid #ddd;
        border-radius: 8px;
        background-color: #f9f9f9;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .lapangan-view h1 {
        font-size: 24px;
        margin-bottom: 20px;
        color: #333;
    }

    .lapangan-view p {
        margin-bottom: 15px;
    }

    .btn {
        margin-right: 10px;
    }

    .detail-view {
        border: 1px solid #ddd;
        border-radius: 5px;
        padding: 10px;
    }

    .detail-view th {
        width: 200px;
        background-color: #f1f1f1;
    }

    .detail-view img {
        max-width: 100%;
        height: auto;
    }
</style>

<div class="lapangan-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'nama_lapangan',
            'keterangan',
            'fasilitas',
            'harga',
            'lokasi',
            [
                'attribute' => 'gambar',
                'format' => 'raw',
                'value' => function ($model) {
                    if ($model->gambarUrl) {
                        return Html::img($model->gambarUrl, [
                            'alt' => 'Gambar Lapangan',
                            'style' => 'width: 100px;',
                        ]);
                    } else {
                        return '<em>Gambar tidak tersedia</em>';
                    }
                },
            ],
        ],
    ]) ?>

</div>

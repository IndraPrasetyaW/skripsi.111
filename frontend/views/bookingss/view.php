<?php

use kartik\detail\DetailView;

/* @var $this yii\web\View */
/* @var $model frontend\models\booking */
?>
<div class="booking-view">
 
    <?= DetailView::widget([
        'model' => $model,
        'condensed'=>true,
        'hover'=>true,
        'mode'=>DetailView::MODE_VIEW,
        'panel'=>[
        'heading'=>'View # ' . $model->id,
        'type'=>DetailView::TYPE_INFO,
        ],
        'attributes' => [
            'id',
            'nama_lapangan',
            'tanggal',
            'jam',
            'status',
            'start_time',
        ],
    ]) ?>

</div>

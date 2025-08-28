<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\lapangan $model */

$this->title = 'Update Lapangan: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Lapangans', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="lapangan-update">

<!--    <h1>--><?php //= Html::encode($this->title) ?><!--</h1>-->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>

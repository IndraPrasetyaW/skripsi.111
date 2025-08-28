<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\lapangan $model */

$this->title = 'Create Lapangan';
$this->params['breadcrumbs'][] = ['label' => 'Lapangans', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lapangan-create">

<!--    <h1>--><?php //= Html::encode($this->title) ?><!--</h1>-->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>

<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var \yii\web\View $this */
/** @var string $content */
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= Html::encode($this->title) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= Html::csrfMetaTags() ?>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- CSS Admin -->
    <link rel="stylesheet" href="<?= Url::to('@web/css/admin.css') ?>">

    <?php $this->head() ?>
</head>

<body class="<?= Yii::$app->controller->id ?>">
<?php $this->beginBody() ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 bg-light border-end vh-100 p-3">
            <h4 class="mb-4">🏸 GOR Admin</h4>
            <nav class="nav flex-column">
                <a class="nav-link" href="<?= Url::to(['site/index']) ?>">📊 Dashboard</a>
                <a class="nav-link" href="<?= Url::to(['sewa/index']) ?>">📝 Penyewaan</a>
                <a class="nav-link" href="<?= Url::to(['lapangan/index']) ?>">🏸 Lapangan</a>
                <?= Html::beginForm(['site/logout'], 'post', ['class' => 'mt-3']) ?>
                <?= Html::submitButton('🚪 Logout', ['class' => 'btn btn-danger w-100']) ?>
                <?= Html::endForm() ?>
            </nav>
        </div>

        <!-- Content -->
        <div class="col-md-10 p-4">
            <?= $content ?>
        </div>
    </div>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>

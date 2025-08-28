<?php
use yii\helpers\Url;
?>
<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">
        <a href="<?= Url::home() ?>" class="logo d-flex align-items-center me-auto">
            <h1 class="sitename">GOR KAMPUS</h1>
        </a>
        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="<?= Url::to(['site/index']) ?>#hero" class="active">Home</a></li>
                <li><a href="<?= Url::to(['site/index']) ?>#about">About</a></li>
                <li><a href="<?= Url::to(['site/index']) ?>#services">Services</a></li>
                <li><a href="<?= Url::to(['site/index']) ?>#portfolio">Portfolio</a></li>
<!--                <li><a href="--><?php //= Url::to(['site/index']) ?><!--#team">Team</a></li>-->
                <li class="dropdown"><a href="#"><span>Menu Pilihan</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                    <ul>
                        <li><a href="<?= Url::to(['lapangan/index']) ?>">Sewa Lapangan</a></li>
                        <li><a href="<?= Url::to(['site/admin']) ?>">Informasi Admin</a></li>
                        <li><a href="<?= Url::to(['event/index']) ?>">Event</a></li>

                    </ul>
                </li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <?php if (Yii::$app->user->isGuest): ?>
            <a class="btn-getstarted" href="<?= Url::to(['site/login']) ?>">Login</a>
        <?php else: ?>
            <div class="dropdown">
                <a class="btn-getstarted dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <?= Yii::$app->user->identity->username ?>
                </a>
                <div class="dropdown-menu" aria-labelledby="userDropdown">
                    <a class="dropdown-item" href="<?= Url::to(['site/logout']) ?>" data-method="post">Logout</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</header>

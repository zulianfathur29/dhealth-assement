<?php
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var array $bookmarks */
/** @var array $likes */
/** @var array $dislikes */

$this->title = 'Halaman Bookmark';
?>


<style>
    .tab-container {
        border-bottom: 2px solid #ccc;
        display: flex;
        margin-bottom: 20px;
    }

    .tab {
        padding: 10px 20px;
        cursor: pointer;
        border: none;
        background: none;
        font-size: 16px;
        border-bottom: 3px solid transparent;
    }

    .tab.active {
        border-bottom: 3px solid #007BFF;
        font-weight: bold;
        color: #007BFF;
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }
</style>

<div class="tab-container">
    <button class="tab active" onclick="openTab('bookmarks')">Bookmarks</button>
    <button class="tab" onclick="openTab('likes')">Likes</button>
    <button class="tab" onclick="openTab('dislikes')">Dislikes</button>
</div>

<div id="bookmarks" class="tab-content active">
    <h3>Bookmark</h3>
    <ul>
        <?php foreach ($bookmarks as $item): ?>
            <div class="card mb-3 shadow-sm border-0 news-card">
                <div class="row g-0">
                    <?php if (!empty($item->url_to_image)): ?>
                        <div class="col-md-4">
                            <img src="<?= \yii\helpers\Html::encode($item->url_to_image) ?>"
                                class="img-fluid rounded-start news-image"
                                alt="News image"
                                onerror="this.src='<?= Yii::getAlias('@web/images/no-image.jpg') ?>'">
                        </div>
                        <div class="col-md-8">
                    <?php else: ?>
                        <div class="col-md-12">
                    <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title mb-2">
                                    <a href="<?= \yii\helpers\Html::encode($item->url) ?>"
                                        target="_blank"
                                        class="text-decoration-none">
                                        <?= $item->title ?> 
                                    </a>
                                </h5>
                                <p class="text-muted"><?= $item->source_name ?> - <?= \yii\helpers\Html::encode($item->author) ?> </p>
                                <p class="card-text">
                                    <?= $item->description ?? 'No description available.' ?>
                                </p>
                                <p class="card-text">
                                    <?= $item->content ?? 'No content available.' ?>
                                </p>
                            </div>
                        </div>
                </div>
            </div>
        <?php endforeach; ?>
    </ul>
</div>

<div id="likes" class="tab-content">
    <h3>Likes</h3>
    <ul>
        <?php foreach ($likes as $item): ?>
            <div class="card mb-3 shadow-sm border-0 news-card">
                <div class="row g-0">
                    <?php if (!empty($item->url_to_image)): ?>
                        <div class="col-md-4">
                            <img src="<?= \yii\helpers\Html::encode($item->url_to_image) ?>"
                                class="img-fluid rounded-start news-image"
                                alt="News image"
                                onerror="this.src='<?= Yii::getAlias('@web/images/no-image.jpg') ?>'">
                        </div>
                        <div class="col-md-8">
                    <?php else: ?>
                        <div class="col-md-12">
                    <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title mb-2">
                                    <a href="<?= \yii\helpers\Html::encode($item->url) ?>"
                                        target="_blank"
                                        class="text-decoration-none">
                                        <?= $item->title ?> 
                                    </a>
                                </h5>
                                <p class="text-muted"><?= $item->source_name ?> - <?= \yii\helpers\Html::encode($item->author) ?> </p>
                                <p class="card-text">
                                    <?= $item->description ?? 'No description available.' ?>
                                </p>
                                <p class="card-text">
                                    <?= $item->content ?? 'No content available.' ?>
                                </p>
                            </div>
                        </div>
                </div>
            </div>
        <?php endforeach; ?>
    </ul>
</div>

<div id="dislikes" class="tab-content">
    <h3>Dislikes</h3>
    <ul>
        <?php foreach ($dislikes as $item): ?>
            <div class="card mb-3 shadow-sm border-0 news-card">
                <div class="row g-0">
                    <?php if (!empty($item->url_to_image)): ?>
                        <div class="col-md-4">
                            <img src="<?= \yii\helpers\Html::encode($item->url_to_image) ?>"
                                class="img-fluid rounded-start news-image"
                                alt="News image"
                                onerror="this.src='<?= Yii::getAlias('@web/images/no-image.jpg') ?>'">
                        </div>
                        <div class="col-md-8">
                    <?php else: ?>
                        <div class="col-md-12">
                    <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title mb-2">
                                    <a href="<?= \yii\helpers\Html::encode($item->url) ?>"
                                        target="_blank"
                                        class="text-decoration-none">
                                        <?= $item->title ?> 
                                    </a>
                                </h5>
                                <p class="text-muted"><?= $item->source_name ?> - <?= \yii\helpers\Html::encode($item->author) ?> </p>
                                <p class="card-text">
                                    <?= $item->description ?? 'No description available.' ?>
                                </p>
                                <p class="card-text">
                                    <?= $item->content ?? 'No content available.' ?>
                                </p>
                            </div>
                        </div>
                </div>
            </div>
        <?php endforeach; ?>
    </ul>
</div>

<script>
    function openTab(tabId) {
        const tabs = document.querySelectorAll('.tab');
        const contents = document.querySelectorAll('.tab-content');

        tabs.forEach(tab => tab.classList.remove('active'));
        contents.forEach(content => content.classList.remove('active'));

        document.querySelector(`.tab[onclick="openTab('${tabId}')"]`).classList.add('active');
        document.getElementById(tabId).classList.add('active');
    }
</script>

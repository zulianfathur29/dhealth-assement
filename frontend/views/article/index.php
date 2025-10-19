<?php

/** @var yii\web\View $this */

$this->title = 'News Portal';
?>
<div class="site-index">
    <div class="body-content">
        <div class="row mb-4">
            <div class="col-md-6">
                <h3 class="text-capitalize"><?= $category ?> News</h3>
            </div>
            <div class="col-md-6 text-end">
                <form class="d-flex" method="get" action="">
                    <input type="text" name="search" class="form-control me-2" placeholder="Search news..." value="<?= \yii\helpers\Html::encode(Yii::$app->request->get('search')) ?>"> 
                    <button class="btn btn-outline-primary" type="submit">Search</button> 
                </form> 
            </div>
        </div>
        <?php if (empty($articles)): ?>
        <div class="alert alert-warning">No news available at the moment.</div>
        <?php endif; ?>

        <?php foreach ($articles as $article): ?>
            <div class="card mb-3 shadow-sm border-0 news-card js-data-item" data-article="<?= \yii\helpers\Html::encode(json_encode($article)) ?>" >
                <div class="row g-0">
                    <?php if (!empty($article['urlToImage'])): ?>
                        <div class="col-md-4">
                            <img src="<?= \yii\helpers\Html::encode($article['urlToImage']) ?>"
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
                                    <a href="<?= \yii\helpers\Html::encode($article['url']) ?>"
                                        target="_blank"
                                        class="text-decoration-none">
                                        <?= $article['title'] ?> 
                                    </a>
                                    <?php if (!Yii::$app->user->isGuest): ?>
                                    <a href="#" class="text-secondary ms-2 js-bookmark-article" 
                                        data-article="<?= \yii\helpers\Html::encode(json_encode($article)) ?>" 
                                        title="Bookmark">
                                        <i class="bi bi-bookmark"></i>
                                    </a>
                                    <?php endif; ?>
                                </h5>
                                <p class="text-muted"><?= $article['source']['name'] ?> - <?= \yii\helpers\Html::encode($article['author']) ?> </p>
                                <p class="card-text">
                                    <?= $article['description'] ?? 'No description available.' ?>
                                </p>
                                <p class="card-text">
                                    <?= $article['content'] ?? 'No content available.' ?>
                                </p>

                                <?php if (!Yii::$app->user->isGuest): ?>
                                <div class="d-flex align-items-center mt-2">
                                    <button class="btn btn-outline-success btn-sm me-2 js-like-article"
                                        data-article="<?= \yii\helpers\Html::encode(json_encode($article)) ?>">
                                        <i class="bi bi-hand-thumbs-up"></i> Like
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm js-dislike-article" 
                                        data-article="<?= \yii\helpers\Html::encode(json_encode($article)) ?>">
                                        <i class="bi bi-hand-thumbs-down"></i> Dislike
                                    </button>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php
$checkUrl = \yii\helpers\Url::to(['bookmark/check']);
$js = <<<JS
$(document).ready(function() {
    $('.js-data-item').each(function(index, element) {
        console.log(index + ': ' + $(element).attr('data-article'));
        $.ajax({
            url: '{$checkUrl}',
            type: 'POST',
            data: {
                article: $(element).attr('data-article'),
                _csrf: yii.getCsrfToken()
            },
            success: function(res) {
                console.log(res.data);
                const isBookmark = res.data?.bookmark == 1 ? true : false;
                const isLike = res.data?.likes == 1 ? true : false;
                const isDislike = res.data?.likes == 2 ? true : false;
                const iconBookmark = $(element).find('.js-bookmark-article').find('i'); 
                const iconLike = $(element).find('.js-like-article'); 
                const iconDislike = $(element).find('.js-dislike-article'); 
                if (isBookmark) {
                    if (iconBookmark.hasClass('bi-bookmark')) {
                        iconBookmark.removeClass('bi-bookmark').addClass('bi-bookmark-fill');
                    }
                }

                if (isLike) {
                    if (iconLike.hasClass('btn-outline-success')) {
                        iconLike.removeClass('btn-outline-success').addClass('btn-success');
                    }
                }

                if (isDislike) {
                    if (iconDislike.hasClass('btn-outline-danger')) {
                        iconDislike.removeClass('btn-outline-danger').addClass('btn-danger');
                    }
                }                                                                                                                                       
            },
            error: function(err) {
                console.log('gagal check data bookmark!');
            }
        });
    });
});
JS;

$this->registerJs($js);
$this->registerJs("
    $('.js-bookmark-article').on('click', function() {
        const btn = $(this);
        $.ajax({
            url: '" . \yii\helpers\Url::to(['bookmark/save']) . "',
            type: 'POST',
            data: {
                article: btn.data('article'),
                type: 'bookmark',
                _csrf: yii.getCsrfToken()
            },
            success: function(res) {
                const icon = btn.find('i');

                if (icon.hasClass('bi-bookmark')) {
                    icon.removeClass('bi-bookmark').addClass('bi-bookmark-fill');
                } else if (icon.hasClass('bi-bookmark-fill')) {
                    icon.removeClass('bi-bookmark-fill').addClass('bi-bookmark');
                }
            },
            error: function(err) {
                console.log('Gagal bookmark!');
            }
        });
    });
");
$this->registerJs("
    $('.js-like-article').on('click', function() {
        const btn = $(this);
        $.ajax({
            url: '" . \yii\helpers\Url::to(['bookmark/save']) . "',
            type: 'POST',
            data: {
                article: btn.data('article'),
                type: 'like',
                _csrf: yii.getCsrfToken()
            },
            success: function(res) {
                if (btn.hasClass('btn-outline-success')) {
                    btn.removeClass('btn-outline-success').addClass('btn-success');
                    if($('.js-dislike-article').hasClass('btn-danger'))
                       $('.js-dislike-article').removeClass('btn-danger').addClass('btn-outline-danger');
                } else if (btn.hasClass('bi-success')) {
                    btn.removeClass('bi-success').addClass('btn-outline-success');
                }
            },
            error: function(err) {
                console.log('Gagal like!');
            }
        });
    });
");
$this->registerJs("
    $('.js-dislike-article').on('click', function() {
        const btn = $(this);
        $.ajax({
            url: '" . \yii\helpers\Url::to(['bookmark/save']) . "',
            type: 'POST',
            data: {
                article: btn.data('article'),
                type: 'dislike',
                _csrf: yii.getCsrfToken()
            },
            success: function(res) {
                if (btn.hasClass('btn-outline-danger')) {
                    btn.removeClass('btn-outline-danger').addClass('btn-danger');
                    if($('.js-like-article').hasClass('btn-success'))
                       $('.js-like-article').removeClass('btn-success').addClass('btn-outline-success');
                } else if (btn.hasClass('bi-danger')) {
                    btn.removeClass('bi-danger').addClass('btn-outline-danger');
                }
            },
            error: function(err) {
                console.log('Gagal dislike!');
            }
        });
    });
");
?>

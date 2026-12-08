<?php

/**
 * @var string $MEDIA
 */
?>


<?php $media = json_decode($MEDIA); ?>

<div class="swiper media_desktop">
    <div class="swiper-wrapper">
        <?php foreach ($media ?? [] as $item): ?>
            <?php if ($item->type == 'image'): ?>
                <?php if (str_contains($item->url, 'drive.google.com')): ?>
                    <div class="swiper-slide">
                        <img class="img-fluid" src="<?= gdriveImage($item->url, 1920) ?>" alt="">
                    </div>
                <?php else: ?>
                    <div class="swiper-slide">
                        <?= imageLinkType($item->url) ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            <?php if ($item->type == 'video'): ?>
                <?php if (str_contains($item->url, 'youtube') || str_contains($item->url, 'youtu')): ?>
                    <div class="swiper-slide">
                        <a href="<?= $item->url ?>" target="_blank" class="video"><img class="img-fluid" src="https://img.youtube.com/vi/<?= urlParamExtractor($item->url, 'v') ?>/maxresdefault.jpg" alt=""></a>
                    </div>
                <?php else: ?>
                    <div class="swiper-slide">
                        <video class="img-fluid" src="<?= $item->url ?>"></video>
                    </div>
                <?php endif; ?>

            <?php endif; ?>
        <?php endforeach; ?>

    </div>
    <div class="swiper-pagination"></div>
</div>
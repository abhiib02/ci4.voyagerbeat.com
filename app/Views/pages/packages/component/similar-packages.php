    <?php

    /**
     * @var array $similarPackages
     */
    ?>
    <style>
        .similarPackages {
            width: 1000px;
            height: 100%;
        }

        .swiper-slide {
            text-align: center;
            font-size: 18px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .swiper-slide img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>
    <div class="swiper similarPackages">
        <div class="swiper-wrapper">

            <?php foreach ($similarPackages as $index => $similarpackage): ?>
                <div class="swiper-slide">
                    <?= view('pages/component/packageCardSimple', ['package' => $similarpackage]) ?>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
    </div>
<?php

/**
 * @var string $age_limit
 */
?>
<div class="d-flex justify-content-evenly outline-card style-border mb-2">
    <div class="icon-card-package">
        <img loading="lazy" src="/assets/img/hotel.png" alt="" />

        <div class=""><b>Hotel</b></div>
    </div>

    <div class="icon-card-package">
        <img loading="lazy" src="/assets/img/tempo.png" alt="" />

        <div class=""><b>Transfers</b></div>
    </div>

    <div class="icon-card-package">
        <img loading="lazy" src="/assets/img/manager.png" alt="" />

        <div class=""><b>Trip&nbsp;Manager</b></div>
    </div>

    <div class="icon-card-package">
        <img loading="lazy" src="/assets/img/breakfast.png" alt="" />

        <div class=""><b>Meals</b></div>
    </div>

    <div class="icon-card-package">
        <img loading="lazy" src="/assets/img/sightseeing.png" alt="" />

        <div class=""><b>Sightseeing</b></div>
    </div>
    <?php if (!empty($age_limit)): ?>
        <div class="icon-card-package">
            <img loading="lazy" src="/assets/img/age_limit.png" alt="" />

            <div class=""><b><?= $age_limit ?> Yrs</b></div>
        </div>
    <?php endif; ?>
</div>
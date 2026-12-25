<?php

/**
 * @var object $package
 * @var string $cssversion
 */
?>
<?php helper('packageImage'); ?>
<?php
// Data Formatting
$TAGS = explode(',', $package->TAGS);
?>
<link rel="stylesheet" href="/css/package-detail-mobile.css?v=<?= $cssversion ?>">
<div>

    <div itemscope itemtype="<?= base_url(); ?>">

        <meta itemprop="name" content="<?= $package->PACKAGE_NAME; ?>" />

        <meta itemprop="url" content="<?= '/package/' . $package->SLUG; ?>" />

        <meta itemprop="description" content="<?= $package->META_DESC; ?>" />

        <meta itemprop="datePublished" content="<?= $package->updated_at; ?>" />

    </div>

</div>
<div class="scroll-margin">
    <div class="package_detail_content_mobile">

        <section class="pdf-download" id="pdf">
            <button class="btn btn-theme btn-warning share-button"><i class='bx bxs-share-alt'></i></button>
            <?php if (!empty($package->PACKAGE_PDF)): ?>
                <button data-href="/upload/package_pdf/<?= $package->PACKAGE_PDF; ?>" onclick="downloadURI('/upload/package_pdf/<?= $package->PACKAGE_PDF; ?>','')" type="button" class="btn btn-theme btn-warning "> PDF <i class='bx bxs-download'></i></button>
            <?php endif; ?>
        </section>

        <section class="images" id="package_images">
            <!-- Swiper -->
            <div class="swiper package_images">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <?= imageLinkType($package->PACKAGE_IMAGE); ?>
                    </div>
                    <?php $media = json_decode($package->MEDIA ?? '[]') ?: []; ?>
                    <?php foreach ($media ?? [] as $item): ?>
                        <?php if ($item->type == 'image'): ?>
                            <div class="swiper-slide">
                                <?php if (str_contains($item->url, 'drive.google.com')): ?>
                                    <img src="<?= gdriveImage($item->url, 640) ?>" alt="">
                                <?php else: ?>
                                    <?= imageLinkType($item->url); ?>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </section>

        <section class="container py-2" id="package_name">
            <p class="heading fw-bold my-1 text-capitalize"><?= $package->PACKAGE_NAME; ?></p>
            <p><?= $package->META_DESC ?></p>
            <span class="text-theme-secondary me-1 "><i class='bx bxs-location-plus'></i></span><span class="fw-bold text-capitalize"><?= $package->LOCATION; ?></span> • <span class="fw-bold"><?= $package->COUNTRY; ?></span>
        </section>

        <section class="container" id="quick-info">
            <div class="d-flex justify-content-between flex-wrap gap-1 pb-2">
                <div class="small-icon-card">
                    <div class="icon">
                        <i class="bx bx-time-five"></i>
                    </div>
                    <div class="detail">
                        <p class="text-uppercase m-0">Duration</p>
                        <p class="fw-semibold text-uppercase m-0"><?= ($package->STAY) ?? '' ?></p>
                    </div>
                </div>
                <div class="small-icon-card">
                    <div class="icon">
                        <i class="bx bx-map-pin"></i>
                    </div>
                    <div class="detail">
                        <p class="text-uppercase m-0">Pick n Drop</p>
                        <p class="fw-semibold text-uppercase m-0"><?= ($package->PICKNDROP) ?? 'Delhi to Delhi' ?></p>
                    </div>
                </div>
                <?php $PriceIconCard = function ($REQUEST_PRICE, $PRICE_1) { ?>

                    <div class="icon">
                        <i class="bx bx-rupee"></i>
                    </div>
                    <div class="detail">
                        <p class="text-uppercase m-0">Starting Price</p>
                        <p class="fw-semibold text-uppercase m-0">
                            <?php if ($REQUEST_PRICE) : ?>
                                Price on Request
                            <?php else: ?>
                                ₹ <?= $PRICE_1; ?>
                            <?php endif; ?>
                        </p>
                    </div>

                <?php
                };
                ?>
                <a class="small-icon-card text-decoration-none" id="upperCard" href="#costing">
                    <?php $PriceIconCard($package->REQUEST_PRICE, $package->PRICE_1); ?>
                </a>
            </div>
        </section>

        <section class="container mb-3" id="costing">
            <p class=" fw-bold my-1 text-capitalize">Costing</p>

            <?php if (!$package->REQUEST_PRICE): ?>
                <div class="d-grid gap-2">
                    <button aria-label="Check Prices" type="button" class="btn btn-lg btn-outline-success" data-bs-toggle="modal" data-bs-target="#Checkprices">Check Prices</button>
                </div>
            <?php endif; ?>

            <?= view('pages/packages/component/cost-section-sidebar', ['package' => $package]) ?>

            <b>Note</b>

            <ul>

                <li>GST 5% Extra</li>

                <li>Extra Bedding will be on floor</li>

                <li>Price may change without any prior notice</li>

                <li>Early Check-Ins and late Check-Outs are not permissible, as we cannot abide hotel policies</li>

                <li>⁠Extra Mattress will be provided for triple sharing and quad sharing</li>

                <li> ⁠4x4 Vehicle charges are not included in package price.</li>

                <li>Complete Itinerary will be followed but can be altered as per the requirement without intimation.</li>

            </ul>
        </section>
        <section class="container mb-3" id="dates">
            <p class=" fw-bold my-1 text-capitalize">Dates</p>
            <?= view('pages/packages/component/dates-section', ['package' => $package]) ?>
        </section>
        <section class="container mb-3" id="itinerary">
            <p class="fw-bold my-1 text-capitalize">Day wise itinerary</p>
            <?= view('pages/packages/component/itinerarySection', ['package' => $package]) ?>
        </section>
        <br>
        <section class="container mb-3" id="Inclusion">
            <div class="row">
                <div class="col-lg-6">

                    <div class="accordion accordion-flush" id="Inclusion-Accordion">
                        <!-- Gadgets -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingGadgets">
                                <button class="accordion-button collapsed text-bg-success fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseInclusion-Accordion" aria-expanded="false" aria-controls="collapseGadgets">
                                    Trip Inclusion
                                </button>
                            </h2>
                            <div id="collapseInclusion-Accordion" class="accordion-collapse collapse " aria-labelledby="headingGadgets" data-bs-parent="#Inclusion-Accordion">
                                <div class="accordion-body">
                                    <div class="alert alert-success">
                                        <div class="wysiwyg">
                                            <?= $package->INCLUSION ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <section class="container mb-3" id="Exclusion">
            <div class="row">
                <div class="col-lg-6">
                    <div class="accordion accordion-flush" id="Exclusion-Accordion">
                        <!-- Gadgets -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingGadgets">
                                <button class="accordion-button collapsed text-bg-danger fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseExclusion-Accordion" aria-expanded="false" aria-controls="collapseGadgets">
                                    Trip Exclusion
                                </button>
                            </h2>
                            <div id="collapseExclusion-Accordion" class="accordion-collapse collapse" aria-labelledby="headingGadgets" data-bs-parent="#Exclusion-Accordion">
                                <div class="accordion-body">
                                    <div class="alert alert-danger">
                                        <div class="wysiwyg">
                                            <?= $package->EXCLUSION ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <section class="container mb-3" id="Highlight">

            <div class="accordion accordion-flush" id="HighlightAccordion">

                <!-- Gadgets -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="Highlight">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-Highlight" aria-expanded="false" aria-controls="collapseGadgets">
                            Highlight
                        </button>
                    </h2>
                    <div id="collapse-Highlight" class="accordion-collapse collapse" aria-labelledby="Highlight">
                        <div class="accordion-body">
                            <div class="wysiwyg">
                                <?= $package->TRIP_HIGHLIGHT ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php if (!empty($package->PACKAGE_MISC)): ?>
            <section class="container mb-3" id="Miscellaneous">
                <div class="accordion accordion-flush" id="MiscellaneousAccordion">

                    <!-- Gadgets -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingGadgets">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapsemisc" aria-expanded="false" aria-controls="collapseGadgets">
                                Miscellaneous
                            </button>
                        </h2>
                        <div id="collapsemisc" class="accordion-collapse collapse" aria-labelledby="headingGadgets" data-bs-parent="#MiscellaneousAccordion">
                            <div class="accordion-body">
                                <div class="wysiwyg">
                                    <?= $package->PACKAGE_MISC ?>
                                </div>
                            </div>
                        </div>
                    </div>


            </section>
        <?php endif; ?>
        <section class="container mb-3" id="thingstocarry">
            <p class="heading fw-bold my-1 text-capitalize">Things To Carry</p>

            <div class="accordion accordion-flush" id="thingsToCarryAccordion">

                <!-- Gadgets -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingGadgets">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseGadgets" aria-expanded="false" aria-controls="collapseGadgets">
                            Gadgets
                        </button>
                    </h2>
                    <div id="collapseGadgets" class="accordion-collapse collapse" aria-labelledby="headingGadgets" data-bs-parent="#thingsToCarryAccordion">
                        <div class="accordion-body">
                            <ul>
                                <li>Camera</li>
                                <li>Power Bank</li>
                                <li>LED torch light</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Gears -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingGears">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseGears" aria-expanded="false" aria-controls="collapseGears">
                            Gears
                        </button>
                    </h2>
                    <div id="collapseGears" class="accordion-collapse collapse" aria-labelledby="headingGears" data-bs-parent="#thingsToCarryAccordion">
                        <div class="accordion-body">
                            <ul>
                                <li>A rucksack bag and a day pack</li>
                                <li>3-litre water bladder or water bottle</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Clothes -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingClothes">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseClothes" aria-expanded="false" aria-controls="collapseClothes">
                            Clothes
                        </button>
                    </h2>
                    <div id="collapseClothes" class="accordion-collapse collapse" aria-labelledby="headingClothes" data-bs-parent="#thingsToCarryAccordion">
                        <div class="accordion-body">
                            <ul>
                                <li>A sun cap and a woolen cap</li>
                                <li>UV protected sunglasses</li>
                                <li>One cotton long sleeves and 2 short sleeve t-shirt</li>
                                <li>1 fleece jacket</li>
                                <li>1 heavy Thick jacket/down jacket</li>
                                <li>1 pair of gloves At least 2 long pants (trek pants and cargo pants are favourable)</li>
                                <li>4 sets of undergarments</li>
                                <li>2 pair of socks</li>
                                <li>A small towel</li>
                                <li>A rain jacket or a poncho</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Footwear -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingFootwear">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFootwear" aria-expanded="false" aria-controls="collapseFootwear">
                            Footwear
                        </button>
                    </h2>
                    <div id="collapseFootwear" class="accordion-collapse collapse" aria-labelledby="headingFootwear" data-bs-parent="#thingsToCarryAccordion">
                        <div class="accordion-body">
                            <ul>
                                <li>Above-the-ankle waterproof and breathable hiking boots with good grip</li>
                                <li>Flip flops/sandals</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Medication -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingMedication">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMedication" aria-expanded="false" aria-controls="collapseMedication">
                            Medication
                        </button>
                    </h2>
                    <div id="collapseMedication" class="accordion-collapse collapse" aria-labelledby="headingMedication" data-bs-parent="#thingsToCarryAccordion">
                        <div class="accordion-body">
                            <ul>
                                <li>Glucose powder</li>
                                <li>Medicines for headaches</li>
                                <li>Medicines for diarrhoea</li>
                                <li>Medicines for muscular pain</li>
                                <li>Medicines for motion and altitude sickness</li>
                                <li>Dettol</li>
                                <li>Bandages</li>
                                <li>Cotton</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Personal Accessories -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingAccessories">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-type="button" data-bs-toggle="collapse" data-bs-target="#collapseAccessories" aria-expanded="false" aria-controls="collapseAccessories">
                            Personal Accessories
                        </button>
                    </h2>
                    <div id="collapseAccessories" class="accordion-collapse collapse" aria-labelledby="headingAccessories" data-bs-parent="#thingsToCarryAccordion">
                        <div class="accordion-body">
                            <ul>
                                <li>Toothpaste</li>
                                <li>Toothbrush</li>
                                <li>Paper soap &amp; sanitizer</li>
                                <li>Sunscreen minimum of spf40</li>
                                <li>Lip balm</li>
                                <li>cold creams</li>
                                <li>Body spray</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </section>
        <section class="container mb-3" id="advisory">

            <div class="accordion accordion-flush" id="advisoryAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingAdvisory">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAdvisory" aria-expanded="false" aria-controls="collapseAdvisory">
                            Advisory
                        </button>
                    </h2>
                    <div id="collapseAdvisory" class="accordion-collapse collapse" aria-labelledby="headingAdvisory" data-bs-parent="#advisoryAccordion">
                        <div class="accordion-body">
                            <ul>
                                <li>Carry minimum weight.</li>
                                <li>Please take care of Precautions needed for COVID-19 Pandemic.</li>
                                <li>Do not litter.</li>
                                <li>Alcohol and smoking is at their own risk.</li>
                                <li>The decision of the trek leader will be final and binding.</li>
                                <li>Delays may occur due to weather conditions & Traffic Conditions.</li>
                                <li>Any person with health conditions like Asthma etc. is advised not to go for this expedition. However, if they so decide, it is at their own risk.</li>
                                <li>Do not wander off on your own.</li>
                                <li>Please take care of your baggage.</li>
                                <li>Please keep yourself hydrated throughout the trek and fuel yourself with some energy bars, protein bars, or any snacks to maintain the energy level.</li>
                                <li>Involve yourself in some physical activities like jumping, running, stretching, as it increases the stamina and strength of the body.</li>
                                <li>People with any physical ailments are advised not to come on the trek.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </section>
        <?php if (!empty($package->PACKAGE_TNC)): ?>
            <section class="container mb-3" id="tnc">

                <div class="accordion accordion-flush" id="tncAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTnc">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTnc" aria-expanded="false" aria-controls="collapseTnc">
                                Terms & Conditions
                            </button>
                        </h2>
                        <div id="collapseTnc" class="accordion-collapse collapse" aria-labelledby="headingTnc" data-bs-parent="#tncAccordion">
                            <div class="accordion-body">
                                <div class="wysiwyg">
                                    <?= $package->PACKAGE_TNC ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>
        <?php $faqs = !empty($package->PACKAGE_FAQ) ? json_decode($package->PACKAGE_FAQ, true) : []; ?>
        <?php if (!empty($faqs)): ?>
            <section class="container mb-5 pb-5" id="tnc">
                <p class="heading fw-bold my-1 text-capitalize">Frequently Asked Questions</p>
                <?= view('pages/packages/component/faq-section', ['FAQS' => $package->PACKAGE_FAQ]) ?>
            </section>

        <?php endif; ?>
    </div>
</div>
<?= view('pages/component/check-prices-popup', ['package' => $package]) ?>
<div class="corner-anchor" in-view="is-inview">
    <a class="small-icon-card text-decoration-none cornerPos" id="cornerCard" style="--smallIconCardbg:var(--maincolor);--smallIconColor:var(--text-color);" href="#quick-info">
        <?php $PriceIconCard($package->REQUEST_PRICE, $package->PRICE_1); ?>
    </a>
</div>
<div id="trigger-nav-menu-animation" class="mb-5 pt-1"></div>

<!-- Swiper JS -->

<script src="/js/button_trigger_package.js?v=<?= $cssversion ?>"></script>
<script>
    const shareButton = document.querySelector('.share-button');
    const shareDialog = document.querySelector('.share-dialog');
    const closeButton = document.querySelector('.close-button');
    shareButton.addEventListener('click', event => {
        if (navigator.share) {
            const shareMessage = `✨ <?= addslashes($package->PACKAGE_NAME) ?> ✨\n\n` +
                `📍 <?= addslashes($package->LOCATION) ?>\n` +
                `⏱️ <?= $package->DURATION ?> Days\n` +
                `🏷️ <?= $package->PACKAGE_TYPE ?>\n\n` +
                `💰 Pricing (per person):\n` +
                `  <?= $package->INFO_P1 ?? '' ?>: ₹<?= number_format($package->PRICE_1) ?? '' ?>\n` +
                `  <?= $package->INFO_P2 ?? '' ?>: ₹<?= number_format($package->PRICE_2) ?? '' ?>\n` +
                `  <?= $package->INFO_P3 ?? '' ?>: ₹<?= number_format($package->PRICE_3) ?? '' ?>\n\n` +
                `✅ Inclusions:\n` +
                `<?= addslashes(strip_tags($package->INCLUSION) ?? '') ?>` +
                `<?= addslashes($package->DESCRIPTION ?? '') ?>\n\n` +
                `🚀 Book now on Voyagers Beat app!\n` +
                `🔗 https://voyagersbeat.com/package/<?= $package->SLUG ?>\n` +
                `📲 Open in app: voyagersbeat://package/<?= $package->SLUG ?>\n\n` +
                `📞 Contact: +91 9667711662`;

            navigator.share({
                    title: '✨ <?= addslashes($package->PACKAGE_NAME) ?> ✨',
                    text: shareMessage
                })
                .then(() => {
                    console.log('Thanks for sharing!');
                })
                .catch(console.error);
        } else {
            shareDialog.classList.add('is-open');
        }
    });
</script>
<script>
    const PackageDates = '<?= $package->DATES ?>';
</script>
<script src="/js/package-dates.js?v=<?= $cssversion ?>"></script>
<script>
    const upperCard = document.getElementById('upperCard');
    const cornerCard = document.getElementById('cornerCard');

    if (upperCard && cornerCard) {
        const observer = new IntersectionObserver(([entry]) => {
            cornerCard.classList.toggle('is-hidden', entry.isIntersecting);
        }, {
            threshold: 0
        });

        observer.observe(upperCard);
    }
</script>

<script>
    var PACKAGE_ID = <?= $package->PACKAGE_ID ?>;
</script>
<script src="/js/incVisitCount.js?v=<?= $cssversion ?>"></script>
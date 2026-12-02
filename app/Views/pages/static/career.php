<?php

/**
 * @var object $jobs
 */
?>
<div class="bgSecondaryTheme text-white py-4 mb-4">
    <div class="container">
        <h1 class="mb-1">Join Our Team</h1>
    </div>
</div>
<div class="container">
    <div>
        <h1>Where <span class="text-warning">Adventure</span> Meets <span class="text-warning">Opportunity</span></h1>
        <p class="fs-5">We are a vibrant Social Travel Community that brings like-minded explorers together through meticulously organized trips and fixed departures. If you’re eager to make a difference in the travel industry and help others create unforgettable memories, you’ve come to the right place!
        </p>
    </div>
    <div>
        <h1>Join Our <span class="text-warning">Team</span></h1>
        <p class="fs-5">Our community aims to bring a sense of solidarity to everyone, no matter who they are or where they come from. This can only be achieved if we as an organization embrace the individuality of each person on our team. We are looking for people who believe that traveling is not just a way to explore places, but an experience they will cherish for the rest of their lives.
        </p>
        <p class="fs-2 fw-bold text-center">Become a part of our team. Become a Voyager</p>
    </div>

    <div>
        <h1 class="text-center">Why <span class="text-warning">Voyagers Beat</span> ?</h1>
        <br>
        <!-- Swiper -->
        <div class="swiper career-swiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="square card p-5 grid-center">
                        <div>
                            <div class="text-center">
                                <img src="https://cdn-icons-png.flaticon.com/512/6487/6487724.png" width="128" height="128" alt="">
                            </div>

                            <h4 class="text-warning text-center">Community Impact</h4>
                            <hr>
                            <p>Help build a community of travel enthusiasts and make a positive impact on their travel experiences.</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="square card p-5 grid-center">
                        <div>
                            <div class="text-center">
                                <img src="https://cdn-icons-png.flaticon.com/512/6016/6016261.png" width="128" height="128" alt="">
                            </div>

                            <h4 class="text-warning text-center">Growth and Development</h4>
                            <hr>
                            <p>We invest in your personal and professional growth through training, workshops, and mentorship programs.</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="square card p-5 grid-center">
                        <div>
                            <div class="text-center">
                                <img src="https://cdn-icons-png.flaticon.com/512/11813/11813316.png" width="128" height="128" alt="">
                            </div>
                            <h4 class="text-warning text-center">Work-Life Balance</h4>
                            <hr>
                            <p>We believe in the importance of balance, Enjoy, flexible work hours and the freedom to work from anywhere, so you can live your best life while doing what you love.</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="square card p-5 grid-center">
                        <div>
                            <div class="text-center">
                                <img src="https://cdn-icons-png.flaticon.com/512/18254/18254132.png" width="128" height="128" alt="">
                            </div>

                            <h4 class="text-warning text-center">One Common Love</h4>
                            <hr>
                            <p>There’s no boundary to growth and learning when you share one common love with your peers i.e, Travel.</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="square card p-5 grid-center">
                        <div>
                            <div class="text-center">
                                <img src="https://cdn-icons-png.flaticon.com/512/11922/11922619.png" width="128" height="128" alt="">
                            </div>

                            <h4 class="text-warning text-center">Dynamic Work Environment</h4>
                            <hr>
                            <p>Be part of a fast-paced, innovative team that thrives on creativity and collaboration.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>

    <div class="pt-5">
        <h3 class="text-center">The Best <b class="text-warning">Company </b> = The Best <b class="text-warning">Perks </b></h3>


        <div class="row">
            <div class="col-3 perk-item">
                <img width="100%" src="/assets/img/career1.png" alt="5 Days Working">
                <hr>
                <h5 class="fw-bolb text-center">6 Days Working</h5>

            </div>
            <div class="col-3 perk-item">
                <img width="100%" src="/assets/img/career2.png" alt="Monthly R&R">
                <hr>
                <h5 class="fw-bolb text-center">Monthly R&R</h5>

            </div>
            <div class="col-3 perk-item">
                <img width="100%" src="/assets/img/career3.png" alt="Quarterly Outings">
                <hr>
                <h5 class="fw-bolb text-center">Quarterly Outings</h5>

            </div>
            <div class="col-3 perk-item">
                <img width="100%" src="/assets/img/career4.png" alt="Peaceful Culture">
                <hr>
                <h5 class="fw-bolb text-center">Peaceful Culture</h5>

            </div>
        </div>
    </div>
    <hr>
    <h3 class="">Current <b class="text-warning">Openings </b></h3>
    <div class="row">

        <div class="nav flex-column nav-pills col-lg-3 card p-2" id="v-pills-tab" role="tablist" aria-orientation="vertical">
            <?php foreach ($jobs as $index => $row): ?>
                <button class="nav-link <?= ($index == 0) ? 'active' : '' ?> position-relative border mb-1" id="v-pills-<?= $row->JOB_ID ?>" data-bs-toggle="pill" data-bs-target="#v-pills-tab-<?= $row->JOB_ID ?>" type="button" role="tab">
                    <?= $row->JOB_TITLE ?>
                    <?php if ($row->OPENING_COUNT > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">
                            <?= $row->OPENING_COUNT ?>
                        </span>
                    <?php endif; ?>
                </button>
            <?php endforeach; ?>

        </div>
        <div class="tab-content card col-lg-9 p-2" id="v-pills-tabContent">
            <?php foreach ($jobs as $index => $row): ?>
                <div class="tab-pane fade <?= ($index == 0) ? 'show active' : '' ?>" id="v-pills-tab-<?= $row->JOB_ID ?>" role="tabpanel">
                    <div>
                        <div class="row" style="padding:0 0 0 10px;">
                            <div>
                                <h5 class="text-warning">Skills Required</h5>
                                <hr>
                                <div class="wysiwyg" style="padding:0 10px;">
                                    <?php echo $row->JOB_SKILL; ?>
                                </div>
                            </div>
                            <div>
                                <h5 class="text-warning">Roles & Responsibilities</h5>
                                <hr>
                                <div class="wysiwyg" style="padding:0 10px;">
                                    <?php echo $row->JOB_ROLES; ?>
                                </div>
                            </div>
                            <div>
                                <h5 class="text-warning">Qualification</h5>
                                <hr>
                                <div class="wysiwyg" style="padding:0 10px;">
                                    <?php echo $row->JOB_QUAL; ?>
                                </div>
                            </div>
                            <div>
                                <h5 class="text-warning">Salary</h5>
                                <hr>
                                <div>
                                    Based on experience of candidate
                                    <br><br>
                                    For query mail at hr@voyagersbeat.com <br> contact us @ 9667100139
                                    <br><br>
                                    <b class="maincolor">Location : </b>
                                    <address>Aggarwal Plaza, 2nd Floor, 210, Netaji Subhash Place, Pitampura, Delhi, 110034</address>
                                </div>
                            </div>
                        </div>


                        <div style="padding:0 0 10px 10px;">
                            <?php if ('' !== $row->G_FORM_LINK_JOB) { ?><a href="<?php echo $row->G_FORM_LINK_JOB; ?>" class="btn btn-primary">Apply Job For <?= $row->JOB_TITLE; ?></a><?php } ?>
                            <?php if ('' !== $row->G_FORM_LINK_INT) { ?><a href="<?php echo $row->G_FORM_LINK_INT; ?>" class="btn btn-secondary">Apply Internship For <?= $row->JOB_TITLE; ?></a><?php } ?>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="text-center">
        <a aria-label="open job form" href="https://forms.office.com/r/FyYzdgXATt">
            <img src="/assets/img/applynow.webp" width="300px" style="mix-blend-mode: darken;" alt="">
        </a>
    </div>
    <h1 class="text-center mb-4">Have any <b class="text-warning">Doubts ?</b></h1>

    <div class="accordion accordion-flush" id="faqAccordion">

        <div class="accordion-item">
            <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button collapsed fs-5 fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                    Why Should I Join Voyagers Beat?
                </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    The question should be, why shouldn’t you join Voyagers Beat? From career growth to the coolest working environment, we have everything here. Whether you are a fresher or an experienced manager, what we can guarantee is a positive working environment where your efforts will be valued.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button fs-5 fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                    Do I need a Travel and Tourism degree to work at Voyagers Beat?
                </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse show" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Hmm… that’s a good question. The answer depends on the role. If you are looking for a job in Sales or Operations, your Travel and Tourism degree will definitely give you a brownie point. If you’re seeking an opportunity in Marketing, IT, Accounts, HR departments, etc., the eligibility will vary accordingly. More than an academic degree, traveling is a journey of self-exploration. If you are a traveler at heart and have experiences from the trails, then that’s your biggest certificate.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed fs-5 fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    Can I freelance with Voyagers Beat?
                </button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Of course, you can. If you are a student or stuck in a different profession but your heart lies in travel, we feel you, friend. We encourage freelancers for trip leading and marketing. If you feel like working with Voyagers Beat and turning your free time into something productive, you should apply.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header" id="headingFour">
                <button class="accordion-button collapsed fs-5 fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                    How many working days are in Voyagers Beat?
                </button>
            </h2>
            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Before telling you the answer, let us make something clear. Yes, we are a travel community, and we work with a corporate structure. But there is something that makes us a community.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header" id="headingFive">
                <button class="accordion-button collapsed fs-5 fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                    What are the rewards and recognition at Voyagers Beat?
                </button>
            </h2>
            <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Your efforts will never go unnoticed here. We host a monthly RnR (Rewards and Recognition) event on the last Saturday of every month. It’s a strict no-work day filled with games, team bonding, recognition for the best employees of the month, and a review of our progress. We wrap up the day by eating together.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header" id="headingSix">
                <button class="accordion-button collapsed fs-5 fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                    Will I get any discounts on trips?
                </button>
            </h2>
            <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Yes, that’s exactly why we offer exclusive employee discounts on all our trips. Our products are experiences you need to feel and explore, and we believe that our employees should experience them firsthand. You can also bring up to three friends or family members with the same discount.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header" id="headingSeven">
                <button class="accordion-button collapsed fs-5 fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                    Where can I find current openings at Voyagers Beat?
                </button>
            </h2>
            <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    You can find updates on openings right here on our website or LinkedIn. Simply search for Voyagers Beat on LinkedIn and follow our page. You’ll get notifications about job postings and, of course, become part of our LinkedIn family!
                </div>
            </div>
        </div>

    </div>
</div>
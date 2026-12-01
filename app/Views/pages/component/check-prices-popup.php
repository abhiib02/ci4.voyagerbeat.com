<script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>
<?php

/**
 * @var object $package
 */
?>
<!-- Modal -->
<div class="modal fade" id="Checkprices" tabindex="-1" aria-labelledby="CheckpricesLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div id="app">
                <div class="modal-header sticky-top bg-white">
                    <h1 class="modal-title fs-5 w-100" id="CheckpricesLabel">
                        Check Prices {{ pkg.PACKAGE_NAME }}
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <form>
                        <div class="container ">
                            <div class="card border rounded p-3">
                                <div class="row g-3">

                                    <!-- Dates -->
                                    <div class="col-12 col-md-6">
                                        <label class="form-label">Date</label>
                                        <select name="date" class="form-select" v-model="selectedDate" required>
                                            <option value="" disabled>Choose your option</option>
                                            <option v-for="(d, i) in dateList" :key="i" :value="d.raw">
                                                {{ d.label }}<template v-if="d.surcharge"> | Surcharge ₹{{ d.surcharge }}</template>
                                            </option>
                                        </select>
                                        <div v-if="dateList.length === 0" class="text-danger small mt-1">
                                            No upcoming batch dates available. Please contact us.
                                        </div>
                                    </div>

                                    <!-- Adults -->
                                    <div class="col-12 col-md-6">
                                        <label class="form-label">Adults</label>
                                        <input type="number" name="adults" class="form-control"
                                            inputmode="numeric" pattern="[0-9]*" min="1" max="50" step="1"
                                            v-model.number="adults" required>
                                    </div>

                                    <!-- Sharing -->
                                    <div class="col-12 col-md-6">
                                        <label class="form-label">Sharing</label>
                                        <select name="sharing" class="form-select" v-model="sharing" required>
                                            <option value="" disabled>Choose Sharing</option>
                                            <option v-for="opt in sharingOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                                        </select>
                                    </div>

                                    <!-- Travel Mode / Pickup Point -->
                                    <div class="col-12 col-md-6">
                                        <label class="form-label">Travel Mode / Pickup Point</label>
                                        <select name="travelmode" class="form-select" v-model="travelMode" required>
                                            <option value="" disabled>Choose your option</option>
                                            <option v-for="opt in travelModeOptions" :key="opt.value" :value="opt.value + '|' + opt.label">
                                                {{ opt.value }}. {{ opt.label }}
                                            </option>
                                        </select>
                                    </div>

                                    <!-- Total -->
                                    <div class="col-12" v-if="total > 0">
                                        <div class="d-flex justify-content-between align-items-center border-top pt-3">
                                            <span class="">Estimated Total (incl. 5% GST)</span>
                                            <span class="fs-5 fw-bold">₹ {{base}} + (5% GST) = ₹{{ total }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <script>
                    const {
                        createApp,
                        reactive,
                        ref,
                        computed
                    } = Vue;

                    createApp({
                        setup() {
                            const MONTH_ABBR = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                            const GST = 0.05;

                            const pkg = reactive({
                                PACKAGE_ID: <?= (int)$package->PACKAGE_ID ?>,
                                PACKAGE_NAME: <?= json_encode($package->PACKAGE_NAME) ?>,
                                BOOKING_AMOUNT: <?= (int)($package->BOOKING_AMOUNT ?: BOOKING_AMOUNT) ?>,
                                SPACIAL_OFFER: <?= (float)$package->SPACIAL_OFFER ?>,
                                DATES: <?= json_encode((string)$package->DATES) ?>,
                                HEAD_PRICE: <?= json_encode(strip_tags($package->HEAD_PRICE)) ?>,
                                HEAD_WTPRICE: <?= json_encode(strip_tags($package->HEAD_WTPRICE)) ?>,
                                HEAD_WT2PRICE: <?= json_encode(strip_tags($package->HEAD_WT2PRICE)) ?>,
                            });

                            // index 0..4 = P5..P1
                            const sharingLabels = <?= json_encode([$package->INFO_P5, $package->INFO_P4, $package->INFO_P3, $package->INFO_P2, $package->INFO_P1]) ?>;
                            const priceArr = <?= json_encode(array_map('floatval', [$package->PRICE_5, $package->PRICE_4, $package->PRICE_3, $package->PRICE_2, $package->PRICE_1])) ?>; // travelmode 3
                            const wtPriceArr = <?= json_encode(array_map('floatval', [$package->WT_PRICE_5, $package->WT_PRICE_4, $package->WT_PRICE_3, $package->WT_PRICE_2, $package->WT_PRICE_1])) ?>; // travelmode 2
                            const wt2PriceArr = <?= json_encode(array_map('floatval', [$package->WT2_PRICE_5, $package->WT2_PRICE_4, $package->WT2_PRICE_3, $package->WT2_PRICE_2, $package->WT2_PRICE_1])) ?>; // travelmode 1

                            // ---- form state ----
                            const selectedDate = ref('');
                            const adults = ref(1);
                            const sharing = ref('');
                            const travelMode = ref('');

                            // ---- options ----
                            const sharingOptions = computed(() =>
                                sharingLabels
                                .map((label, idx) => label ? {
                                    value: `${idx}|${label}`,
                                    label
                                } : null)
                                .filter(Boolean)
                            );

                            const travelModeOptions = computed(() => {
                                const opts = [];
                                if (wt2PriceArr[4]) opts.push({
                                    value: '1',
                                    label: pkg.HEAD_WT2PRICE || 'Self Travel Price 2'
                                });
                                if (wtPriceArr[4]) opts.push({
                                    value: '2',
                                    label: pkg.HEAD_WTPRICE || 'Self Travel Price'
                                });
                                opts.push({
                                    value: '3',
                                    label: pkg.HEAD_PRICE || 'Voyagers Beat Transport'
                                });
                                return opts;
                            });

                            const dateList = computed(() => {
                                const today = new Date();
                                today.setHours(0, 0, 0, 0);

                                const fmt = s => {
                                    const [d, m, y] = s.trim().split('/').map(Number);
                                    return `${String(d).padStart(2, '0')}/${MONTH_ABBR[m - 1]}/${y}`;
                                };

                                return (pkg.DATES || '').split(',')
                                    .filter(e => e.trim())
                                    .map(entry => {
                                        const [raw, surcharge] = entry.split('|');
                                        const rawLabel = raw.trim();
                                        const [d, m, y] = rawLabel.split('-')[0].trim().split('/').map(Number);
                                        return {
                                            raw: entry,
                                            label: rawLabel.split('-').map(fmt).join(' - '),
                                            surcharge: parseInt(surcharge || '0', 10),
                                            startDate: new Date(y, m - 1, d),
                                        };
                                    })
                                    .filter(d => d.startDate >= today);
                            });

                            // ---- price ----
                            const base = computed(() => {
                                const tmode = parseInt(travelMode.value, 10);
                                const idx = parseInt(String(sharing.value).split('|')[0], 10);
                                const n = parseInt(adults.value, 10);
                                if (!selectedDate.value || isNaN(tmode) || isNaN(idx) || !(n > 0)) return 0;

                                const arr = tmode === 1 ? wt2PriceArr : tmode === 2 ? wtPriceArr : priceArr;
                                const perPerson = arr[idx] || 0;
                                const surcharge = (parseInt(String(selectedDate.value).split('|')[1] || '0', 10) || 0) * n;

                                const base = perPerson * n + surcharge;
                                return base;
                            });
                            const total = computed(() => {
                                const tmode = parseInt(travelMode.value, 10);
                                const idx = parseInt(String(sharing.value).split('|')[0], 10);
                                const n = parseInt(adults.value, 10);
                                if (!selectedDate.value || isNaN(tmode) || isNaN(idx) || !(n > 0)) return 0;

                                const arr = tmode === 1 ? wt2PriceArr : tmode === 2 ? wtPriceArr : priceArr;
                                const perPerson = arr[idx] || 0;
                                const surcharge = (parseInt(String(selectedDate.value).split('|')[1] || '0', 10) || 0) * n;

                                const base = perPerson * n + surcharge;
                                const withGst = base + base * GST;
                                const offer = withGst * (pkg.SPACIAL_OFFER / 100);
                                return Math.round(withGst - offer);
                            });

                            function onSubmit(e) {
                                const form = e.target;
                                if (!form.checkValidity()) {
                                    e.preventDefault();
                                    form.reportValidity();
                                }
                            }

                            return {
                                pkg,
                                selectedDate,
                                adults,
                                sharing,
                                travelMode,
                                sharingOptions,
                                travelModeOptions,
                                dateList,
                                total,
                                base,
                                onSubmit
                            };
                        }
                    }).mount('#app');
                </script>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-theme btn-secondary" data-bs-dismiss="modal">Close</button>
                <?php if (auth('Admin', 'Employee', 'User', 'Manager')): ?>
                    <a type="button" href="/book/<?= $package->PACKAGE_ID ?>" class="btn btn-theme btn-success ">Book Now</a>
                <?php else: ?>
                    <button type="button" class="btn btn-theme btn-success" data-bs-toggle="modal" data-bs-target="#LoginPopup">Book Now</button>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>
</div>
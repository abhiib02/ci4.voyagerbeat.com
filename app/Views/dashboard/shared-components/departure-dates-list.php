<?php

/**
 * @var array $Departures
 * @var string $todaydate
 * @var int $totalAdults
 */
?>
<?php $totalAdults = 0;
$totalAdults = array_sum(array_column($Departures, 'adults'));
$totalMale = 0;
$totalFemale = 0;
$totalOther = 0;
foreach (($Departures ?? []) as $index => $departure) {
    $paxDetailArrofObj = json_decode($departure->pax_details);
    $males = 0;
    $females = 0;
    $other = 0;
    foreach ($paxDetailArrofObj as $pax) {
        if ($pax->gender == 'Male') {
            $males++;
        } elseif ($pax->gender == 'Female') {
            $females++;
        } else {
            $other++;
        }
    }

    $totalMale = $totalMale + $males;
    $totalFemale = $totalFemale + $females;
    $totalOther = $totalOther + $other;
}

?>
<div class="d-flex justify-content-between">
    <div>
        <form method="get" class="d-flex">
            <div class="mb-3">
                <label for="">Start Date</label>
                <input type="date" class="form-control" value="<?= esc($todaydate) ?>" name="start" onchange="this.form.submit()">
            </div>
        </form>
    </div>
</div>

<div class="border rounded">
    <table class="table table-hover" id="datatable" data-order='[[ 0, "desc" ]]'>
        <thead class="table-light">
            <tr>
                <th>Start - End Date</th>
                <th>Package Name</th>
                <th>Pick and Drop (Ignore first number)</th>
                <th>Name</th>
                <th>Contact</th>
                <th>Adults (<?= $totalAdults ?>) | M [<?= $totalMale ?>] F [<?= $totalFemale ?>] O [<?= $totalOther ?>]</th>
                <th>Pax Details</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>

            <?php if (!empty($Departures)): ?>
                <?php foreach (($Departures ?? []) as $index => $departure) : ?>
                    <?php $date = date($departure->created_at);
                    $day = date('d', strtotime($date));
                    $month = date('m', strtotime($date));
                    $year = date('Y', strtotime($date));
                    $lastday = date('t', strtotime($date));
                    $totalAdults = $totalAdults + (int)$departure->adults;
                    $paxDetailArrofObj = json_decode($departure->pax_details);
                    $males = 0;
                    $females = 0;
                    $other = 0;
                    foreach ($paxDetailArrofObj as $pax) {
                        if ($pax->gender == 'Male') {
                            $males++;
                        } elseif ($pax->gender == 'Female') {
                            $females++;
                        } else {
                            $other++;
                        }
                    }
                    ?>
                    <tr>
                        <td><?= $departure->date ?></td>
                        <td><?= $departure->package_name ?></td>
                        <td><?= $departure->travelmode ?></td>
                        <td><?= $departure->name ?></td>
                        <td><?= $departure->contact ?></td>
                        <td>
                            [ <b><?= $departure->adults ?></b> ] |
                            <b>Male :</b> <span class="text-primary fw-bold"><?= $males ?></span> |
                            <b>Female :</b> <span class="text-danger fw-bold"><?= $females ?></span> |
                            <b>Other :</b> <span class="hue-cycle fw-bold"><?= $other ?></span>
                        </td>
                        <td>
                            <?php if ($departure->pax_details && $departure->pax_details != "{}"): ?>
                                <button class="btn btn-sm btn-outline-dark" data-booking-id="<?= $departure->ID ?>" data-travelers="<?= esc($departure->pax_details, 'attr') ?>" onclick="showTravelersModel()">Show</button>
                                <dialog class="border-1 rounded" id="travelers-dialog-<?= $departure->ID; ?>">
                                    <div class="card">
                                        <div class="card-header d-flex justify-content-between">
                                            <div class=" align-content-center">
                                                <div class="fw-bold"><?= $departure->name ?>'s Travel Buddies</div>
                                            </div>
                                            <div>
                                                <button class="btn btn-sm btn-outline-dark" onclick="document.querySelector('#travelers-dialog-<?= $departure->ID; ?>').close();"><i class='bx bx-x'></i></button>
                                            </div>
                                        </div>

                                        <div class="card-body p-5">
                                            <ol class="row" style="width: 80vw;list-style-type: none;padding:0;display: flex;gap: 10px;flex-wrap: wrap;" id="output-dialog-<?= $departure->ID; ?>"></ol>
                                        </div>
                                        <div class="card-footer">
                                            <button class="btn btn-sm btn-outline-dark" onclick="document.querySelector('#travelers-dialog-<?= $departure->ID ?>').close();">Close</button>
                                        </div>
                                    </div>
                                </dialog>
                            <?php else: ?>
                                No details available
                            <?php endif; ?>

                        </td>
                        <?php if (auth('Admin')): ?>
                            <td><a class="btn btn-sm btn-outline-dark" href="/dashboard/all-bookings?start=<?= $year ?>-<?= $month ?>-<?= $day ?>&end=<?= $year ?>-<?= $month ?>-<?= $lastday ?>&customer_id=<?= $departure->user_id ?>">See Booking</a></td>
                        <?php endif; ?>
                        <?php if (auth('Manager')): ?>
                            <td><a class="btn btn-sm btn-outline-dark" href="/manager-dashboard/booking-list?start=<?= $year ?>-<?= $month ?>-<?= $day ?>&end=<?= $year ?>-<?= $month ?>-<?= $lastday ?>&customer_id=<?= $departure->user_id ?>">See Booking</a></td>
                        <?php endif; ?>


                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td>Nothing</td>
                    <td>Nothing</td>
                    <td>Nothing</td>
                    <td>Nothing</td>
                    <td>Nothing</td>
                    <td>Nothing</td>
                    <td>Nothing</td>
                    <td>Nothing</td>
                </tr>
            <?php endif; ?>

        </tbody>
    </table>
</div>
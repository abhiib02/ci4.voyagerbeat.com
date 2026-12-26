<?php

/**
 * @var array $Coupons
 */
?>
<div id="coupons" class="card">
    <div class="card-header d-flex justify-content-between">
        <div class="fw-bold">Coupons</div>
        <button type="button" class="waves-effect  btn btn-sm btn-success  white-text" onclick="openModel('codeCreate')">Create Code</button>
    </div>
    <div class="card-body">

        <dialog id="codeCreate" class="">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class=" align-content-center">Create Coupon Code</div>
                    <div>
                        <button class="btn btn-sm btn-outline-dark" onclick="document.querySelector('#codeCreate').close();"><i class='bx bx-x'></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <?= view('dashboard/admin/pages/coupon-partials/coupon-create') ?>
                </div>
            </div>




        </dialog>
        <div class="">
            <div class="border rounded">
                <table class="sortable table table-hover" id="datatable" data-order='[[ 4, "desc" ]]'>
                    <thead class="table-light">
                        <tr>
                            <th>Coupon ID</th>
                            <th>Code</th>
                            <th>Type</th>
                            <th>Worth</th>
                            <th>Count</th>
                            <th>Created On</th>
                            <th>Valid Till</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (($Coupons ?? []) as $coupon) { ?>
                            <tr>
                                <td><?= $coupon->Coupon_ID; ?></td>
                                <td><?= $coupon->Coupon_Code; ?></td>
                                <td><?= $coupon->Coupon_Type; ?></td>
                                <td><?= $coupon->Coupon_Worth; ?></td>
                                <td><?= $coupon->Coupon_Count; ?></td>
                                <td><?= format_ist($coupon->Created_at); ?></td>
                                <td><?= $coupon->Coupon_Validity; ?></td>
                                <td>

                                    <button type="button" class="waves-effect  btn btn-sm btn-primary white-text" onclick="openModel('codeupd<?= $coupon->Coupon_ID; ?>')">Update Code</button>
                                    <button onclick="deleteCodeconfirm(<?= $coupon->Coupon_ID; ?>)" class="btn btn-sm btn-danger mx-1">Delete</button>

                                    <dialog id="codeupd<?= $coupon->Coupon_ID; ?>">
                                        <div class="card">
                                            <div class="card-header d-flex justify-content-between">
                                                <div class=" align-content-center">Update Coupon Code</div>
                                                <div>
                                                    <button class="btn btn-sm btn-outline-dark" onclick="document.querySelector('#codeupd<?= $coupon->Coupon_ID; ?>').close();"><i class='bx bx-x'></i></button>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <?= view('dashboard/admin/pages/coupon-partials/coupon-update', ['coupon' => $coupon]) ?>
                                            </div>
                                        </div>
                                    </dialog>

                                    <form action="/deleteCoupon" id="delcode<?= $coupon->Coupon_ID ?>" method="post">
                                        <input type="hidden" name="id" value="<?= $coupon->Coupon_ID ?>">
                                    </form>


                                </td>
                            </tr>

                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function deleteCodeconfirm(id) {
        let form = document.querySelector(`#delcode${id}`);
        if (confirm('Do You Really Want to Delete this Code ?')) {
            form.submit();
        }
    }
</script>
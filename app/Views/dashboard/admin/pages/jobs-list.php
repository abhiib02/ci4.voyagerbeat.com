<?php

/**
 * @var array $Jobs
 */
?>
<div id="jobs" class="card">
    <div class="card-header d-flex justify-content-between">
        <div class="fw-bold">Jobs</div>
        <button type="button" class="waves-effect  btn btn-sm btn-success  white-text" onclick="openModel('jobCreate')">Create Job</button>
        <dialog id="jobCreate">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class=" align-content-center">Create Job</div>
                    <div>
                        <button class="btn btn-sm btn-outline-dark" type="button" onclick="document.querySelector('#jobCreate').close();"><i class='bx bx-x'></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="/createJobProcess" method="post" id="createJob">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-floating mb-3">
                                    <input type="text" name="JOB_TITLE" class="form-control" id="floatingInput">
                                    <label for="floatingInput">Job Title</label>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-floating mb-3">
                                    <input type="number" name="OPENING_COUNT" class="form-control" id="floatingInput">
                                    <label for="floatingInput">OPENING (If Value bigger than 0,it will show Currently Hiring )</label>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-6">
                                <div class="form-floating mb-3">
                                    <input type="text" name="G_FORM_LINK_INT" class="form-control" id="floatingInput">
                                    <label for="floatingInput">Internship form link</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-floating mb-3">
                                    <input type="text" name="G_FORM_LINK_JOB" class="form-control" id="floatingInput">
                                    <label for="floatingInput">Job form link</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4">
                                <label for="floatingTextarea">SKILL</label>
                                <div class="form-floating">
                                    <textarea class="form-control materialize-textarea" name="JOB_SKILL" id="floatingTextarea"></textarea>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <label for="floatingTextarea">QUALIFICATION</label>
                                <div class="form-floating">
                                    <textarea class="form-control materialize-textarea" name="JOB_QUAL" id="floatingTextarea"></textarea>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <label for="floatingTextarea">Roles & Responsibilities</label>
                                <div class="form-floating">
                                    <textarea class="form-control materialize-textarea" name="JOB_ROLES" id="floatingTextarea"></textarea>
                                </div>
                            </div>
                        </div>

                    </form>



                    <div class="card-footer">
                        <button type="submit" onclick="document.querySelector('#jobCreate').close();" class="btn btn-success" form="createJob">Create Job</button>
                    </div>
                </div>

        </dialog>
    </div>
    <div class="card-body">

        <div class="">
            <div class="border rounded">
                <table class="sortable table table-hover" id="datatable" data-order='[[ 4, "desc" ]]'>
                    <thead class="table-light">
                        <tr>
                            <th>Job ID</th>
                            <th>Title</th>
                            <th>Openings</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (($Jobs ?? []) as $job) { ?>
                            <tr>
                                <td><?= $job->JOB_ID; ?></td>
                                <td><?= $job->JOB_TITLE; ?></td>
                                <td><?= $job->OPENING_COUNT; ?></td>
                                <td>
                                    <button type="button" class=" btn btn-sm btn-primary white-text" onclick="openModel('jobupd<?= $job->JOB_ID; ?>')">Update Job</button>
                                    <form action="/deleteJobProcess" method="post" id="delcode<?= $job->JOB_ID; ?>" style="display: inline;">
                                        <input type="hidden" name="id" value="<?= $job->JOB_ID; ?>">
                                        <button type="button" class=" btn btn-sm btn-danger white-text" onclick="deleteCodeconfirm(<?= $job->JOB_ID; ?>)">Delete Job</button>
                                    </form>
                                    <dialog id="jobupd<?= $job->JOB_ID; ?>">
                                        <div class="card">
                                            <div class="card-header d-flex justify-content-between">
                                                <div class=" align-content-center">Update Job</div>
                                                <div>
                                                    <button class="btn btn-sm btn-outline-dark" type="button" onclick="document.querySelector('#jobupd<?= $job->JOB_ID; ?>').close();"><i class='bx bx-x'></i></button>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <form action="/updateJobProcess" method="post" id="updateJob<?= $job->JOB_ID; ?>">
                                                    <input name="JOB_ID" type="hidden" value="<?php echo $job->JOB_ID; ?>" />
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="form-floating mb-3">
                                                                <input type="text" name="JOB_TITLE" class="form-control" id="floatingInput" value="<?= $job->JOB_TITLE; ?>">
                                                                <label for="floatingInput">Job Title</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="form-floating mb-3">
                                                                <input type="number" name="OPENING_COUNT" class="form-control" id="floatingInput" value="<?= $job->OPENING_COUNT; ?>">
                                                                <label for="floatingInput">OPENING (If Value bigger than 0,it will show Currently Hiring )</label>
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <div class="row">
                                                        <div class="col-6">
                                                            <div class="form-floating mb-3">
                                                                <input type="text" name="G_FORM_LINK_INT" class="form-control" id="floatingInput" value="<?= $job->G_FORM_LINK_INT; ?>">
                                                                <label for="floatingInput">Internship form link</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="form-floating mb-3">
                                                                <input type="text" name="G_FORM_LINK_JOB" class="form-control" id="floatingInput" value="<?= $job->G_FORM_LINK_JOB; ?>">
                                                                <label for="floatingInput">Job form link</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-lg-4">
                                                            <label for="floatingTextarea">SKILL</label>
                                                            <div class="form-floating">
                                                                <textarea class="form-control materialize-textarea" name="JOB_SKILL" id="floatingTextarea"><?= $job->JOB_SKILL; ?></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <label for="floatingTextarea">QUALIFICATION</label>
                                                            <div class="form-floating">
                                                                <textarea class="form-control materialize-textarea" name="JOB_QUAL" id="floatingTextarea"><?= $job->JOB_QUAL; ?></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <label for="floatingTextarea">Roles & Responsibilities</label>
                                                            <div class="form-floating">
                                                                <textarea class="form-control materialize-textarea" name="JOB_ROLES" id="floatingTextarea"><?= $job->JOB_ROLES; ?></textarea>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </form>


                                            </div>
                                            <div class="card-footer">
                                                <button type="submit" onclick="document.querySelector('#jobupd<?= $job->JOB_ID; ?>').close();" class="btn btn-success" form="updateJob<?= $job->JOB_ID; ?>">Update Job</button>
                                            </div>
                                        </div>

                                    </dialog>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.2/tinymce.min.js" referrerpolicy="no-referrer"></script>
<script src="/js/tinymce_init_script.js?v=<?= $cssversion ?>"></script>
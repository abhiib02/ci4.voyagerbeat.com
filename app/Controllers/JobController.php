<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Job;

class JobController extends BaseController
{
    public array $data;
    public Job $JobModel;
    public function __construct()
    {
        $this->JobModel = new Job();
    }
    public function index()
    {
        //
    }
    public function createJobProcess()
    {

        $data = [

            'JOB_TITLE'       => $this->request->getPost('JOB_TITLE'),
            'OPENING_COUNT'   => $this->request->getPost('OPENING_COUNT'),
            'G_FORM_LINK_INT' => $this->request->getPost('G_FORM_LINK_INT'),
            'G_FORM_LINK_JOB' => $this->request->getPost('G_FORM_LINK_JOB'),
            'JOB_SKILL'       => $this->request->getPost('JOB_SKILL'),
            'JOB_QUAL'        => $this->request->getPost('JOB_QUAL'),
            'JOB_ROLES'       => $this->request->getPost('JOB_ROLES'),
        ];

        $this->JobModel->addJob($data);
        $errors = $this->JobModel->errors();
        if ($errors) {
            return $this->RedirectWithtoast(json_encode($errors), 'danger', 'dashboard/jobs-list');
        }
        return $this->RedirectWithtoast('Job Created', 'success', 'dashboard/jobs-list');
    }
    public function updateJobProcess()
    {
        $JOB_ID = $this->request->getPost('JOB_ID');

        $data = [

            'JOB_TITLE'       => $this->request->getPost('JOB_TITLE'),
            'OPENING_COUNT'   => $this->request->getPost('OPENING_COUNT'),
            'G_FORM_LINK_INT' => $this->request->getPost('G_FORM_LINK_INT'),
            'G_FORM_LINK_JOB' => $this->request->getPost('G_FORM_LINK_JOB'),
            'JOB_SKILL'       => $this->request->getPost('JOB_SKILL'),
            'JOB_QUAL'        => $this->request->getPost('JOB_QUAL'),
            'JOB_ROLES'       => $this->request->getPost('JOB_ROLES'),
        ];

        $this->JobModel->updateJob($JOB_ID, $data);

        return $this->RedirectWithtoast('Job Updated', 'info', 'dashboard/jobs-list');
    }
    public function deleteJobProcess()
    {
        $jobID = $this->request->getPost('id');

        $this->JobModel->deleteJob($jobID);

        return $this->RedirectWithtoast('Job Deleted', 'danger', 'dashboard/jobs-list');
    }
}

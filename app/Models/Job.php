<?php

namespace App\Models;

use CodeIgniter\Model;

class Job extends Model
{
    // Table name is case-sensitive on Linux hosts, keep it exactly as in the DB
    protected $table            = 'jobs_table';
    protected $primaryKey       = 'JOB_ID';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'JOB_TITLE',
        'JOB_SKILL',
        'JOB_QUAL',
        'JOB_ROLES',
        'G_FORM_LINK_INT',
        'G_FORM_LINK_JOB',
        'OPENING_COUNT',
    ];

    // The table has no created_at / updated_at columns
    protected $useTimestamps = false;

    // Validation
    // All text columns are NOT NULL, so use '' (not null) for "empty" values.
    protected $validationRules = [
        'JOB_TITLE'       => 'required|min_length[3]|max_length[255]',
        'JOB_SKILL'       => 'permit_empty|string',
        'JOB_QUAL'        => 'permit_empty|string',
        'JOB_ROLES'       => 'permit_empty|string',
        'G_FORM_LINK_INT' => 'permit_empty|valid_url_strict',
        'G_FORM_LINK_JOB' => 'permit_empty|valid_url_strict',
        'OPENING_COUNT'   => 'required|is_natural',
    ];

    protected $validationMessages = [
        'JOB_TITLE' => [
            'required' => 'Job title is required.',
        ],
        'OPENING_COUNT' => [
            'is_natural' => 'Opening count must be 0 or a positive whole number.',
        ],
    ];

    protected $skipValidation = false;

    // Callbacks: NOT NULL text columns must never receive null
    protected $beforeInsert = ['defaultEmptyStrings'];
    protected $beforeUpdate = ['defaultEmptyStrings'];

    protected function defaultEmptyStrings(array $data): array
    {
        foreach (['JOB_SKILL', 'JOB_QUAL', 'JOB_ROLES', 'G_FORM_LINK_INT', 'G_FORM_LINK_JOB'] as $field) {
            if (array_key_exists($field, $data['data']) && $data['data'][$field] === null) {
                $data['data'][$field] = '';
            }
        }

        return $data;
    }
    public function addJob(array $data)
    {
        return $this->insert($data);
    }
    public function updateJob(int $id, array $data): bool
    {
        return $this->update($id, $data);
    }
    public function deleteJob(int $id)
    {
        return $this->delete($id);
    }
    // Custom queries

    /**
     * Jobs that currently have at least one opening.
     */
    public function getOpenJobs(): array
    {
        return $this->where('OPENING_COUNT >', 0)
            ->orderBy('JOB_ID', 'DESC')
            ->findAll();
    }

    /**
     * Every job, newest first (for the admin list).
     */
    public function getAllJobs(): array
    {
        return $this->orderBy('JOB_ID', 'DESC')->findAll();
    }

    /**
     * Single job by ID, or null if not found.
     */
    public function getJobByID(int $jobId): ?array
    {
        return $this->find($jobId);
    }

    /**
     * Search by title.
     */
    public function searchByTitle(string $keyword): array
    {
        return $this->like('JOB_TITLE', $keyword)->findAll();
    }
}

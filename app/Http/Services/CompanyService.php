<?php

namespace App\Services;

use App\Repositories\CompanyRepository;

class CompanyService
{
    protected $repository;

    public function __construct(CompanyRepository $repository)
    {
        $this->repository = $repository;
    }

    public function listCompanies(array $filters = [])
    {
        return $this->repository->all($filters);
    }

    public function createCompany(array $data)
    {
        return $this->repository->create($data);
    }

    public function updateCompany($id, array $data)
    {
        return $this->repository->update($id, $data);
    }

    public function deleteCompany($id)
    {
        return $this->repository->delete($id);
    }

    public function getCompany($id)
    {
        return $this->repository->find($id);
    }
}

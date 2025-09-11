<?php

namespace App\Http\Controllers;

use App\Services\CompanyService;
use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    protected $service;

    public function __construct(CompanyService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $companies = $this->service->listCompanies($request->only(['name', 'responsible_id']));
        return response()->json($companies);
    }

    public function store(StoreCompanyRequest $request)
    {
        $company = $this->service->createCompany($request->validated());
        return response()->json($company, 201);
    }

    public function show($id)
    {
        $company = $this->service->getCompany($id);
        return response()->json($company);
    }

    public function update(UpdateCompanyRequest $request, $id)
    {
        $company = $this->service->updateCompany($id, $request->validated());
        return response()->json($company);
    }

    public function destroy($id)
    {
        $this->service->deleteCompany($id);
        return response()->json(null, 204);
    }
}
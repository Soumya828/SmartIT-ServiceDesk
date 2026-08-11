<?php

namespace App\Services;

use App\Models\Company;

class TenantService
{
    private ?Company $company = null;

    public function setTenant(Company $company): self
    {
        $this->company = $company;

        return $this;
    }

    public function current(): ?Company
    {
        return $this->company;
    }

    public function tenantId(): ?int
    {
        return $this->company?->id;
    }
}

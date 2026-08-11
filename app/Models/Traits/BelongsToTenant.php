<?php

namespace App\Models\Traits;

use App\Services\TenantService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder) {
            $tenant = app(TenantService::class)->current();

            if ($tenant) {
                $builder->where($builder->getModel()->getTable() . '.' . $builder->getModel()->getTenantKey(), $tenant->id);
                return;
            }

            if (auth()->check() && auth()->user()->canBypassTenant()) {
                return;
            }

            $builder->whereNull($builder->getModel()->getTable() . '.' . $builder->getModel()->getTenantKey());
        });

        static::creating(function (Model $model) {
            $tenant = app(TenantService::class)->current();
            if ($tenant && empty($model->{$model->getTenantKey()})) {
                $model->{$model->getTenantKey()} = $tenant->id;
            }
        });
    }

    public function getTenantKey(): string
    {
        return property_exists($this, 'tenantKey') ? static::$tenantKey : 'company_id';
    }

    public function company()
    {
        return $this->belongsTo(Company::class, $this->getTenantKey());
    }
}

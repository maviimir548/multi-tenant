<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Support\Carbon;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;
use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;

class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase;
    use HasDomains;

    protected $casts = [
        'archived_at' => 'datetime',
    ];

    public function plan(): string
    {
        return (string) ($this->plan ?? 'free');
    }

    public function subscriptionStatus(): string
    {
        return (string) ($this->subscription_status ?? 'active');
    }

    public function isSubscriptionActive(): bool
    {
        return $this->subscriptionStatus() === 'active';
    }

    public function hasPaidPlan(): bool
    {
        return $this->plan() !== 'free';
    }

    public function isArchived(): bool
    {
        return $this->archived_at !== null;
    }
}

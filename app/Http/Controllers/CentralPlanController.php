<?php

namespace App\Http\Controllers;

use App\Models\CentralAuditLog;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class CentralPlanController extends Controller
{
    public function index(Request $request)
    {
        $plans = Plan::query()
            ->latest('id')
            ->get()
            ->map(function (Plan $plan) {
                return [
                    'id' => $plan->id,
                    'slug' => $plan->slug,
                    'name' => $plan->name,
                    'price_monthly' => $plan->price_monthly,
                    'is_active' => (bool) $plan->is_active,
                    'features' => $plan->features ?? [],
                    'created_at' => optional($plan->created_at)->toISOString(),
                ];
            });

        return Inertia::render('Central/Plans/Index', [
            'plans' => $plans,
        ]);
    }

    public function create(Request $request)
    {
        return Inertia::render('Central/Plans/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:64', 'regex:/^[a-z0-9_\-]+$/', Rule::unique('plans', 'slug')],
            'name' => ['required', 'string', 'max:255'],
            'price_monthly' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
            'features' => ['nullable', 'array'],
        ]);

        $plan = Plan::query()->create([
            'slug' => $validated['slug'],
            'name' => $validated['name'],
            'price_monthly' => $validated['price_monthly'] ?? null,
            'is_active' => $validated['is_active'],
            'features' => $validated['features'] ?? [],
        ]);

        CentralAuditLog::record($request, 'plan.create', [
            'plan_id' => $plan->id,
            'slug' => $plan->slug,
        ]);

        return redirect()->route('central.admin.plans.index')->with('success', 'Plan created.');
    }

    public function edit(Request $request, Plan $plan)
    {
        return Inertia::render('Central/Plans/Edit', [
            'plan' => [
                'id' => $plan->id,
                'slug' => $plan->slug,
                'name' => $plan->name,
                'price_monthly' => $plan->price_monthly,
                'is_active' => (bool) $plan->is_active,
                'features' => $plan->features ?? [],
            ],
        ]);
    }

    public function update(Request $request, Plan $plan)
    {
        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:64', 'regex:/^[a-z0-9_\-]+$/', Rule::unique('plans', 'slug')->ignore($plan->id)],
            'name' => ['required', 'string', 'max:255'],
            'price_monthly' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
            'features' => ['nullable', 'array'],
        ]);

        $plan->update([
            'slug' => $validated['slug'],
            'name' => $validated['name'],
            'price_monthly' => $validated['price_monthly'] ?? null,
            'is_active' => $validated['is_active'],
            'features' => $validated['features'] ?? [],
        ]);

        CentralAuditLog::record($request, 'plan.update', [
            'plan_id' => $plan->id,
            'slug' => $plan->slug,
        ]);

        return redirect()->route('central.admin.plans.index')->with('success', 'Plan updated.');
    }
}

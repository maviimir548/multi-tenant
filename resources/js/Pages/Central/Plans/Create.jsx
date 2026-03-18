import React, { useState } from 'react';
import CentralLayout from '../../Shared/CentralLayout';
import { Link, router, usePage } from '@inertiajs/react';

function parseFeatures(text) {
    if (!text) return {};
    try {
        return JSON.parse(text);
    } catch {
        return null;
    }
}

export default function PlansCreate() {
    const { props } = usePage();
    const errors = props?.errors || {};

    const [slug, setSlug] = useState('pro');
    const [name, setName] = useState('Pro');
    const [priceMonthly, setPriceMonthly] = useState('');
    const [isActive, setIsActive] = useState(true);
    const [featuresText, setFeaturesText] = useState(
        JSON.stringify({ google_sync: true, google_import: true, ai_replies: false }, null, 2)
    );
    const [featuresError, setFeaturesError] = useState(null);

    function submit(e) {
        e.preventDefault();

        const features = parseFeatures(featuresText);
        if (features === null) {
            setFeaturesError('Features must be valid JSON.');
            return;
        }
        setFeaturesError(null);

        router.post('/admin/plans', {
            slug,
            name,
            price_monthly: priceMonthly === '' ? null : Number(priceMonthly),
            is_active: isActive,
            features,
        });
    }

    return (
        <CentralLayout title="Create plan">
            <div className="mx-auto max-w-3xl space-y-6">
                <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div className="flex items-start justify-between gap-4">
                        <div>
                            <div className="text-xs font-semibold uppercase tracking-wide text-slate-500">Plans</div>
                            <h1 className="mt-2 text-2xl font-semibold tracking-tight">Create plan</h1>
                        </div>
                        <Link
                            href="/admin/plans"
                            className="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-50"
                        >
                            Back
                        </Link>
                    </div>

                    <form onSubmit={submit} className="mt-6 space-y-4">
                        <div>
                            <label className="text-sm font-medium text-slate-700">Slug</label>
                            <input
                                value={slug}
                                onChange={(e) => setSlug(e.target.value)}
                                className="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm"
                            />
                            {errors.slug ? <div className="mt-1 text-sm text-red-700">{errors.slug}</div> : null}
                        </div>

                        <div>
                            <label className="text-sm font-medium text-slate-700">Name</label>
                            <input
                                value={name}
                                onChange={(e) => setName(e.target.value)}
                                className="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm"
                            />
                            {errors.name ? <div className="mt-1 text-sm text-red-700">{errors.name}</div> : null}
                        </div>

                        <div>
                            <label className="text-sm font-medium text-slate-700">Price (monthly)</label>
                            <input
                                value={priceMonthly}
                                onChange={(e) => setPriceMonthly(e.target.value)}
                                type="number"
                                className="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm"
                            />
                            {errors.price_monthly ? (
                                <div className="mt-1 text-sm text-red-700">{errors.price_monthly}</div>
                            ) : null}
                        </div>

                        <div>
                            <label className="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                                <input
                                    type="checkbox"
                                    checked={isActive}
                                    onChange={(e) => setIsActive(e.target.checked)}
                                />
                                Active
                            </label>
                            {errors.is_active ? (
                                <div className="mt-1 text-sm text-red-700">{errors.is_active}</div>
                            ) : null}
                        </div>

                        <div>
                            <label className="text-sm font-medium text-slate-700">Features (JSON)</label>
                            <textarea
                                value={featuresText}
                                onChange={(e) => setFeaturesText(e.target.value)}
                                rows={8}
                                className="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 font-mono text-xs"
                            />
                            {featuresError ? <div className="mt-1 text-sm text-red-700">{featuresError}</div> : null}
                            {errors.features ? <div className="mt-1 text-sm text-red-700">{errors.features}</div> : null}
                        </div>

                        <div className="flex gap-2">
                            <button
                                type="submit"
                                className="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800"
                            >
                                Create
                            </button>
                            <Link
                                href="/admin/plans"
                                className="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-50"
                            >
                                Cancel
                            </Link>
                        </div>
                    </form>
                </div>
            </div>
        </CentralLayout>
    );
}

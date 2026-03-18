import React from 'react';
import CentralLayout from '../../Shared/CentralLayout';
import { Link, usePage } from '@inertiajs/react';

export default function PlansIndex({ plans }) {
    const { props } = usePage();

    return (
        <CentralLayout title="Plans">
            <div className="mx-auto max-w-4xl space-y-6">
                <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div className="flex items-start justify-between gap-4">
                        <div>
                            <h1 className="text-2xl font-semibold tracking-tight">Plans</h1>
                            <p className="mt-2 text-sm text-slate-600">Manage subscription plans and feature access.</p>
                        </div>
                        <Link
                            href="/admin/plans/create"
                            className="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800"
                        >
                            New Plan
                        </Link>
                    </div>

                    {props?.flash?.success ? (
                        <div className="mt-4 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                            {props.flash.success}
                        </div>
                    ) : null}
                </div>

                <div className="rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-sm">
                            <thead className="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-600">
                                <tr>
                                    <th className="px-5 py-3">Slug</th>
                                    <th className="px-5 py-3">Name</th>
                                    <th className="px-5 py-3">Price</th>
                                    <th className="px-5 py-3">Status</th>
                                    <th className="px-5 py-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                {plans.map((p) => (
                                    <tr key={p.id} className="border-t border-slate-200">
                                        <td className="px-5 py-4 font-mono text-xs text-slate-800">{p.slug}</td>
                                        <td className="px-5 py-4 text-slate-800">{p.name}</td>
                                        <td className="px-5 py-4 text-slate-700">
                                            {p.price_monthly != null ? `₹${p.price_monthly}/mo` : '—'}
                                        </td>
                                        <td className="px-5 py-4">
                                            {p.is_active ? (
                                                <span className="inline-flex items-center rounded-full bg-green-100 px-2 py-0.5 text-xs font-semibold text-green-800">
                                                    Active
                                                </span>
                                            ) : (
                                                <span className="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-700">
                                                    Inactive
                                                </span>
                                            )}
                                        </td>
                                        <td className="px-5 py-4">
                                            <Link
                                                href={`/admin/plans/${p.id}/edit`}
                                                className="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold hover:bg-slate-50"
                                            >
                                                Edit
                                            </Link>
                                        </td>
                                    </tr>
                                ))}

                                {!plans.length ? (
                                    <tr className="border-t border-slate-200">
                                        <td className="px-5 py-6 text-sm text-slate-500" colSpan={5}>
                                            No plans yet.
                                        </td>
                                    </tr>
                                ) : null}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </CentralLayout>
    );
}

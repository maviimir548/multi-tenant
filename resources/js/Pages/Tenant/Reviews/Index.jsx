import React from 'react';
import TenantLayout from '../../Shared/TenantLayout';
import { Link } from '@inertiajs/react';

function Badge({ tone, children }) {
    const map = {
        green: 'bg-green-50 text-green-700',
        amber: 'bg-amber-50 text-amber-700',
        gray: 'bg-slate-100 text-slate-700',
    };
    return (
        <span className={`inline-flex items-center rounded-full px-2 py-0.5 text-xs ${map[tone] ?? map.gray}`}>
            {children}
        </span>
    );
}

function Pagination({ links }) {
    if (!links || links.length <= 1) return null;

    return (
        <div className="mt-6 flex flex-wrap gap-2">
            {links.map((l, idx) => {
                const label = l.label
                    .replace('&laquo;', '«')
                    .replace('&raquo;', '»')
                    .replace(/<[^>]+>/g, '');

                const base =
                    'inline-flex items-center rounded-md border px-3 py-1.5 text-sm transition';

                if (!l.url) {
                    return (
                        <span
                            key={idx}
                            className={`${base} border-slate-200 bg-slate-50 text-slate-400`}
                            dangerouslySetInnerHTML={{ __html: label }}
                        />
                    );
                }

                return (
                    <Link
                        key={idx}
                        href={l.url}
                        className={`${base} ${
                            l.active
                                ? 'border-slate-300 bg-slate-900 text-white'
                                : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50'
                        }`}
                        dangerouslySetInnerHTML={{ __html: label }}
                    />
                );
            })}
        </div>
    );
}

export default function Index({ reviews }) {
    return (
        <TenantLayout title="Reviews">
            <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 className="text-2xl font-semibold tracking-tight">Reviews</h1>
                        <p className="mt-1 text-sm text-slate-600">Latest reviews for this tenant.</p>
                    </div>
                    <Link
                        href="/integrations"
                        className="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-50"
                    >
                        Integrations
                    </Link>
                </div>
            </div>

            <div className="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <table className="min-w-full text-sm">
                    <thead className="bg-slate-50 text-slate-600">
                        <tr>
                            <th className="px-4 py-3 text-left font-medium">Platform</th>
                            <th className="px-4 py-3 text-left font-medium">Location</th>
                            <th className="px-4 py-3 text-left font-medium">Rating</th>
                            <th className="px-4 py-3 text-left font-medium">Author</th>
                            <th className="px-4 py-3 text-left font-medium">Reviewed</th>
                            <th className="px-4 py-3 text-left font-medium">Status</th>
                            <th className="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-slate-100">
                        {reviews.data.map((r) => (
                            <tr key={r.id} className="hover:bg-slate-50/50">
                                <td className="px-4 py-3">{r.platform}</td>
                                <td className="px-4 py-3">{r.location?.name ?? '-'}</td>
                                <td className="px-4 py-3">{r.rating ?? '-'}</td>
                                <td className="px-4 py-3">{r.author_name ?? '-'}</td>
                                <td className="px-4 py-3">
                                    {r.reviewed_at ? new Date(r.reviewed_at).toLocaleString() : '-'}
                                </td>
                                <td className="px-4 py-3">
                                    {r.replied_at ? (
                                        <Badge tone="green">Replied</Badge>
                                    ) : (
                                        <Badge tone="amber">Unanswered</Badge>
                                    )}
                                </td>
                                <td className="px-4 py-3 text-right">
                                    <Link
                                        href={`/reviews/${r.id}`}
                                        className="inline-flex items-center rounded-md bg-slate-900 px-3 py-1.5 text-sm font-medium text-white hover:bg-slate-800"
                                    >
                                        Open
                                    </Link>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            <Pagination links={reviews.links} />
        </TenantLayout>
    );
}

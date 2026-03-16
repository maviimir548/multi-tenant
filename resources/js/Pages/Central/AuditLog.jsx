import React from 'react';
import CentralLayout from '../Shared/CentralLayout';
import { Link } from '@inertiajs/react';

export default function AuditLog({ logs }) {
    return (
        <CentralLayout title="Audit log">
            <div className="mx-auto max-w-6xl">
                <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div className="flex items-start justify-between gap-4">
                        <div>
                            <h1 className="text-2xl font-semibold tracking-tight">Audit log</h1>
                            <p className="mt-2 text-sm text-slate-600">Latest 200 actions.</p>
                        </div>
                        <Link
                            href="/admin"
                            className="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-50"
                        >
                            Back
                        </Link>
                    </div>
                </div>

                <div className="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-sm">
                            <thead className="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-600">
                                <tr>
                                    <th className="px-5 py-3">Time</th>
                                    <th className="px-5 py-3">Action</th>
                                    <th className="px-5 py-3">User</th>
                                    <th className="px-5 py-3">IP</th>
                                    <th className="px-5 py-3">Payload</th>
                                </tr>
                            </thead>
                            <tbody>
                                {logs.map((l) => (
                                    <tr key={l.id} className="border-t border-slate-200">
                                        <td className="px-5 py-4 font-mono text-xs text-slate-700">{l.created_at}</td>
                                        <td className="px-5 py-4 font-semibold text-slate-900">{l.action}</td>
                                        <td className="px-5 py-4 text-slate-700">{l.user_id || '—'}</td>
                                        <td className="px-5 py-4 font-mono text-xs text-slate-700">{l.ip_address || '—'}</td>
                                        <td className="px-5 py-4">
                                            <pre className="max-w-[520px] overflow-auto rounded-md bg-slate-50 p-3 text-xs text-slate-800">
                                                {JSON.stringify(l.payload || {}, null, 2)}
                                            </pre>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </CentralLayout>
    );
}

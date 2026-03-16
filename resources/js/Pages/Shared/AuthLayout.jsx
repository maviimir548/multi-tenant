import React from 'react';

export default function AuthLayout({ title, children }) {
    return (
        <div className="min-h-screen bg-slate-50 text-slate-900">
            <div className="mx-auto max-w-md px-6 py-14">
                <div className="mb-6">
                    <div className="text-sm font-semibold tracking-tight text-slate-900">ReviewPulse</div>
                    <div className="mt-1 text-sm text-slate-600">{title}</div>
                </div>

                {children}

                <div className="mt-8 text-xs text-slate-500">
                    Tip: in local dev, use <span className="font-mono">acme.127.0.0.1.nip.io</span> to open the tenant.
                </div>
            </div>
        </div>
    );
}

import React from 'react';
import { Link, usePage } from '@inertiajs/react';

export default function CentralLayout({ title, children }) {
    const { props } = usePage();
    const user = props?.auth?.user;
    const isAdmin = user?.role === 'admin';

    return (
        <div className="min-h-screen bg-slate-50 text-slate-900">
            <header className="border-b border-slate-200 bg-white">
                <div className="flex w-full items-center justify-between px-6 py-4">
                    <div className="font-semibold tracking-tight">ReviewPulse</div>
                    <div className="flex items-center gap-3 text-sm">
                        <span className="text-slate-600">Central</span>
                        {user ? (
                            <Link
                                href="/admin"
                                className="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-sm font-medium hover:bg-slate-50"
                            >
                                Dashboard
                            </Link>
                        ) : (
                            <Link
                                href="/admin/login"
                                className="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-sm font-medium hover:bg-slate-50"
                            >
                                Admin Login
                            </Link>
                        )}
                        {user && isAdmin ? (
                            <Link
                                href="/admin/users"
                                className="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-sm font-medium hover:bg-slate-50"
                            >
                                Users
                            </Link>
                        ) : null}
                        {user && isAdmin ? (
                            <Link
                                href="/admin/plans"
                                className="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-sm font-medium hover:bg-slate-50"
                            >
                                Plans
                            </Link>
                        ) : null}
                        {user && isAdmin ? (
                            <Link
                                href="/admin/billing/settings"
                                className="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-sm font-medium hover:bg-slate-50"
                            >
                                Billing
                            </Link>
                        ) : null}
                    </div>
                </div>
            </header>

            <main className="w-full px-6 py-10">
                {title ? <div className="sr-only">{title}</div> : null}
                {children}
            </main>

            <footer className="border-t border-slate-200 bg-white">
                <div className="w-full px-6 py-6 text-sm text-slate-600">
                    Multi-tenant review management foundation.
                </div>
            </footer>
        </div>
    );
}

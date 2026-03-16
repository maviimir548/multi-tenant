import React from 'react';
import { Link } from '@inertiajs/react';

export default function TenantLayout({ title, children }) {
    return (
        <div className="min-h-screen bg-slate-50 text-slate-900">
            <header className="bg-gradient-to-r from-slate-900 to-slate-800">
                <div className="mx-auto flex max-w-6xl items-center justify-between px-6 py-5">
                    <div className="flex items-center gap-6">
                        <Link href="/dashboard" className="font-semibold tracking-tight text-white">
                            ReviewPulse
                        </Link>
                        <nav className="flex items-center gap-2 text-sm">
                            <Link
                                href="/dashboard"
                                className="rounded-md px-3 py-1.5 text-slate-200 hover:bg-white/10 hover:text-white"
                            >
                                Dashboard
                            </Link>
                            <Link
                                href="/reviews"
                                className="rounded-md px-3 py-1.5 text-slate-200 hover:bg-white/10 hover:text-white"
                            >
                                Reviews
                            </Link>
                            <Link
                                href="/integrations"
                                className="rounded-md px-3 py-1.5 text-slate-200 hover:bg-white/10 hover:text-white"
                            >
                                Integrations
                            </Link>
                            <Link
                                href="/integrations/settings"
                                className="rounded-md px-3 py-1.5 text-slate-200 hover:bg-white/10 hover:text-white"
                            >
                                Keys
                            </Link>
                        </nav>
                    </div>

                    <div className="text-sm">
                        <Link
                            href="/logout"
                            method="post"
                            as="button"
                            className="rounded-md bg-white/10 px-3 py-1.5 text-white hover:bg-white/15"
                        >
                            Logout
                        </Link>
                    </div>
                </div>
            </header>

            <main className="mx-auto max-w-6xl px-6 py-8">
                {title ? <div className="sr-only">{title}</div> : null}
                {children}
            </main>
        </div>
    );
}

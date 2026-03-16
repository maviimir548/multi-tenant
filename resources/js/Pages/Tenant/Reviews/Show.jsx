import React from 'react';
import TenantLayout from '../../Shared/TenantLayout';
import { Link, useForm } from '@inertiajs/react';

function StatusPill({ repliedAt }) {
    if (repliedAt) {
        return (
            <span className="inline-flex items-center rounded-full bg-green-50 px-2 py-0.5 text-xs text-green-700">
                Replied
            </span>
        );
    }
    return (
        <span className="inline-flex items-center rounded-full bg-amber-50 px-2 py-0.5 text-xs text-amber-700">
            Unanswered
        </span>
    );
}

export default function Show({ review }) {
    const form = useForm({ tone: '' });

    function submit(e) {
        e.preventDefault();
        form.post(`/reviews/${review.id}/reply-suggestion`);
    }

    return (
        <TenantLayout title={`Review #${review.id}`}>
            <div className="flex items-start justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-semibold tracking-tight">Review #{review.id}</h1>
                    <div className="mt-1 text-sm text-slate-600">
                        <span className="font-medium">{review.platform}</span>
                        {review.location?.name ? (
                            <>
                                <span className="mx-1">·</span>
                                <span>{review.location.name}</span>
                            </>
                        ) : null}
                    </div>
                </div>
                <Link
                    href="/reviews"
                    className="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-50"
                >
                    Back
                </Link>
            </div>

            <div className="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div className="space-y-6 lg:col-span-2">
                    <div className="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div className="flex items-center justify-between">
                            <div className="text-sm text-slate-600">Customer review</div>
                            <div className="text-sm">{review.rating ? <span className="font-medium">{review.rating}/5</span> : null}</div>
                        </div>

                        <div className="mt-3">
                            <div className="text-sm text-slate-600">Author</div>
                            <div className="mt-1">{review.author_name ?? '-'}</div>
                        </div>

                        <div className="mt-4">
                            <div className="text-sm text-slate-600">Content</div>
                            <div className="mt-1 whitespace-pre-wrap">{review.content ?? '(No content)'}</div>
                        </div>
                    </div>

                    <div className="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <div className="text-sm text-slate-600">Replies</div>
                                <div className="mt-1 text-xs text-slate-500">
                                    Draft replies are saved in your tenant DB.
                                </div>
                            </div>

                            <form onSubmit={submit} className="flex items-center gap-2">
                                <input
                                    value={form.data.tone}
                                    onChange={(e) => form.setData('tone', e.target.value)}
                                    className="rounded-md border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-slate-400 focus:ring-2 focus:ring-slate-200"
                                    placeholder="Tone (optional)"
                                />
                                <button
                                    type="submit"
                                    disabled={form.processing}
                                    className="rounded-md bg-slate-900 px-3 py-2 text-sm font-semibold text-white hover:bg-slate-800 disabled:opacity-60"
                                >
                                    Generate AI Reply
                                </button>
                            </form>
                        </div>

                        <div className="mt-4 space-y-3">
                            {review.replies?.length ? (
                                review.replies.map((reply) => (
                                    <div key={reply.id} className="rounded-lg border border-slate-200 p-4">
                                        <div className="flex items-center justify-between">
                                            <div className="text-xs text-slate-500">
                                                Status: <span className="font-medium">{reply.status}</span>
                                            </div>
                                            <div className="text-xs text-slate-500">
                                                {reply.created_at ? new Date(reply.created_at).toLocaleString() : ''}
                                            </div>
                                        </div>
                                        <div className="mt-2 whitespace-pre-wrap">{reply.body}</div>
                                    </div>
                                ))
                            ) : (
                                <div className="text-sm text-slate-600">No replies yet.</div>
                            )}
                        </div>
                    </div>
                </div>

                <div className="space-y-6">
                    <div className="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div className="text-sm text-slate-600">Reply status</div>
                        <div className="mt-2">
                            <StatusPill repliedAt={review.replied_at} />
                            {review.replied_at ? (
                                <div className="mt-2 text-xs text-slate-500">
                                    {new Date(review.replied_at).toLocaleString()}
                                </div>
                            ) : null}
                        </div>
                    </div>
                </div>
            </div>
        </TenantLayout>
    );
}

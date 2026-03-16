import React from 'react';

export default function ErrorBox({ errors }) {
    const items = errors ? Object.values(errors).filter(Boolean) : [];
    if (!items.length) return null;

    return (
        <div className="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <div className="font-medium">Please fix the following:</div>
            <ul className="mt-2 list-disc pl-5">
                {items.map((e, idx) => (
                    <li key={idx}>{e}</li>
                ))}
            </ul>
        </div>
    );
}

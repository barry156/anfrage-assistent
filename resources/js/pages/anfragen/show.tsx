import { Head } from '@inertiajs/react';
import AnfrageController from '@/actions/App/Http/Controllers/AnfrageController';
import Heading from '@/components/heading';
import { StatusBadge } from '@/components/status-badge';
import { formatDate } from '@/lib/format';
import type { Anfrage } from '@/types';

export default function AnfrageShow({ anfrage }: { anfrage: Anfrage }) {
    return (
        <>
            <Head title={anfrage.customer_name} />
            <div className="flex flex-col gap-6 p-4 md:p-6">
                <div className="flex flex-wrap items-start justify-between gap-4">
                    <Heading
                        title={anfrage.customer_name}
                        description={`Eingegangen am ${formatDate(anfrage.created_at)}${anfrage.customer_email ? ` · ${anfrage.customer_email}` : ''}`}
                    />
                    <StatusBadge status={anfrage.status} />
                </div>

                <section className="rounded-xl border p-4">
                    <h2 className="mb-2 text-sm font-medium text-muted-foreground">
                        Originalanfrage
                    </h2>
                    <p className="text-sm leading-relaxed whitespace-pre-wrap">
                        {anfrage.message}
                    </p>
                </section>
            </div>
        </>
    );
}

AnfrageShow.layout = {
    breadcrumbs: [{ title: 'Anfragen', href: AnfrageController.index() }],
};

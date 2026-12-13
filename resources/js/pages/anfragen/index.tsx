import { Head, Link } from '@inertiajs/react';
import { Plus } from 'lucide-react';
import AnfrageController from '@/actions/App/Http/Controllers/AnfrageController';
import Heading from '@/components/heading';
import { StatusBadge } from '@/components/status-badge';
import { Button } from '@/components/ui/button';
import { formatDate } from '@/lib/format';
import type { AnfrageListItem } from '@/types';

export default function AnfragenIndex({
    anfragen,
}: {
    anfragen: AnfrageListItem[];
}) {
    return (
        <>
            <Head title="Anfragen" />
            <div className="flex flex-col gap-6 p-4 md:p-6">
                <div className="flex flex-wrap items-start justify-between gap-4">
                    <Heading
                        title="Anfragen"
                        description="Kundenanfragen erfassen, per KI strukturieren und als Brief freigeben."
                    />
                    <Button asChild>
                        <Link href={AnfrageController.create()}>
                            <Plus /> Neue Anfrage
                        </Link>
                    </Button>
                </div>

                {anfragen.length === 0 ? (
                    <div className="rounded-xl border border-dashed p-10 text-center text-muted-foreground">
                        Noch keine Anfragen. Lege die erste an und lass dir
                        einen Brief erstellen.
                    </div>
                ) : (
                    <ul className="divide-y rounded-xl border">
                        {anfragen.map((anfrage) => (
                            <li key={anfrage.id}>
                                <Link
                                    href={AnfrageController.show(anfrage.id)}
                                    className="flex items-center justify-between gap-4 px-4 py-3 hover:bg-muted/50"
                                >
                                    <span className="font-medium">
                                        {anfrage.customer_name}
                                    </span>
                                    <span className="flex items-center gap-3 text-sm text-muted-foreground">
                                        {formatDate(anfrage.created_at)}
                                        <StatusBadge status={anfrage.status} />
                                    </span>
                                </Link>
                            </li>
                        ))}
                    </ul>
                )}
            </div>
        </>
    );
}

AnfragenIndex.layout = {
    breadcrumbs: [{ title: 'Anfragen', href: AnfrageController.index() }],
};

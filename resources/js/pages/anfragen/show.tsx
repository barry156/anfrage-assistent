import { Form, Head } from '@inertiajs/react';
import { Sparkles } from 'lucide-react';
import AnfrageController from '@/actions/App/Http/Controllers/AnfrageController';
import { BriefView } from '@/components/brief-view';
import Heading from '@/components/heading';
import { StatusBadge } from '@/components/status-badge';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { formatDate } from '@/lib/format';
import type { Anfrage, Brief } from '@/types';

export default function AnfrageShow({
    anfrage,
    brief,
}: {
    anfrage: Anfrage;
    brief: Brief | null;
}) {
    const locked = anfrage.status === 'freigegeben';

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

                <div className="grid gap-6 lg:grid-cols-2">
                    <section className="rounded-xl border p-4">
                        <h2 className="mb-2 text-sm font-medium text-muted-foreground">
                            Originalanfrage
                        </h2>
                        <p className="text-sm leading-relaxed whitespace-pre-wrap">
                            {anfrage.message}
                        </p>
                    </section>

                    <section className="rounded-xl border p-4">
                        <div className="mb-4 flex flex-wrap items-center justify-between gap-2">
                            <h2 className="font-medium">Brief</h2>
                            {!locked && (
                                <Form
                                    {...AnfrageController.analyse.form(
                                        anfrage.id,
                                    )}
                                    options={{ preserveScroll: true }}
                                >
                                    {({ processing }) => (
                                        <Button
                                            size="sm"
                                            variant={
                                                brief ? 'outline' : 'default'
                                            }
                                            disabled={processing}
                                            data-test="analyse-button"
                                        >
                                            {processing ? (
                                                <Spinner />
                                            ) : (
                                                <Sparkles />
                                            )}
                                            {brief
                                                ? 'Neu analysieren'
                                                : 'Brief erstellen'}
                                        </Button>
                                    )}
                                </Form>
                            )}
                        </div>

                        {brief ? (
                            <BriefView brief={brief} />
                        ) : (
                            <p className="text-sm text-muted-foreground">
                                Noch kein Brief. Die KI strukturiert die Anfrage
                                in Ziele, Features, offene Fragen, Risiken und
                                eine Aufwandsspanne – du prüfst und gibst frei.
                            </p>
                        )}
                    </section>
                </div>
            </div>
        </>
    );
}

AnfrageShow.layout = {
    breadcrumbs: [{ title: 'Anfragen', href: AnfrageController.index() }],
};

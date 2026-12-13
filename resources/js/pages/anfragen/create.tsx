import { Form, Head } from '@inertiajs/react';
import AnfrageController from '@/actions/App/Http/Controllers/AnfrageController';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

export default function AnfrageCreate() {
    return (
        <>
            <Head title="Neue Anfrage" />
            <div className="max-w-3xl space-y-6 p-4 md:p-6">
                <Heading
                    title="Neue Anfrage"
                    description="Füge die Anfrage so ein, wie der Kunde sie geschrieben hat – E-Mail, Notiz oder Gesprächsprotokoll."
                />

                <Form
                    {...AnfrageController.store.form()}
                    className="space-y-6 rounded-xl border bg-card p-6 shadow-sm"
                >
                    {({ processing, errors }) => (
                        <>
                            <div className="grid gap-4 sm:grid-cols-2">
                                <div className="grid gap-2">
                                    <Label htmlFor="customer_name">Kunde</Label>
                                    <Input
                                        id="customer_name"
                                        name="customer_name"
                                        required
                                        maxLength={120}
                                        placeholder="z. B. Bäckerei Schmitt"
                                    />
                                    <InputError
                                        message={errors.customer_name}
                                    />
                                </div>
                                <div className="grid gap-2">
                                    <Label htmlFor="customer_email">
                                        E-Mail (optional)
                                    </Label>
                                    <Input
                                        id="customer_email"
                                        name="customer_email"
                                        type="email"
                                        placeholder="kontakt@kunde.de"
                                    />
                                    <InputError
                                        message={errors.customer_email}
                                    />
                                </div>
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="message">Anfrage</Label>
                                <textarea
                                    id="message"
                                    name="message"
                                    required
                                    rows={12}
                                    maxLength={10000}
                                    className="min-h-40 w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                                    placeholder="Hallo, wir möchten …"
                                />
                                <InputError message={errors.message} />
                            </div>

                            <Button
                                disabled={processing}
                                data-test="save-anfrage"
                            >
                                Anfrage speichern
                            </Button>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}

AnfrageCreate.layout = {
    breadcrumbs: [
        { title: 'Anfragen', href: AnfrageController.index() },
        { title: 'Neu', href: AnfrageController.create() },
    ],
};

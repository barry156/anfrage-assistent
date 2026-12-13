import { Head, Link, usePage } from '@inertiajs/react';
import { CheckCircle2, FileDown, Inbox, Sparkles } from 'lucide-react';
import AppLogoIcon from '@/components/app-logo-icon';
import { Button } from '@/components/ui/button';
import { dashboard, login, register } from '@/routes';

const steps = [
    {
        icon: Inbox,
        title: 'Anfrage erfassen',
        text: 'Freitext aus E-Mail oder Telefonnotiz einfügen.',
    },
    {
        icon: Sparkles,
        title: 'Brief erstellen',
        text: 'Die KI strukturiert Ziele, Features, Rückfragen und Risiken.',
    },
    {
        icon: CheckCircle2,
        title: 'Prüfen und freigeben',
        text: 'Du korrigierst den Entwurf – erst die Freigabe macht ihn verbindlich.',
    },
    {
        icon: FileDown,
        title: 'Exportieren',
        text: 'Als Markdown für Angebot oder Ticket-System.',
    },
];

export default function Welcome() {
    const { auth, name } = usePage().props;

    return (
        <>
            <Head title="Willkommen" />
            <div className="min-h-screen bg-gradient-to-br from-indigo-50 via-background to-violet-100 dark:from-indigo-950/60 dark:via-background dark:to-violet-950/40">
                <header className="mx-auto flex max-w-5xl items-center justify-between p-6">
                    <div className="flex items-center gap-2 font-semibold">
                        <AppLogoIcon className="size-8" />
                        {name}
                    </div>
                    <nav className="flex items-center gap-2">
                        {auth.user ? (
                            <Button asChild>
                                <Link href={dashboard()}>Zu den Anfragen</Link>
                            </Button>
                        ) : (
                            <>
                                <Button asChild variant="ghost">
                                    <Link href={login()}>Anmelden</Link>
                                </Button>
                                <Button asChild>
                                    <Link href={register()}>Registrieren</Link>
                                </Button>
                            </>
                        )}
                    </nav>
                </header>

                <main className="mx-auto max-w-5xl px-6 pt-10 pb-20 lg:pt-20">
                    <div className="max-w-2xl">
                        <span className="inline-flex items-center gap-1.5 rounded-full border border-indigo-200 bg-white/70 px-3 py-1 text-xs font-medium text-indigo-700 dark:border-indigo-800 dark:bg-indigo-950/60 dark:text-indigo-300">
                            <Sparkles className="size-3.5" /> KI-Entwurf,
                            menschliche Freigabe
                        </span>
                        <h1 className="mt-5 text-4xl font-bold tracking-tight lg:text-5xl">
                            Aus Kundenanfragen werden{' '}
                            <span className="bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent dark:from-indigo-400 dark:to-violet-400">
                                klare Projekt-Briefs
                            </span>
                        </h1>
                        <p className="mt-5 text-lg text-muted-foreground">
                            Der Anfrage-Assistent liest die Anfrage, schlägt
                            Ziele, priorisierte Features und Aufwand vor – und
                            vor allem die Fragen, die vor dem Angebot noch
                            geklärt werden müssen.
                        </p>
                        <div className="mt-8 flex flex-wrap gap-3">
                            <Button asChild size="lg">
                                <Link href={auth.user ? dashboard() : login()}>
                                    {auth.user
                                        ? 'Zu den Anfragen'
                                        : 'Jetzt anmelden'}
                                </Link>
                            </Button>
                        </div>
                    </div>

                    <ol className="mt-16 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        {steps.map((step, index) => (
                            <li
                                key={step.title}
                                className="rounded-xl border bg-card/80 p-5 shadow-sm backdrop-blur"
                            >
                                <div className="flex items-center gap-3">
                                    <span className="flex size-9 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-500 to-violet-500 text-white">
                                        <step.icon className="size-5" />
                                    </span>
                                    <span className="text-xs font-medium text-muted-foreground">
                                        Schritt {index + 1}
                                    </span>
                                </div>
                                <h2 className="mt-4 font-semibold">
                                    {step.title}
                                </h2>
                                <p className="mt-1 text-sm text-muted-foreground">
                                    {step.text}
                                </p>
                            </li>
                        ))}
                    </ol>
                </main>
            </div>
        </>
    );
}

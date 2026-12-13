import { Badge } from '@/components/ui/badge';
import { cn } from '@/lib/utils';
import type { Brief, Priority } from '@/types';

export const priorityLabels: Record<Priority, string> = {
    must: 'Muss',
    should: 'Soll',
    could: 'Kann',
};

const priorityColors: Record<Priority, string> = {
    must: 'border-transparent bg-indigo-600 text-white dark:bg-indigo-500',
    should: 'border-violet-200 bg-violet-50 text-violet-700 dark:border-violet-800 dark:bg-violet-950 dark:text-violet-300',
    could: 'border-slate-200 bg-slate-50 text-slate-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300',
};

function List({ title, items }: { title: string; items: string[] }) {
    return (
        <div>
            <h3 className="mb-1 text-sm font-medium text-muted-foreground">
                {title}
            </h3>
            {items.length === 0 ? (
                <p className="text-sm text-muted-foreground">–</p>
            ) : (
                <ul className="list-disc space-y-1 pl-5 text-sm">
                    {items.map((item, index) => (
                        <li key={index}>{item}</li>
                    ))}
                </ul>
            )}
        </div>
    );
}

export function BriefView({ brief }: { brief: Brief }) {
    return (
        <div className="space-y-5" data-test="brief">
            <p className="text-sm leading-relaxed">{brief.summary}</p>

            <List title="Ziele" items={brief.goals} />

            <div>
                <h3 className="mb-1 text-sm font-medium text-muted-foreground">
                    Features
                </h3>
                <ul className="space-y-1 text-sm">
                    {brief.features.map((feature, index) => (
                        <li key={index} className="flex items-start gap-2">
                            <Badge
                                variant="outline"
                                className={cn(
                                    'w-12 shrink-0 justify-center',
                                    priorityColors[feature.priority],
                                )}
                            >
                                {priorityLabels[feature.priority]}
                            </Badge>
                            <span>{feature.title}</span>
                        </li>
                    ))}
                </ul>
            </div>

            <List
                title="Offene Fragen an den Kunden"
                items={brief.open_questions}
            />
            <List title="Risiken" items={brief.risks} />

            <div className="flex flex-wrap items-baseline justify-between gap-2 border-t pt-3 text-sm">
                <span>
                    <span className="text-muted-foreground">Aufwand: </span>
                    <strong>
                        {brief.effort_min_days}–{brief.effort_max_days}{' '}
                        Personentage
                    </strong>
                </span>
                <span className="text-xs text-muted-foreground">
                    Erstellt mit: {brief.generator}
                </span>
            </div>
        </div>
    );
}

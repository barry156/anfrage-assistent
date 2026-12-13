import { Badge } from '@/components/ui/badge';
import { cn } from '@/lib/utils';
import type { AnfrageStatus } from '@/types';

const labels: Record<AnfrageStatus, string> = {
    neu: 'Neu',
    analysiert: 'Analysiert',
    freigegeben: 'Freigegeben',
};

const colors: Record<AnfrageStatus, string> = {
    neu: 'border-sky-200 bg-sky-50 text-sky-700 dark:border-sky-800 dark:bg-sky-950 dark:text-sky-300',
    analysiert:
        'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-800 dark:bg-amber-950 dark:text-amber-300',
    freigegeben:
        'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-800 dark:bg-emerald-950 dark:text-emerald-300',
};

const dots: Record<AnfrageStatus, string> = {
    neu: 'bg-sky-500',
    analysiert: 'bg-amber-500',
    freigegeben: 'bg-emerald-500',
};

export function StatusBadge({ status }: { status: AnfrageStatus }) {
    return (
        <Badge
            variant="outline"
            className={cn('gap-1.5', colors[status])}
            data-test="status-badge"
        >
            <span className={cn('size-1.5 rounded-full', dots[status])} />
            {labels[status]}
        </Badge>
    );
}

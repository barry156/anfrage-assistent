import { Badge } from '@/components/ui/badge';
import type { AnfrageStatus } from '@/types';

const labels: Record<AnfrageStatus, string> = {
    neu: 'Neu',
    analysiert: 'Analysiert',
    freigegeben: 'Freigegeben',
};

const variants: Record<AnfrageStatus, 'outline' | 'secondary' | 'default'> = {
    neu: 'outline',
    analysiert: 'secondary',
    freigegeben: 'default',
};

export function StatusBadge({ status }: { status: AnfrageStatus }) {
    return (
        <Badge variant={variants[status]} data-test="status-badge">
            {labels[status]}
        </Badge>
    );
}

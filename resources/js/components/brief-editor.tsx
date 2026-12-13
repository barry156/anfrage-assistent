import { useForm } from '@inertiajs/react';
import { Plus, Trash2 } from 'lucide-react';
import AnfrageController from '@/actions/App/Http/Controllers/AnfrageController';
import { priorityLabels } from '@/components/brief-view';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { Brief, Feature, Priority } from '@/types';

type BriefForm = Omit<Brief, 'generator' | 'updated_at'>;
type ListField = 'goals' | 'open_questions' | 'risks';

const priorities: Priority[] = ['must', 'should', 'could'];

export function BriefEditor({
    anfrageId,
    brief,
    onDone,
}: {
    anfrageId: number;
    brief: Brief;
    onDone: () => void;
}) {
    const form = useForm<BriefForm>({
        summary: brief.summary,
        goals: brief.goals,
        features: brief.features,
        open_questions: brief.open_questions,
        risks: brief.risks,
        effort_min_days: brief.effort_min_days,
        effort_max_days: brief.effort_max_days,
    });
    const errors = form.errors as Record<string, string | undefined>;

    const setListItem = (field: ListField, index: number, value: string) =>
        form.setData(
            field,
            form.data[field].map((item, i) => (i === index ? value : item)),
        );

    const setFeature = (index: number, patch: Partial<Feature>) =>
        form.setData(
            'features',
            form.data.features.map((feature, i) =>
                i === index ? { ...feature, ...patch } : feature,
            ),
        );

    const submit = (event: React.FormEvent) => {
        event.preventDefault();
        form.submit(AnfrageController.updateBrief(anfrageId), {
            preserveScroll: true,
            onSuccess: onDone,
        });
    };

    const list = (field: ListField, label: string) => (
        <fieldset className="grid gap-2">
            <legend className="mb-1 text-sm font-medium">{label}</legend>
            {form.data[field].map((item, index) => (
                <div key={index} className="flex gap-2">
                    <Input
                        aria-label={`${label} ${index + 1}`}
                        value={item}
                        onChange={(e) =>
                            setListItem(field, index, e.target.value)
                        }
                    />
                    <Button
                        type="button"
                        variant="ghost"
                        size="icon"
                        aria-label="Entfernen"
                        onClick={() =>
                            form.setData(
                                field,
                                form.data[field].filter((_, i) => i !== index),
                            )
                        }
                    >
                        <Trash2 />
                    </Button>
                </div>
            ))}
            <Button
                type="button"
                variant="outline"
                size="sm"
                className="w-fit"
                onClick={() => form.setData(field, [...form.data[field], ''])}
            >
                <Plus /> Hinzufügen
            </Button>
            <InputError message={errors[field]} />
        </fieldset>
    );

    return (
        <form onSubmit={submit} className="space-y-5" data-test="brief-editor">
            <div className="grid gap-2">
                <Label htmlFor="summary">Zusammenfassung</Label>
                <textarea
                    id="summary"
                    rows={4}
                    value={form.data.summary}
                    onChange={(e) => form.setData('summary', e.target.value)}
                    className="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                />
                <InputError message={errors.summary} />
            </div>

            {list('goals', 'Ziele')}

            <fieldset className="grid gap-2">
                <legend className="mb-1 text-sm font-medium">Features</legend>
                {form.data.features.map((feature, index) => (
                    <div key={index} className="flex gap-2">
                        <select
                            aria-label={`Priorität ${index + 1}`}
                            value={feature.priority}
                            onChange={(e) =>
                                setFeature(index, {
                                    priority: e.target.value as Priority,
                                })
                            }
                            className="rounded-md border border-input bg-transparent px-2 text-sm"
                        >
                            {priorities.map((priority) => (
                                <option key={priority} value={priority}>
                                    {priorityLabels[priority]}
                                </option>
                            ))}
                        </select>
                        <Input
                            aria-label={`Feature ${index + 1}`}
                            value={feature.title}
                            onChange={(e) =>
                                setFeature(index, { title: e.target.value })
                            }
                        />
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon"
                            aria-label="Entfernen"
                            onClick={() =>
                                form.setData(
                                    'features',
                                    form.data.features.filter(
                                        (_, i) => i !== index,
                                    ),
                                )
                            }
                        >
                            <Trash2 />
                        </Button>
                    </div>
                ))}
                <Button
                    type="button"
                    variant="outline"
                    size="sm"
                    className="w-fit"
                    onClick={() =>
                        form.setData('features', [
                            ...form.data.features,
                            { title: '', priority: 'should' },
                        ])
                    }
                >
                    <Plus /> Feature hinzufügen
                </Button>
                <InputError message={errors.features} />
            </fieldset>

            {list('open_questions', 'Offene Fragen an den Kunden')}
            {list('risks', 'Risiken')}

            <div className="grid grid-cols-2 gap-4">
                <div className="grid gap-2">
                    <Label htmlFor="effort_min_days">Aufwand min. (PT)</Label>
                    <Input
                        id="effort_min_days"
                        type="number"
                        min={1}
                        value={form.data.effort_min_days}
                        onChange={(e) =>
                            form.setData(
                                'effort_min_days',
                                Number(e.target.value),
                            )
                        }
                    />
                    <InputError message={errors.effort_min_days} />
                </div>
                <div className="grid gap-2">
                    <Label htmlFor="effort_max_days">Aufwand max. (PT)</Label>
                    <Input
                        id="effort_max_days"
                        type="number"
                        min={1}
                        value={form.data.effort_max_days}
                        onChange={(e) =>
                            form.setData(
                                'effort_max_days',
                                Number(e.target.value),
                            )
                        }
                    />
                    <InputError message={errors.effort_max_days} />
                </div>
            </div>

            {Object.keys(errors).some((key) => key.includes('.')) && (
                <p className="text-sm text-red-600">
                    Einzelne Einträge sind leer oder zu lang.
                </p>
            )}

            <div className="flex gap-2">
                <Button disabled={form.processing} data-test="save-brief">
                    Speichern
                </Button>
                <Button type="button" variant="ghost" onClick={onDone}>
                    Abbrechen
                </Button>
            </div>
        </form>
    );
}

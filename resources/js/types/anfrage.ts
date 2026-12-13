export type AnfrageStatus = 'neu' | 'analysiert' | 'freigegeben';

export type AnfrageListItem = {
    id: number;
    customer_name: string;
    status: AnfrageStatus;
    created_at: string;
};

export type Anfrage = AnfrageListItem & {
    customer_email: string | null;
    message: string;
};

export type Priority = 'must' | 'should' | 'could';

export type Feature = { title: string; priority: Priority };

export type Brief = {
    summary: string;
    goals: string[];
    features: Feature[];
    open_questions: string[];
    risks: string[];
    effort_min_days: number;
    effort_max_days: number;
    generator: string;
    updated_at: string;
};

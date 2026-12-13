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

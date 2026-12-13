<?php

// Nur die Regeln, die diese Anwendung verwendet; alles andere fällt auf Englisch zurück.
return [
    'array' => ':attribute muss eine Liste sein.',
    'email' => ':attribute muss eine gültige E-Mail-Adresse sein.',
    'gte' => [
        'numeric' => ':attribute muss größer oder gleich :value sein.',
    ],
    'in' => 'Der gewählte Wert für :attribute ist ungültig.',
    'integer' => ':attribute muss eine ganze Zahl sein.',
    'max' => [
        'array' => ':attribute darf höchstens :max Einträge haben.',
        'numeric' => ':attribute darf höchstens :max sein.',
        'string' => ':attribute darf höchstens :max Zeichen lang sein.',
    ],
    'min' => [
        'array' => ':attribute braucht mindestens :min Eintrag.',
        'numeric' => ':attribute muss mindestens :min sein.',
        'string' => ':attribute muss mindestens :min Zeichen lang sein.',
    ],
    'present' => ':attribute muss vorhanden sein.',
    'required' => ':attribute ist ein Pflichtfeld.',
    'string' => ':attribute muss ein Text sein.',
];

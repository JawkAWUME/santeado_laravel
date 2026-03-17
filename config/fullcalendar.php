<?php

return [
    /*
    |--------------------------------------------------------------------------
    | FullCalendar Options
    |--------------------------------------------------------------------------
    |
    | Configuration options for FullCalendar
    |
    */
    
    'options' => [
        'locale' => 'fr',
        'firstDay' => 1, // Lundi
        'businessHours' => [
            'daysOfWeek' => [1, 2, 3, 4, 5], // Lundi à Vendredi
            'startTime' => '08:00',
            'endTime' => '18:00',
        ],
        'slotDuration' => '00:30:00',
        'slotLabelInterval' => '01:00:00',
        'slotMinTime' => '08:00:00',
        'slotMaxTime' => '20:00:00',
        'allDaySlot' => false,
        'displayEventTime' => true,
        'displayEventEnd' => true,
    ],
    
    'event_colors' => [
        'EN_ATTENTE' => ['background' => '#f59e0b', 'border' => '#d97706'],
        'CONFIRMÉ' => ['background' => '#10b981', 'border' => '#059669'],
        'ANNULÉ' => ['background' => '#6b7280', 'border' => '#4b5563'],
        'RÉALISÉ' => ['background' => '#3b82f6', 'border' => '#2563eb'],
    ],
];
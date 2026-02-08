<?php

return [
    // Tempo médio para resolver um vencimento (em minutos)
    'deadline_minutes' => env('METRICS_DEADLINE_MINUTES', 20),

    // Custo/hora estimado do time (R$)
    'hourly_rate' => env('METRICS_HOURLY_RATE', 80),

    // Custo médio por atraso evitado (R$)
    'late_fee_per_deadline' => env('METRICS_LATE_FEE', 150),
];

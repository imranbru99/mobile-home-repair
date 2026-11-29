<?php

return [
    'brand_name' => env('APP_NAME', 'SME Platform'),
    'industry' => env('BUSINESS_INDUSTRY', 'general_services'),
    'job_label' => env('BUSINESS_JOB_LABEL', 'Job'),
    'service_area' => env('BUSINESS_SERVICE_AREA', 'Local metro area'),
    'modules' => [
        'leads' => true,
        'estimates' => true,
        'work_orders' => true,
        'vendors' => true,
        'purchase_orders' => true,
        'expenses' => true,
        'employees' => true,
        'contracts' => true,
        'assets' => true,
        'time_entries' => true,
        'ai' => true,
    ],
];

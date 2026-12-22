<?php
return [
    'app_name' => 'AAVSO Observer',
    'app_version' => '1.0.0',
    'site_url' => getenv('AAVSO_OBSERVER_URL') ?: '',
    'organization_name' => 'Hardcode Studios',
    'organization_url' => 'https://www.hardcode-studios.com',
    'aavso_api_base' => 'https://apps.aavso.org',
    'aavso_api_token' => getenv('AAVSO_API_TOKEN') ?: '',
];
<?php


use Config\Services;

/**
 * Get ISO countries list
 */
function getCountries(): array
{
    return [
        'AF' => 'Afghanistan',
        'AL' => 'Albania',
        'DZ' => 'Algeria',
        'AD' => 'Andorra',
        'AO' => 'Angola',
        'AR' => 'Argentina',
        'AM' => 'Armenia',
        'AU' => 'Australia',
        'AT' => 'Austria',
        'AZ' => 'Azerbaijan',

        'BH' => 'Bahrain',
        'BD' => 'Bangladesh',
        'BY' => 'Belarus',
        'BE' => 'Belgium',
        'BZ' => 'Belize',
        'BJ' => 'Benin',
        'BT' => 'Bhutan',
        'BO' => 'Bolivia',
        'BR' => 'Brazil',
        'BG' => 'Bulgaria',
        'BF' => 'Burkina Faso',
        'BI' => 'Burundi',

        'CM' => 'Cameroon',
        'CA' => 'Canada',
        'CF' => 'Central African Republic',
        'TD' => 'Chad',
        'CL' => 'Chile',
        'CN' => 'China',
        'CO' => 'Colombia',
        'CD' => 'Congo (DRC)',
        'CG' => 'Congo (Republic)',
        'CR' => 'Costa Rica',
        'CI' => 'Côte d’Ivoire',
        'HR' => 'Croatia',
        'CU' => 'Cuba',
        'CY' => 'Cyprus',
        'CZ' => 'Czech Republic',

        'DK' => 'Denmark',
        'DJ' => 'Djibouti',
        'DO' => 'Dominican Republic',

        'EG' => 'Egypt',
        'EE' => 'Estonia',
        'ET' => 'Ethiopia',

        'FI' => 'Finland',
        'FR' => 'France',

        'DE' => 'Germany',
        'GH' => 'Ghana',
        'GR' => 'Greece',

        'IN' => 'India',
        'ID' => 'Indonesia',
        'IR' => 'Iran',
        'IQ' => 'Iraq',
        'IE' => 'Ireland',
        'IL' => 'Israel',
        'IT' => 'Italy',

        'JP' => 'Japan',
        'JO' => 'Jordan',
        'KE' => 'Kenya',

        'KW' => 'Kuwait',

        'LV' => 'Latvia',
        'LB' => 'Lebanon',
        'LR' => 'Liberia',
        'LY' => 'Libya',
        'LT' => 'Lithuania',
        'LU' => 'Luxembourg',

        'MG' => 'Madagascar',
        'MW' => 'Malawi',
        'MY' => 'Malaysia',
        'ML' => 'Mali',
        'MT' => 'Malta',
        'MX' => 'Mexico',
        'MA' => 'Morocco',
        'MZ' => 'Mozambique',

        'NA' => 'Namibia',
        'NP' => 'Nepal',
        'NL' => 'Netherlands',
        'NZ' => 'New Zealand',
        'NG' => 'Nigeria',
        'NO' => 'Norway',

        'OM' => 'Oman',

        'PK' => 'Pakistan',
        'PA' => 'Panama',
        'PE' => 'Peru',
        'PH' => 'Philippines',
        'PL' => 'Poland',
        'PT' => 'Portugal',

        'QA' => 'Qatar',

        'RO' => 'Romania',
        'RU' => 'Russia',
        'RW' => 'Rwanda',

        'SA' => 'Saudi Arabia',
        'SN' => 'Senegal',
        'RS' => 'Serbia',
        'SG' => 'Singapore',
        'ZA' => 'South Africa',
        'ES' => 'Spain',
        'LK' => 'Sri Lanka',
        'SD' => 'Sudan',
        'SE' => 'Sweden',
        'CH' => 'Switzerland',

        'TZ' => 'Tanzania',
        'TH' => 'Thailand',
        'TR' => 'Turkey',

        'UG' => 'Uganda',
        'UA' => 'Ukraine',
        'AE' => 'United Arab Emirates',
        'GB' => 'United Kingdom',
        'US' => 'United States',
        'UY' => 'Uruguay',

        'VN' => 'Vietnam',

        'YE' => 'Yemen',

        'ZM' => 'Zambia',
        'ZW' => 'Zimbabwe'
    ];
}



function detectLocationFromIP(): array
{
    $logger = Services::logger();
    $cache  = Services::cache();

    try {
        $logger->info('detectLocationFromIP CALLED');

        // 1. Cloudflare country header (FASTEST + FREE)
        if (!empty($_SERVER['HTTP_CF_IPCOUNTRY'])) {
            return [
                'country_code' => $_SERVER['HTTP_CF_IPCOUNTRY'],
                'city'         => null
            ];
        }

        // 2. Get real IP safely
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP']
            ?? $_SERVER['HTTP_X_FORWARDED_FOR']
            ?? $_SERVER['REMOTE_ADDR']
            ?? null;

        if (!$ip) {
            $logger->warning('No IP detected');
            return ['country_code' => null, 'city' => null];
        }

        // Remove multiple IPs (proxy case)
        if (str_contains($ip, ',')) {
            $ip = trim(explode(',', $ip)[0]);
        }

        // Block localhost / invalid IPs
        if ($ip === '127.0.0.1' || $ip === '::1') {
            return [
                'country_code' => null,
                'city' => null
            ];
        }

        // 3. CACHE (VERY IMPORTANT)
        $cacheKey = "geo_{$ip}";
        $cached = $cache->get($cacheKey);

        if ($cached) {
            return $cached;
        }

        // 4. API CALL (only if not cached)
        $context = stream_context_create([
            'http' => [
                'timeout' => 2
            ]
        ]);

        $response = @file_get_contents(
            "https://ipapi.co/{$ip}/json/",
            false,
            $context
        );

        if (!$response) {
            $logger->error("IP API failed for IP: {$ip}");
            return ['country_code' => null, 'city' => null];
        }

        $data = json_decode($response, true);

        $result = [
            'country_code' => $data['country_code'] ?? null,
            'city'         => $data['city'] ?? null
        ];

        // store for 24 hours
        $cache->save($cacheKey, $result, 86400);

        $logger->info('IP GEO RESULT: ' . json_encode($result));

        return $result;

    } catch (\Throwable $e) {
        $logger->error('Geo error: ' . $e->getMessage());

        return [
            'country_code' => null,
            'city' => null
        ];
    }
}
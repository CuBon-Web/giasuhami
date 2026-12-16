@php
    $orgName = 'Gia Sư Hà Mi';
    $orgUrl = url('/');
    $logoUrl = filled(optional($setting)->logo)
        ? (preg_match('#^https?://#i', $setting->logo) ? $setting->logo : url($setting->logo))
        : null;
    $phone = trim((string) data_get($setting, 'phone1', ''));
    $address = trim((string) data_get($setting, 'address2', ''));
    if ($address === '') {
        $address = trim((string) data_get($setting, 'address1', ''));
    }
    $sameAs = [];
    foreach (['facebook', 'zalo', 'google'] as $socialKey) {
        $social = trim((string) data_get($setting, $socialKey, ''));
        if ($social === '') {
            continue;
        }
        if ($socialKey === 'zalo' && !preg_match('#^https?://#i', $social)) {
            $digits = preg_replace('/\D/', '', $social);
            $social = $digits !== '' ? 'https://zalo.me/' . $digits : '';
        } elseif (!preg_match('#^https?://#i', $social)) {
            $social = 'https://' . ltrim($social, '/');
        }
        $path = trim((string) parse_url($social, PHP_URL_PATH), '/');
        $host = strtolower((string) parse_url($social, PHP_URL_HOST));
        $knownHost = strpos($host, 'facebook.com') !== false
            || strpos($host, 'zalo.me') !== false
            || strpos($host, 'tiktok.com') !== false
            || strpos($host, 'youtube.com') !== false
            || strpos($host, 'instagram.com') !== false;
        if ($social !== '' && $knownHost && $path !== '') {
            $sameAs[] = $social;
        }
    }
    $jsonFlags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
    $graph = [
        [
            '@type' => 'WebSite',
            '@id' => $orgUrl . '#website',
            'url' => $orgUrl,
            'name' => $orgName,
            'inLanguage' => 'vi-VN',
            'publisher' => ['@id' => $orgUrl . '#organization'],
        ],
        [
            '@type' => 'EducationalOrganization',
            '@id' => $orgUrl . '#organization',
            'name' => $orgName,
            'url' => $orgUrl,
            'description' => 'Kết nối gia sư 1-1 từ lớp 1 đến luyện thi đại học, dạy kèm tại Hà Nội và online toàn quốc.',
            'areaServed' => [
                ['@type' => 'City', 'name' => 'Hà Nội'],
                ['@type' => 'Country', 'name' => 'Việt Nam'],
            ],
        ],
    ];
    if ($logoUrl) {
        $graph[1]['logo'] = [
            '@type' => 'ImageObject',
            'url' => $logoUrl,
        ];
        $graph[1]['image'] = $logoUrl;
    }
    if ($phone !== '') {
        $graph[1]['telephone'] = $phone;
    }
    if ($address !== '') {
        $graph[1]['address'] = [
            '@type' => 'PostalAddress',
            'streetAddress' => $address,
            'addressLocality' => 'Hà Nội',
            'addressCountry' => 'VN',
        ];
    }
    if ($sameAs) {
        $graph[1]['sameAs'] = array_values(array_unique($sameAs));
    }
@endphp
<script type="application/ld+json">
{!! json_encode(['@context' => 'https://schema.org', '@graph' => $graph], $jsonFlags) !!}
</script>

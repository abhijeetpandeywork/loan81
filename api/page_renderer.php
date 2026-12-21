<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/settings_helper.php';

function render_loan81_page(string $page): void {
    global $pdo;

    $allowedPages = [
        'index',
        'about',
        'services',
        'calculator',
        'contact',
        'privacy-policy',
        'terms-conditions',
        'personal-loan',
        'business-loan',
        'home-loan',
        'loan-against-property',
        'debt-consolidation',
        'construction-finance',
    ];

    if (!in_array($page, $allowedPages, true)) {
        http_response_code(404);
        echo '<!DOCTYPE html><html><head><title>404 Not Found | Loan81</title></head><body><h1>404 - Page Not Found</h1><p><a href="/">Return to Loan81 Home</a></p></body></html>';
        return;
    }

    $htmlPath = dirname(__DIR__) . '/' . $page . '.html';
    if (!file_exists($htmlPath)) {
        http_response_code(404);
        echo 'Page template not found.';
        return;
    }

    $html = file_get_contents($htmlPath);
    $settings = loan81_get_settings($pdo ?? null);
    $tracking = $settings['tracking'];
    $geo = $settings['geo'];
    $aeo = $settings['aeo'];
    $pageSeo = $settings['pages'][$page] ?? [];

    $baseUrl = rtrim($geo['base_url'] ?? 'https://loan81.com', '/');
    $canonicalPath = ($page === 'index') ? '/' : '/' . $page . '.html';
    $canonicalUrl = $baseUrl . $canonicalPath;

    $title = trim($pageSeo['title'] ?? '') ?: ($geo['brand_name'] . ' | ' . $geo['tagline']);
    $description = trim($pageSeo['description'] ?? '');
    $keywords = trim($pageSeo['keywords'] ?? '');
    $robots = trim($pageSeo['robots'] ?? 'index, follow');
    $ogImage = trim($geo['og_image'] ?? ($baseUrl . '/assets/images/logo.png'));

    $escTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $escDesc = htmlspecialchars($description, ENT_QUOTES, 'UTF-8');
    $escKeywords = htmlspecialchars($keywords, ENT_QUOTES, 'UTF-8');
    $escRobots = htmlspecialchars($robots, ENT_QUOTES, 'UTF-8');
    $escCanonical = htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8');
    $escOgImage = htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8');
    $escBrand = htmlspecialchars($geo['brand_name'] ?? 'Loan81', ENT_QUOTES, 'UTF-8');

    // Strip existing static SEO/OG tags that we manage centrally to avoid duplicates
    $html = preg_replace('/<title>.*?<\/title>/is', '<title>' . $escTitle . '</title>', $html, 1);
    $html = preg_replace('/<meta\s+name=["\']description["\'][^>]*>\s*/is', '', $html);
    $html = preg_replace('/<meta\s+name=["\']keywords["\'][^>]*>\s*/is', '', $html);
    $html = preg_replace('/<meta\s+name=["\']robots["\'][^>]*>\s*/is', '', $html);
    $html = preg_replace('/<link\s+rel=["\']canonical["\'][^>]*>\s*/is', '', $html);
    $html = preg_replace('/<meta\s+property=["\']og:[^"\']+["\'][^>]*>\s*/is', '', $html);
    $html = preg_replace('/<meta\s+name=["\']twitter:[^"\']+["\'][^>]*>\s*/is', '', $html);

    $headInject = "\n  <!-- Dynamic SEO, GEO & AEO Meta Tags (Managed via Loan81 Admin) -->\n";
    if ($escDesc !== '') {
        $headInject .= "  <meta name=\"description\" content=\"{$escDesc}\">\n";
    }
    if ($escKeywords !== '') {
        $headInject .= "  <meta name=\"keywords\" content=\"{$escKeywords}\">\n";
    }
    $headInject .= "  <meta name=\"robots\" content=\"{$escRobots}\">\n";
    $headInject .= "  <link rel=\"canonical\" href=\"{$escCanonical}\">\n";

    // GEO Meta Tags
    $stateCode = htmlspecialchars(($geo['country'] ?? 'IN') . '-DL', ENT_QUOTES, 'UTF-8');
    $cityName = htmlspecialchars($geo['city'] ?? 'New Delhi', ENT_QUOTES, 'UTF-8');
    $lat = htmlspecialchars($geo['latitude'] ?? '28.6193', ENT_QUOTES, 'UTF-8');
    $lng = htmlspecialchars($geo['longitude'] ?? '77.0333', ENT_QUOTES, 'UTF-8');
    $headInject .= "  <meta name=\"geo.region\" content=\"{$stateCode}\">\n";
    $headInject .= "  <meta name=\"geo.placename\" content=\"{$cityName}\">\n";
    $headInject .= "  <meta name=\"geo.position\" content=\"{$lat};{$lng}\">\n";
    $headInject .= "  <meta name=\"ICBM\" content=\"{$lat}, {$lng}\">\n";

    // Open Graph & Twitter Cards
    $headInject .= "  <meta property=\"og:type\" content=\"website\">\n";
    $headInject .= "  <meta property=\"og:site_name\" content=\"{$escBrand}\">\n";
    $headInject .= "  <meta property=\"og:locale\" content=\"en_IN\">\n";
    $headInject .= "  <meta property=\"og:url\" content=\"{$escCanonical}\">\n";
    $headInject .= "  <meta property=\"og:title\" content=\"{$escTitle}\">\n";
    if ($escDesc !== '') {
        $headInject .= "  <meta property=\"og:description\" content=\"{$escDesc}\">\n";
    }
    $headInject .= "  <meta property=\"og:image\" content=\"{$escOgImage}\">\n";
    $headInject .= "  <meta name=\"twitter:card\" content=\"summary_large_image\">\n";
    $headInject .= "  <meta name=\"twitter:title\" content=\"{$escTitle}\">\n";
    if ($escDesc !== '') {
        $headInject .= "  <meta name=\"twitter:description\" content=\"{$escDesc}\">\n";
    }
    $headInject .= "  <meta name=\"twitter:image\" content=\"{$escOgImage}\">\n";

    // Google Search Console verification
    $gsc = trim($tracking['gsc_verification'] ?? '');
    if ($gsc !== '') {
        $escGsc = htmlspecialchars($gsc, ENT_QUOTES, 'UTF-8');
        $headInject .= "  <meta name=\"google-site-verification\" content=\"{$escGsc}\">\n";
    }

    // Structured Data (JSON-LD) for SEO + GEO + AEO
    $schemas = [];

    if (!empty($aeo['enable_local_business_schema'])) {
        $areas = array_values(array_filter(array_map('trim', explode(',', (string)($geo['area_served'] ?? '')))));
        $sameAs = array_values(array_filter([
            trim((string)($geo['instagram_url'] ?? '')),
            trim((string)($geo['facebook_url'] ?? '')),
        ]));
        $schemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'FinancialService',
            '@id' => $baseUrl . '/#organization',
            'name' => $geo['brand_name'] ?? 'Loan81',
            'alternateName' => 'Loan81 Advisory & Assistance Platform',
            'url' => $baseUrl . '/',
            'logo' => $ogImage,
            'image' => $ogImage,
            'description' => $aeo['llms_summary'] ?? $description,
            'telephone' => $geo['phone'] ?? '+91 8766354399',
            'email' => $geo['email'] ?? 'loan81.info@gmail.com',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $geo['street_address'] ?? 'Dwarka Mor',
                'addressLocality' => $geo['city'] ?? 'New Delhi',
                'addressRegion' => $geo['state'] ?? 'Delhi',
                'postalCode' => $geo['postal_code'] ?? '110059',
                'addressCountry' => $geo['country'] ?? 'IN',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => (float)($geo['latitude'] ?? 28.6193),
                'longitude' => (float)($geo['longitude'] ?? 77.0333),
            ],
            'areaServed' => $areas ?: ['New Delhi', 'Delhi NCR', 'India'],
            'openingHours' => $geo['opening_hours'] ?? 'Mo-Sa 09:30-19:30',
            'priceRange' => 'Zero Upfront Advisory Fee',
            'sameAs' => $sameAs,
        ];
    }

    if ($page === 'index') {
        $schemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $geo['brand_name'] ?? 'Loan81',
            'url' => $baseUrl . '/',
        ];
    } else {
        $pageNames = [
            'about' => 'About Us',
            'services' => 'Loan Products & Services',
            'calculator' => 'EMI Calculator',
            'contact' => 'Contact Us',
            'privacy-policy' => 'Privacy Policy',
            'terms-conditions' => 'Terms & Conditions',
            'personal-loan' => 'Personal Loan',
            'business-loan' => 'Business & MSME Loan',
            'home-loan' => 'Home Loan',
            'loan-against-property' => 'Loan Against Property',
            'debt-consolidation' => 'Debt Consolidation',
            'construction-finance' => 'Construction Finance',
        ];
        $schemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Home',
                    'item' => $baseUrl . '/',
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => $pageNames[$page] ?? ucfirst($page),
                    'item' => $canonicalUrl,
                ],
            ],
        ];
    }

    if (!empty($aeo['enable_faq_schema']) && in_array($page, ['index', 'services'], true) && !empty($aeo['faqs'])) {
        $faqEntities = [];
        foreach ($aeo['faqs'] as $faq) {
            $q = trim((string)($faq['q'] ?? ''));
            $a = trim((string)($faq['a'] ?? ''));
            if ($q !== '' && $a !== '') {
                $faqEntities[] = [
                    '@type' => 'Question',
                    'name' => $q,
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $a,
                    ],
                ];
            }
        }
        if (!empty($faqEntities)) {
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $faqEntities,
            ];
        }
    }

    if (!empty($aeo['enable_howto_schema']) && $page === 'index') {
        $schemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'HowTo',
            'name' => 'How to Compare and Apply for a Loan via Loan81',
            'description' => 'Simple 4-step loan advisory process to compare 20+ banks and NBFCs with zero upfront fees.',
            'step' => [
                ['@type' => 'HowToStep', 'position' => 1, 'name' => 'Submit Loan Enquiry', 'text' => 'Enter your loan type, required amount, CIBIL score range, and mobile number in the online enquiry form.'],
                ['@type' => 'HowToStep', 'position' => 2, 'name' => 'Advisor Eligibility Check', 'text' => 'A senior Loan81 advisor reviews your profile and matches suitable RBI-regulated banks and NBFCs.'],
                ['@type' => 'HowToStep', 'position' => 3, 'name' => 'Compare Offers & KFS', 'text' => 'Compare interest rates (APR), tenures (6-60 months), and Key Facts Statements with full transparency.'],
                ['@type' => 'HowToStep', 'position' => 4, 'name' => 'Documentation & Disbursal', 'text' => 'Complete lender KYC and receive direct bank disbursement from the chosen lending partner.'],
            ],
        ];
    }

    foreach ($schemas as $schema) {
        $headInject .= "  <script type=\"application/ld+json\">\n  " . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n  </script>\n";
    }

    // Google Tag (GA4 / Google Ads)
    $ga4 = trim($tracking['ga4_id'] ?? '');
    if ($ga4 !== '') {
        $escGa4 = htmlspecialchars($ga4, ENT_QUOTES, 'UTF-8');
        $headInject .= <<<HTML
  <!-- Google Tag -->
  <script async src="https://www.googletagmanager.com/gtag/js?id={$escGa4}"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', '{$escGa4}');
  </script>

HTML;
    }

    // Meta Pixel Code
    $pixelEnabled = !empty($tracking['meta_pixel_enabled']);
    $pixelId = preg_replace('/[^0-9]/', '', (string)($tracking['meta_pixel_id'] ?? ''));
    if ($pixelEnabled && $pixelId !== '') {
        $headInject .= <<<HTML
  <!-- Meta Pixel Code -->
  <script>
  !function(f,b,e,v,n,t,s)
  {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
  n.callMethod.apply(n,arguments):n.queue.push(arguments)};
  if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
  n.queue=[];t=b.createElement(e);t.async=!0;
  t.src=v;s=b.getElementsByTagName(e)[0];
  s.parentNode.insertBefore(t,s)}(window, document,'script',
  'https://connect.facebook.net/en_US/fbevents.js');
  fbq('init', '{$pixelId}');
  fbq('track', 'PageView');
  </script>
  <noscript><img height="1" width="1" style="display:none"
  src="https://www.facebook.com/tr?id={$pixelId}&ev=PageView&noscript=1"
  /></noscript>
  <!-- End Meta Pixel Code -->

HTML;
    }

    $customHead = trim($tracking['custom_head_code'] ?? '');
    if ($customHead !== '') {
        $headInject .= "  <!-- Custom Tracking / Verification Head Code -->\n  " . $customHead . "\n";
    }

    $html = preg_replace('/<\/head>/i', $headInject . '</head>', $html, 1);
    echo $html;
}

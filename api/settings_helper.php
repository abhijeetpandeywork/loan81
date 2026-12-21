<?php
/**
 * Loan81 SEO, AEO, GEO & Tracking Settings Helper
 * Stores settings in MySQL `site_settings` table with automatic table creation
 * and JSON fallback for local/offline environments.
 */

function loan81_default_settings(): array {
    return [
        'tracking' => [
            'meta_pixel_id' => '2213000439630978',
            'meta_pixel_enabled' => true,
            'ga4_id' => '',
            'gsc_verification' => '',
            'custom_head_code' => '',
        ],
        'geo' => [
            'brand_name' => 'Loan81',
            'tagline' => 'Making Your Loan Journey Simpler',
            'base_url' => 'https://loan81.com',
            'phone' => '+91 8766354399',
            'email' => 'loan81.info@gmail.com',
            'street_address' => 'Dwarka Mor',
            'city' => 'New Delhi',
            'state' => 'Delhi',
            'postal_code' => '110059',
            'country' => 'IN',
            'latitude' => '28.6193',
            'longitude' => '77.0333',
            'area_served' => 'Dwarka Mor, New Delhi, Delhi NCR, Gurugram, Noida, Faridabad, Ghaziabad, India',
            'opening_hours' => 'Mo-Sa 09:30-19:30',
            'instagram_url' => 'https://www.instagram.com/loaneightyone?igsh=MTluM3Jwa2EybW1ucg==',
            'facebook_url' => 'https://www.facebook.com/share/1DbQH6ae6b/',
            'og_image' => 'https://loan81.com/assets/images/logo.png',
        ],
        'aeo' => [
            'enable_local_business_schema' => true,
            'enable_faq_schema' => true,
            'enable_howto_schema' => true,
            'llms_summary' => 'Loan81 is a trusted loan advisory, loan assistance, and loan facilitation platform based in Dwarka Mor, New Delhi (Delhi NCR), India. Loan81 is an advisor, not a bank or direct lender, helping borrowers compare Personal Loans, Business Loans, Home Loans, and Loan Against Property across 20+ RBI-regulated banks and NBFCs with 100% transparency and zero upfront fees.',
            'faqs' => [
                [
                    'q' => 'What is Loan81 and is it a direct bank or lender?',
                    'a' => 'Loan81 is a loan advisory, assistance, and facilitation platform based in Dwarka Mor, New Delhi. Loan81 is not a bank, NBFC, or direct lender. We help borrowers compare and apply for suitable Personal, Business, Home, and Property loans across 20+ RBI-regulated banks and NBFCs.'
                ],
                [
                    'q' => 'Does Loan81 charge any upfront or hidden fees?',
                    'a' => 'No. Loan81 charges zero upfront advisory fees from borrowers. All applicable bank processing fees, interest rates, and Key Facts Statement (KFS) terms are disclosed transparently by the lending bank or NBFC before sanction.'
                ],
                [
                    'q' => 'What are the interest rates (APR) and repayment tenures available?',
                    'a' => 'Through our partner banks and NBFCs, loan tenures range from a minimum of 6 months up to 60 months (and up to 20-30 years for Home Loans/LAP), with Annual Percentage Rates (APR) typically ranging between 10.49% and 24% per annum depending on credit profile and lender policy. Loan81 does not facilitate short-term payday loans under 60 days.'
                ],
                [
                    'q' => 'What CIBIL score is required to apply through Loan81?',
                    'a' => 'A CIBIL score of 700+ or 750+ helps unlock the lowest interest rates and faster approvals. However, borrowers with lower or new-to-credit scores can still submit an enquiry to explore tailored NBFC options.'
                ],
                [
                    'q' => 'Which locations does Loan81 serve?',
                    'a' => 'Loan81 is headquartered at Dwarka Mor, New Delhi 110059, actively serving Delhi NCR (New Delhi, Gurugram, Noida, Faridabad, Ghaziabad) as well as pan-India digital loan enquiries.'
                ],
                [
                    'q' => 'How can I contact a Loan81 advisor directly?',
                    'a' => 'You can call or WhatsApp our official advisor helpline at +91 8766354399 or email loan81.info@gmail.com for free eligibility guidance.'
                ]
            ]
        ],
        'pages' => [
            'index' => [
                'title' => 'Loan81 | Loan Advisory & Assistance Platform - Best Rates Across 20+ Banks',
                'description' => 'Loan81 is your trusted loan advisory and assistance platform in New Delhi & Delhi NCR. Compare personal loans, business loans, home loans, and loan against property across 20+ banks and NBFCs with 100% transparency.',
                'keywords' => 'loan advisory, loan assistance platform, personal loan delhi, business loan delhi ncr, home loan, loan against property, low interest loan, Loan81, Dwarka Mor loan advisor',
                'robots' => 'index, follow',
            ],
            'about' => [
                'title' => 'About Us | Loan81 - Making the Loan Journey Simpler',
                'description' => 'Learn about Loan81, a premier loan advisory and assistance platform based in Dwarka Mor, New Delhi. We believe getting a loan should not be confusing. We are advisors, not lenders.',
                'keywords' => 'about Loan81, loan advisor New Delhi, Dwarka Mor loan consultancy, transparent loan assistance',
                'robots' => 'index, follow',
            ],
            'services' => [
                'title' => 'Loan Advisory Products & Services | Loan81',
                'description' => 'Explore comprehensive loan advisory services at Loan81: Personal Loans, Business Loans, Home Loans, Loan Against Property, and Debt Consolidation across 20+ top banks.',
                'keywords' => 'personal loan, business loan, home loan, loan against property, debt consolidation, Loan81 services',
                'robots' => 'index, follow',
            ],
            'calculator' => [
                'title' => 'Loan & EMI Calculator | Loan81 - Monthly EMI & Repayment Estimator',
                'description' => 'Calculate your loan EMI, total interest, and full repayment schedule in seconds. Free interactive loan calculator by Loan81 for personal loans, business loans, and home loans.',
                'keywords' => 'EMI calculator, personal loan EMI calculator, home loan calculator, Loan81 calculator',
                'robots' => 'index, follow',
            ],
            'contact' => [
                'title' => 'Contact Us | Loan81 - Dwarka Mor, New Delhi',
                'description' => 'Get in touch with Loan81 loan advisory team in Dwarka Mor, New Delhi. Call +91 8766354399 or email loan81.info@gmail.com for personalized loan guidance.',
                'keywords' => 'contact Loan81, Loan81 phone number 8766354399, Dwarka Mor New Delhi loan advisor',
                'robots' => 'index, follow',
            ],
            'privacy-policy' => [
                'title' => 'Privacy Policy | Loan81 - Official Loan Advisory & Assistance',
                'description' => 'Official Privacy Policy for Loan81 (loan81.com). Learn how we collect, protect, process, and respect your personal and financial information in compliance with applicable laws.',
                'keywords' => 'Loan81 privacy policy, loan data protection, financial privacy India',
                'robots' => 'index, follow',
            ],
            'terms-conditions' => [
                'title' => 'Terms & Conditions | Loan81',
                'description' => 'Terms and Conditions of Loan81 advisory platform. Clarifying our role as loan advisors and facilitators, not direct lenders.',
                'keywords' => 'Loan81 terms and conditions, loan advisory disclaimer',
                'robots' => 'index, follow',
            ],
            'personal-loan' => [
                'title' => 'Personal Loan Advisory | Instant Unsecured Loans - Loan81',
                'description' => 'Apply for Personal Loans from ₹50,000 to ₹40 Lakhs across 20+ banks & NBFCs via Loan81. Compare ROI starting 10.49% p.a. and 24-48 hr disbursal.',
                'keywords' => 'personal loan delhi, instant personal loan, unsecured loan, Loan81 personal loan',
                'robots' => 'index, follow',
            ],
            'business-loan' => [
                'title' => 'Business & MSME Loans | Unsecured Capital up to ₹1 Crore - Loan81',
                'description' => 'Collateral-free Business & MSME Loans from ₹2 Lakhs to ₹1 Crore via Loan81. Compare ROI 12.5%-22% p.a. based on GST turnover and ITR.',
                'keywords' => 'business loan delhi ncr, MSME loan, working capital loan, collateral free business loan',
                'robots' => 'index, follow',
            ],
            'home-loan' => [
                'title' => 'Home Loans & Plot Construction | Rates from 8.40% p.a. - Loan81',
                'description' => 'Compare Home Loans from ₹10 Lakhs to ₹10 Crores across top banks via Loan81. Floating rates starting 8.40% p.a., up to 30 years tenure.',
                'keywords' => 'home loan delhi ncr, housing loan, home loan balance transfer, Loan81 home loan',
                'robots' => 'index, follow',
            ],
            'loan-against-property' => [
                'title' => 'Loan Against Property (LAP) | Mortgage Loans up to ₹15 Cr - Loan81',
                'description' => 'Unlock high-value capital from ₹25 Lakhs to ₹15 Crores with Loan Against Property (LAP) via Loan81. ROI 9.15%-12.5% p.a., tenure up to 15 years.',
                'keywords' => 'loan against property, LAP delhi ncr, mortgage loan, commercial property loan',
                'robots' => 'index, follow',
            ],
            'debt-consolidation' => [
                'title' => 'Debt Consolidation & Balance Transfer | Cut EMIs up to 40% - Loan81',
                'description' => 'Merge multiple high-interest credit card bills and personal loans into a single low-EMI loan up to ₹50 Lakhs via Loan81.',
                'keywords' => 'debt consolidation India, credit card balance transfer, merge personal loans',
                'robots' => 'index, follow',
            ],
            'construction-finance' => [
                'title' => 'Construction Finance for Builders & Developers | ₹1 Cr – ₹50 Cr - Loan81',
                'description' => 'Construction Finance from ₹1 Crore to ₹50 Crore for Builders & Developers across all colonies of Delhi NCR. ROI 11%-18% p.a. through trusted NBFC banks.',
                'keywords' => 'construction finance Delhi NCR, builder floor finance, project finance builders, NBFC construction loan, land plus construction finance',
                'robots' => 'index, follow',
            ],
        ],
    ];
}

function loan81_array_merge_recursive_distinct(array $defaults, array $overrides): array {
    $merged = $defaults;
    foreach ($overrides as $key => $value) {
        if (is_array($value) && isset($merged[$key]) && is_array($merged[$key]) && !array_is_list($value)) {
            $merged[$key] = loan81_array_merge_recursive_distinct($merged[$key], $value);
        } else {
            $merged[$key] = $value;
        }
    }
    return $merged;
}

function loan81_ensure_settings_table(?PDO $pdo): void {
    if (!$pdo) return;
    static $checked = false;
    if ($checked) return;
    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS site_settings (
                setting_key VARCHAR(100) PRIMARY KEY,
                setting_value LONGTEXT NOT NULL,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
        $checked = true;
    } catch (\Throwable $e) {
        // Ignore if DB user lacks DDL privileges
    }
}

function loan81_get_settings(?PDO $pdo = null): array {
    $defaults = loan81_default_settings();
    $jsonPath = __DIR__ . '/site_settings.json';
    $stored = [];

    if ($pdo) {
        loan81_ensure_settings_table($pdo);
        try {
            $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = :k LIMIT 1");
            $stmt->execute([':k' => 'seo_aeo_geo_pixel']);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row && !empty($row['setting_value'])) {
                $decoded = json_decode($row['setting_value'], true);
                if (is_array($decoded)) {
                    $stored = $decoded;
                }
            }
        } catch (\Throwable $e) {
            // Fall back to JSON
        }
    }

    if (empty($stored) && file_exists($jsonPath)) {
        $decoded = json_decode((string)file_get_contents($jsonPath), true);
        if (is_array($decoded)) {
            $stored = $decoded;
        }
    }

    return loan81_array_merge_recursive_distinct($defaults, $stored);
}

function loan81_save_settings(?PDO $pdo, array $settings): array {
    $merged = loan81_array_merge_recursive_distinct(loan81_default_settings(), $settings);
    $json = json_encode($merged, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    if ($pdo) {
        loan81_ensure_settings_table($pdo);
        $stmt = $pdo->prepare("
            INSERT INTO site_settings (setting_key, setting_value)
            VALUES (:k, :v)
            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
        ");
        $stmt->execute([':k' => 'seo_aeo_geo_pixel', ':v' => $json]);
    }

    @file_put_contents(__DIR__ . '/site_settings.json', $json);
    loan81_sync_discovery_files($merged);
    return $merged;
}

function loan81_sync_discovery_files(array $settings): void {
    $rootDir = dirname(__DIR__);
    $geo = $settings['geo'];
    $aeo = $settings['aeo'];
    $baseUrl = rtrim($geo['base_url'] ?? 'https://loan81.com', '/');
    $today = date('Y-m-d');

    // 1. robots.txt
    $robots = <<<TXT
User-agent: *
Allow: /
Disallow: /admin/
Disallow: /api/

# AI & Answer Engine Crawlers (AEO / GEO)
User-agent: GPTBot
Allow: /

User-agent: ChatGPT-User
Allow: /

User-agent: PerplexityBot
Allow: /

User-agent: ClaudeBot
Allow: /

User-agent: Google-Extended
Allow: /

Sitemap: {$baseUrl}/sitemap.xml
TXT;
    @file_put_contents($rootDir . '/robots.txt', $robots . "\n");

    // 2. sitemap.xml
    $pageConfig = [
        'index' => ['path' => '/', 'freq' => 'daily', 'prio' => '1.0'],
        'services' => ['path' => '/services.html', 'freq' => 'weekly', 'prio' => '0.9'],
        'personal-loan' => ['path' => '/personal-loan.html', 'freq' => 'weekly', 'prio' => '0.9'],
        'business-loan' => ['path' => '/business-loan.html', 'freq' => 'weekly', 'prio' => '0.9'],
        'home-loan' => ['path' => '/home-loan.html', 'freq' => 'weekly', 'prio' => '0.9'],
        'loan-against-property' => ['path' => '/loan-against-property.html', 'freq' => 'weekly', 'prio' => '0.9'],
        'debt-consolidation' => ['path' => '/debt-consolidation.html', 'freq' => 'weekly', 'prio' => '0.85'],
        'construction-finance' => ['path' => '/construction-finance.html', 'freq' => 'weekly', 'prio' => '0.95'],
        'calculator' => ['path' => '/calculator.html', 'freq' => 'weekly', 'prio' => '0.8'],
        'about' => ['path' => '/about.html', 'freq' => 'monthly', 'prio' => '0.8'],
        'contact' => ['path' => '/contact.html', 'freq' => 'monthly', 'prio' => '0.8'],
        'privacy-policy' => ['path' => '/privacy-policy.html', 'freq' => 'yearly', 'prio' => '0.5'],
        'terms-conditions' => ['path' => '/terms-conditions.html', 'freq' => 'yearly', 'prio' => '0.5'],
    ];
    $urlsXml = '';
    foreach ($pageConfig as $key => $meta) {
        $robotsRule = $settings['pages'][$key]['robots'] ?? 'index, follow';
        if (stripos($robotsRule, 'noindex') !== false) {
            continue;
        }
        $loc = htmlspecialchars($baseUrl . $meta['path'], ENT_XML1);
        $urlsXml .= "  <url>\n"
            . "    <loc>{$loc}</loc>\n"
            . "    <lastmod>{$today}</lastmod>\n"
            . "    <changefreq>{$meta['freq']}</changefreq>\n"
            . "    <priority>{$meta['prio']}</priority>\n"
            . "  </url>\n";
    }
    $sitemap = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
        . "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n"
        . $urlsXml
        . "</urlset>\n";
    @file_put_contents($rootDir . '/sitemap.xml', $sitemap);

    // 3. llms.txt (AEO / GEO standard for AI Answer Engines)
    $faqsMd = '';
    foreach (($aeo['faqs'] ?? []) as $item) {
        $q = trim((string)($item['q'] ?? ''));
        $a = trim((string)($item['a'] ?? ''));
        if ($q && $a) {
            $faqsMd .= "### {$q}\n{$a}\n\n";
        }
    }

    $llms = <<<MD
# {$geo['brand_name']} — {$geo['tagline']}

> {$aeo['llms_summary']}

## Key Facts & Compliance
- **Role**: Loan Advisory, Assistance & Facilitation Platform (Not a direct bank, NBFC, or lender)
- **Partner Network**: 20+ RBI-regulated Banks & NBFCs
- **Advisory Fee**: Zero upfront charges from customers
- **Typical Tenure**: 6 months to 60 months (longer for Home Loans / LAP; no payday loans under 60 days)
- **Typical APR Range**: 10.49% to 24% per annum (determined solely by the lending bank/NBFC)
- **Headquarters**: {$geo['street_address']}, {$geo['city']}, {$geo['state']} {$geo['postal_code']}, {$geo['country']}
- **Service Areas**: {$geo['area_served']}
- **Official Phone / WhatsApp**: {$geo['phone']}
- **Official Email**: {$geo['email']}
- **Website**: {$baseUrl}/

## Primary Pages
- [Home]({$baseUrl}/): Overview, instant eligibility enquiry form, CIBIL-friendly loan matching, and process steps.
- [Loan Products & Services]({$baseUrl}/services.html): Personal Loans, Business Loans, Home Loans, Loan Against Property, and Debt Consolidation.
- [Loan & EMI Calculator]({$baseUrl}/calculator.html): Interactive monthly EMI, interest, and repayment estimator.
- [About Loan81]({$baseUrl}/about.html): Mission, advisory transparency, and lender comparison approach.
- [Contact Us]({$baseUrl}/contact.html): Direct advisor helpline, WhatsApp support, and Dwarka Mor office details.
- [Privacy Policy]({$baseUrl}/privacy-policy.html): Data protection and financial disclosure policies.
- [Terms & Conditions]({$baseUrl}/terms-conditions.html): Platform terms and lender disclaimers.

## Frequently Asked Questions
{$faqsMd}
MD;
    @file_put_contents($rootDir . '/llms.txt', trim($llms) . "\n");
}

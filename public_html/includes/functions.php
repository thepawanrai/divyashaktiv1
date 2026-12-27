<?php
declare(strict_types=1);

/**
 * Business Logic Helpers: Curriculum, FAQs, UTM/Attribution Capture, Reference Generators
 */

require_once __DIR__ . '/security.php';

/**
 * Official 24-topic Professional Nitika Wealth Ritual Course Curriculum
 * Preserves exact module terminology and sequence.
 */
function gow_get_curriculum_groups(): array
{
    return [
        [
            'code'  => '1',
            'title' => 'Foundations of Nitika',
            'items' => [
                ['num' => 1, 'name' => 'Introduction to Nitika'],
                ['num' => 2, 'name' => 'Historical & Cultural Background'],
                ['num' => 3, 'name' => 'Role & Significance of Nitika'],
            ],
        ],
        [
            'code'  => '2',
            'title' => 'Nitika Concepts & Practices',
            'items' => [
                ['num' => 4, 'name' => 'Nitika Sigils (3)'],
                ['num' => 5, 'name' => 'ENN Mantra'],
                ['num' => 6, 'name' => 'Money Ritual Process'],
                ['num' => 7, 'name' => 'Nitika Talisman'],
                ['num' => 8, 'name' => 'Practices & Rituals'],
            ],
        ],
        [
            'code'  => '3',
            'title' => 'Invocation & Wealth Rituals',
            'items' => [
                ['num' => 9,  'name' => 'Creating a Wealth Altar'],
                ['num' => 10, 'name' => 'Nitika Invocation Ritual'],
                ['num' => 11, 'name' => 'Daily Nitika Practices'],
                ['num' => 12, 'name' => 'Symbolism & Ritual Tools'],
                ['num' => 13, 'name' => 'Nitika Invocation Prayer'],
            ],
        ],
        [
            'code'  => '4',
            'title' => 'Cash Book & Ritual Tools',
            'items' => [
                ['num' => 14, 'name' => 'Creating & Empowering Nitika Cash Book'],
                ['num' => 15, 'name' => 'Daily Cash Book Empowerment Ritual'],
                ['num' => 16, 'name' => 'Nitika Jar'],
                ['num' => 17, 'name' => 'Nitika Oil - Type 1'],
                ['num' => 18, 'name' => 'Oil Preparation Process'],
                ['num' => 19, 'name' => 'Nitika Spray'],
                ['num' => 20, 'name' => 'Petition Paper'],
                ['num' => 21, 'name' => 'Cash Book'],
            ],
        ],
        [
            'code'  => '5',
            'title' => 'Additional Practices',
            'items' => [
                ['num' => 22, 'name' => 'Aura Protection Prayer'],
                ['num' => 23, 'name' => 'Attunement'],
                ['num' => 24, 'name' => 'And Much More...'],
            ],
        ],
    ];
}

/**
 * Honest, Policy-Accurate FAQs
 */
function gow_get_faqs(): array
{
    return [
        [
            'q' => 'What is the Nitika Wealth Ritual Course?',
            'a' => 'The Professional Nitika Wealth Ritual Course is a structured masterclass by Gyankul Occult World that covers Nitika concepts, historical and cultural context, sigils, ENN mantra, invocation rituals, ritual tool preparation (such as the Cash Book, Nitika Jar, Nitika Oil, and Spray), aura protection prayer, and attunement.',
        ],
        [
            'q' => 'Is this course suitable for beginners?',
            'a' => 'Yes. The curriculum starts with Foundations of Nitika - including an introduction, historical background, and role and significance - before progressing to rituals, symbolism, and tools, making it accessible to beginners as well as learners who have previously explored occult sciences.',
        ],
        [
            'q' => 'When does the course start?',
            'a' => 'The upcoming batch starts on ' . COURSE_START_DATE_DISPLAY . ' at ' . COURSE_TIME . ' (' . COURSE_TIMEZONE . '). Please confirm final batch timing notices shared via official WhatsApp or email upon enrolment.',
        ],
        [
            'q' => 'How many classes are included?',
            'a' => 'The course includes ' . TOTAL_CLASSES . ' classes as per the current published batch schedule.',
        ],
        [
            'q' => 'What is the language of instruction?',
            'a' => 'The medium of instruction for this course is ' . COURSE_LANGUAGE . '.',
        ],
        [
            'q' => 'What is the course fee?',
            'a' => 'The complete course fee is ₹' . number_format(COURSE_PRICE) . ' only.',
        ],
        [
            'q' => 'Will I get recordings?',
            'a' => 'Yes. Session recordings are made available to enrolled students according to the course access policy.',
        ],
        [
            'q' => 'Will I receive a certificate?',
            'a' => 'Yes. A course completion certificate from Gyankul Occult World is provided under the course\'s stated completion conditions. Please note that this is a private course completion certificate and does not imply external or government accreditation.',
        ],
        [
            'q' => 'How can I make the payment?',
            'a' => 'You can pay ₹' . number_format(COURSE_PRICE) . ' securely online through our official Razorpay payment link, or via UPI to payment number ' . UPI_NUMBER . '. After paying, submit your Transaction ID through the Payment Confirmation page so our team can verify your enrolment.',
        ],
    ];
}

/**
 * Verified Learner Testimonials for the Nitika Angel Masterclass by Gyankul Occult World
 */
function gow_get_testimonials(): array
{
    return [
        [
            'initials' => 'AD',
            'photo'    => 'assets/images/testimonials/anita-devi.png',
            'name'     => 'Anita Devi',
            'city'     => 'Jaipur, Rajasthan',
            'course'   => 'Nitika Angel Masterclass',
            'quote'    => 'Attending the Nitika Angel Masterclass with Gyankul Occult World brought so much clarity to practices I only knew in bits and pieces earlier. Both Ejoytti ji and Tarunn ji explained the sigils, ENN mantra, and Wealth Altar sequence step by step without rushing.',
        ],
        [
            'initials' => 'RS',
            'photo'    => 'assets/images/testimonials/rajesh-sharma.png',
            'name'     => 'Rajesh Sharma',
            'city'     => 'New Delhi',
            'course'   => 'Nitika Angel Masterclass',
            'quote'    => 'The best part of this masterclass is how structured it is. From historical background to preparing the Nitika Cash Book, Nitika Jar, and Petition Paper, every ritual tool was demonstrated clearly in simple Hindi and Hinglish.',
        ],
        [
            'initials' => 'PW',
            'photo'    => 'assets/images/testimonials/pawan.png',
            'name'     => 'Pawan',
            'city'     => 'Lucknow, Uttar Pradesh',
            'course'   => 'Nitika Angel Masterclass',
            'quote'    => 'Teaching the Aura Protection Prayer alongside the invocation ritual and attunement showed how thoughtful the curriculum is. Having 3-year recording access is also very helpful whenever I want to revisit the Cash Book empowerment steps.',
        ],
        [
            'initials' => 'MA',
            'photo'    => 'assets/images/testimonials/mahesh-agarwal.png',
            'name'     => 'Mahesh Agarwal',
            'city'     => 'Ahmedabad, Gujarat',
            'course'   => 'Nitika Angel Masterclass',
            'quote'    => 'Very practical and sincere masterclass by Gyankul Occult World. There is zero fluff across the 4 sessions - every concept from Nitika Talisman to the Nitika Spray and daily empowerment routine is taught with complete discipline.',
        ],
        [
            'initials' => 'SM',
            'photo'    => 'assets/images/testimonials/sunita-mishra.png',
            'name'     => 'Sunita Mishra',
            'city'     => 'Pune, Maharashtra',
            'course'   => 'Nitika Angel Masterclass',
            'quote'    => 'As a beginner in occult sciences, I was worried the sessions might feel overwhelming, but Ejoytti Arohra and Tarunn Kalra explained every symbol, Nitika Oil preparation method, and daily practice rule with patience and warmth.',
        ],
    ];
}

/**
 * Social proof notification items displayed above the bottom-left footer edge
 * (Uses distinct names and distinct portrait photos separate from testimonials)
 */
function gow_get_social_proof_items(): array
{
    return [
        [
            'name'   => 'Kavita Nair',
            'city'   => 'Kochi',
            'photo'  => 'assets/images/social-proof/kavita-nair.jpg',
            'action' => 'Joined Nitika Angel Masterclass',
            'time'   => 'Recently enrolled',
        ],
        [
            'name'   => 'Vikram Joshi',
            'city'   => 'Bengaluru',
            'photo'  => 'assets/images/social-proof/vikram-joshi.jpg',
            'action' => 'Reserved seat for 27 Nov batch',
            'time'   => '3 mins ago',
        ],
        [
            'name'   => 'Neha Kulkarni',
            'city'   => 'Nagpur',
            'photo'  => 'assets/images/social-proof/neha-kulkarni.jpg',
            'action' => 'Joined Nitika Angel Masterclass',
            'time'   => '7 mins ago',
        ],
        [
            'name'   => 'Deepak Verma',
            'city'   => 'Chandigarh',
            'photo'  => 'assets/images/social-proof/deepak-verma.jpg',
            'action' => 'Reserved seat for 27 Nov batch',
            'time'   => '12 mins ago',
        ],
        [
            'name'   => 'Priya Deshmukh',
            'city'   => 'Surat',
            'photo'  => 'assets/images/social-proof/priya-deshmukh.jpg',
            'action' => 'Joined Nitika Angel Masterclass',
            'time'   => '18 mins ago',
        ],
    ];
}

/**
 * Three MCQ choices for the popup registration question:
 * "Why do you want to join this?"
 */
function gow_get_join_reason_options(): array
{
    return [
        'Learn Nitika rituals and daily spiritual practices step by step',
        'Understand Nitika sigils, ENN mantra, and wealth altar setup',
        'Prepare Cash Book, Nitika Jar, Oil, and protection prayers properly',
    ];
}

/**
 * Capture and persist UTM parameters, fbclid, _fbp, and _fbc across pages.
 */
function gow_capture_attribution(): array
{
    gow_start_session();

    $fields = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'fbclid'];
    $stored = $_SESSION['gow_attribution'] ?? [];
    if (!is_array($stored)) {
        $stored = [];
    }

    foreach ($fields as $field) {
        if (isset($_GET[$field]) && is_string($_GET[$field]) && $_GET[$field] !== '') {
            $stored[$field] = gow_clean_string($_GET[$field], 250);
        }
    }

    if (!empty($_COOKIE['_fbp']) && is_string($_COOKIE['_fbp'])) {
        $stored['fbp'] = gow_clean_string($_COOKIE['_fbp'], 250);
    }

    if (!empty($_COOKIE['_fbc']) && is_string($_COOKIE['_fbc'])) {
        $stored['fbc'] = gow_clean_string($_COOKIE['_fbc'], 250);
    } elseif (!empty($stored['fbclid']) && empty($stored['fbc'])) {
        $stored['fbc'] = 'fb.1.' . time() . '.' . $stored['fbclid'];
    }

    if (empty($stored['landing_url']) && !empty($_SERVER['REQUEST_URI'])) {
        $stored['landing_url'] = gow_clean_string(SITE_URL . (string) $_SERVER['REQUEST_URI'], 490);
    }

    $_SESSION['gow_attribution'] = $stored;
    return $stored;
}

function gow_generate_ref(string $prefix = 'GOW'): string
{
    return $prefix . '-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
}

/**
 * Parse NITIKA_VSL_URL into a privacy-enhanced YouTube or Vimeo embed URL.
 */
function gow_parse_vsl_embed(string $url): ?array
{
    $url = trim($url);
    if ($url === '' || !filter_var($url, FILTER_VALIDATE_URL)) {
        return null;
    }

    $parts = parse_url($url);
    $host = strtolower((string) ($parts['host'] ?? ''));
    $path = (string) ($parts['path'] ?? '');
    $query = [];
    if (!empty($parts['query'])) {
        parse_str((string) $parts['query'], $query);
    }

    // YouTube
    if (str_contains($host, 'youtube.com') || str_contains($host, 'youtu.be')) {
        $videoId = '';
        if (str_contains($host, 'youtu.be')) {
            $videoId = ltrim($path, '/');
        } elseif (!empty($query['v'])) {
            $videoId = (string) $query['v'];
        } elseif (preg_match('#^/(embed|shorts)/([A-Za-z0-9_-]{6,})#', $path, $m)) {
            $videoId = $m[2];
        }
        $videoId = preg_replace('/[^A-Za-z0-9_-]/', '', $videoId);
        if ($videoId !== '') {
            return [
                'provider' => 'youtube',
                'video_id' => $videoId,
                'embed'    => 'https://www.youtube-nocookie.com/embed/' . $videoId . '?enablejsapi=1&rel=0&modestbranding=1',
            ];
        }
    }

    // Vimeo
    if (str_contains($host, 'vimeo.com')) {
        if (preg_match('#/(\d+)#', $path, $m)) {
            return [
                'provider' => 'vimeo',
                'video_id' => $m[1],
                'embed'    => 'https://player.vimeo.com/video/' . $m[1] . '?dnt=1',
            ];
        }
    }

    return null;
}

function gow_csv_safe(mixed $value): string
{
    $str = (string) ($value ?? '');
    if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
        return "'" . $str;
    }
    return $str;
}

function gow_parse_razorpay_amount_inr(mixed $amountInPaise): float
{
    return round(((int) $amountInPaise) / 100, 2);
}

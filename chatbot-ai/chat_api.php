<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once dirname(__DIR__) . '/includes/secrets_store.php';
$api_key = get_secret('groq_api_key');

if (empty($api_key) || $api_key === 'YOUR_GROQ_API_KEY_HERE') {
    echo json_encode(['error' => 'API Key not configured.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$user_message = $input['message'] ?? '';
$chat_history = $input['history'] ?? [];
$user_name = $input['userName'] ?? '';
$user_phone = $input['userPhone'] ?? '';

if (empty(trim($user_message))) {
    echo json_encode(['error' => 'Empty message']);
    exit;
}

$msg_lower = strtolower(trim($user_message));
$clean_msg = trim(preg_replace('/[^\w\s]/', '', $msg_lower));

$greetings = ['hi', 'hello', 'hey', 'greetings', 'good morning', 'good afternoon', 'good evening', 'yo', 'hi there', 'hello there', 'hii', 'heyy', 'hiii', 'heyyy', 'how are you', 'how are you doing', 'what\'s up', 'whats up', 'how\'s it going', 'hows it going'];
$is_greeting = in_array($clean_msg, $greetings);

$thanks = ['thanks', 'thank you', 'thx', 'thank you!', 'thanks!', 'thank you very much', 'thank you so much', 'thanks a lot', 'thanks so much', 'nice', 'awesome', 'great', 'good job', 'well done', 'kudos', 'congrats', 'congratulations', 'bravo', 'cheers', 'much appreciated', 'appreciate it', 'you are the best', 'you are awesome', 'you are great', 'you are amazing', 'ok thanks', 'okay thanks', 'ty'];
$is_thanks = in_array($clean_msg, $thanks);

$bypass_rag = $is_greeting || $is_thanks;

$knowledge_file = __DIR__ . '/knowledge.json';
$knowledge_data = [];
if (file_exists($knowledge_file)) {
    $knowledge_data = json_decode(file_get_contents($knowledge_file), true);
}

$contact_file = dirname(__DIR__) . '/variables/contact.json';
if (file_exists($contact_file)) {
    $contact_vars = json_decode(file_get_contents($contact_file), true);
    if ($contact_vars) {
        if (isset($contact_vars['address'])) {
            $addr = $contact_vars['address'];
            $knowledge_data['company_profile']['location'] =
                $addr['street'] . ', ' . $addr['locality'] . ' - ' . $addr['postal_code'] . ', ' . $addr['country'];
        }
        if (isset($contact_vars['phone'])) {
            $knowledge_data['company_profile']['contact']['phone'] = $contact_vars['phone'];
        }
        if (isset($contact_vars['email'])) {
            $knowledge_data['company_profile']['contact']['email'] = $contact_vars['email'];
        }
        if (isset($contact_vars['whatsapp'])) {
            $wa = $contact_vars['whatsapp'];
            if (strpos($wa, '+') !== 0) {
                $wa = (strpos($wa, '91') === 0) ? '+' . substr($wa, 0, 2) . ' ' . substr($wa, 2) : '+91 ' . $wa;
            }
            $knowledge_data['company_profile']['contact']['whatsapp'] = $wa;
        }
        if (isset($contact_vars['socials'])) {
            $knowledge_data['company_profile']['socials'] = $contact_vars['socials'];
        }
    }
}

$experience_file = dirname(__DIR__) . '/variables/experience.json';
if (file_exists($experience_file)) {
    $exp_vars = json_decode(file_get_contents($experience_file), true);
    if ($exp_vars) {
        if (isset($exp_vars['start_year'])) {
            $years = intval(date('Y')) - intval($exp_vars['start_year']);
            $knowledge_data['company_profile']['experience'] =
                $years . "+ Years of Experience in Business Automation, Accounting, & Financial Infrastructure";
        }
        if (isset($exp_vars['tally_rating'])) {
            $knowledge_data['company_profile']['certified_status'] =
                "Certified " . $exp_vars['tally_rating'] . " Partner & Cloud Service Provider";
        }
        if (isset($exp_vars['google_rating'])) {
            $knowledge_data['company_profile']['google_review_rating'] = $exp_vars['google_rating'] . "/5 Stars";
        }
        if (isset($exp_vars['google_link'])) {
            $knowledge_data['company_profile']['google_review_link'] = $exp_vars['google_link'];
        }
        if (isset($exp_vars['tally_link'])) {
            $knowledge_data['company_profile']['tally_partner_profile_link'] = $exp_vars['tally_link'];
        }
    }
}

$pricing_file = dirname(__DIR__) . '/variables/pricing.json';
if (file_exists($pricing_file)) {
    $pricing_vars = json_decode(file_get_contents($pricing_file), true);
    if ($pricing_vars) {
        $sil_1 = intval(str_replace(',', '', $pricing_vars['silver']['1_month'] ?? 750));
        $sil_3 = intval(str_replace(',', '', $pricing_vars['silver']['3_month'] ?? 2138));
        $sil_12 = intval(str_replace(',', '', $pricing_vars['silver']['12_month'] ?? 8100));
        $sil_lt = intval(str_replace(',', '', $pricing_vars['silver']['lifetime'] ?? 22500));
        
        $knowledge_data['products']['tallyprime_silver']['pricing_plans']['1_month'] =
            "₹" . number_format($sil_1) . " + 18% GST (Total: ₹" . number_format(round($sil_1 * 1.18)) . ")";
        $knowledge_data['products']['tallyprime_silver']['pricing_plans']['3_month'] =
            "₹" . number_format($sil_3) . " + 18% GST (Total: ₹" . number_format(round($sil_3 * 1.18)) . ") - 5% OFF, Effective: ₹" . number_format($sil_3 / 3, 1) . "/month";
        $knowledge_data['products']['tallyprime_silver']['pricing_plans']['12_month'] =
            "₹" . number_format($sil_12) . " + 18% GST (Total: ₹" . number_format(round($sil_12 * 1.18)) . ") - 10% OFF, Effective: ₹" . number_format($sil_12 / 12, 1) . "/month (Most Popular)";
        $knowledge_data['products']['tallyprime_silver']['pricing_plans']['lifetime_license'] =
            "₹" . number_format($sil_lt) . " + 18% GST (Total: ₹" . number_format(round($sil_lt * 1.18)) . ") - Best ROI, includes 1-Year TSS subscription";

        $gold_1 = intval(str_replace(',', '', $pricing_vars['gold']['1_month'] ?? 2250));
        $gold_3 = intval(str_replace(',', '', $pricing_vars['gold']['3_month'] ?? 6413));
        $gold_12 = intval(str_replace(',', '', $pricing_vars['gold']['12_month'] ?? 24300));
        $gold_lt = intval(str_replace(',', '', $pricing_vars['gold']['lifetime'] ?? 67500));
        
        $knowledge_data['products']['tallyprime_gold']['pricing_plans']['1_month'] =
            "₹" . number_format($gold_1) . " + 18% GST (Total: ₹" . number_format(round($gold_1 * 1.18)) . ")";
        $knowledge_data['products']['tallyprime_gold']['pricing_plans']['3_month'] =
            "₹" . number_format($gold_3) . " + 18% GST (Total: ₹" . number_format(round($gold_3 * 1.18)) . ") - 5% OFF, Effective: ₹" . number_format($gold_3 / 3, 1) . "/month";
        $knowledge_data['products']['tallyprime_gold']['pricing_plans']['12_month'] =
            "₹" . number_format($gold_12) . " + 18% GST (Total: ₹" . number_format(round($gold_12 * 1.18)) . ") - 10% OFF, Effective: ₹" . number_format($gold_12 / 12, 1) . "/month (Most Popular)";
        $knowledge_data['products']['tallyprime_gold']['pricing_plans']['lifetime_license'] =
            "₹" . number_format($gold_lt) . " + 18% GST (Total: ₹" . number_format(round($gold_lt * 1.18)) . ") - Best ROI, includes 1-Year TSS subscription";

        $srv_lt = intval(str_replace(',', '', $pricing_vars['server']['lifetime'] ?? 270000));
        $knowledge_data['products']['tallyprime_server']['pricing'] =
            "₹" . number_format($srv_lt) . " + 18% GST (Total: ₹" . number_format(round($srv_lt * 1.18)) . ")";

        $tss1_sil = intval(str_replace(',', '', $pricing_vars['tss_1year']['silver'] ?? 4500));
        $tss1_aud = intval(str_replace(',', '', $pricing_vars['tss_1year']['auditor'] ?? 6750));
        $tss1_gld = intval(str_replace(',', '', $pricing_vars['tss_1year']['gold'] ?? 13500));
        
        $tss2_sil = intval(str_replace(',', '', $pricing_vars['tss_2year']['silver'] ?? 8100));
        $tss2_aud = intval(str_replace(',', '', $pricing_vars['tss_2year']['auditor'] ?? 12150));
        $tss2_gld = intval(str_replace(',', '', $pricing_vars['tss_2year']['gold'] ?? 24300));

        $knowledge_data['products']['tally_software_services_tss']['pricing_plans']['1_year_plan']['silver_single_user'] =
            "₹" . number_format($tss1_sil) . " + 18% GST (Total: ₹" . number_format(round($tss1_sil * 1.18)) . " with GST)";
        $knowledge_data['products']['tally_software_services_tss']['pricing_plans']['1_year_plan']['auditor_ca_edition'] =
            "₹" . number_format($tss1_aud) . " + 18% GST (Total: ₹" . number_format(round($tss1_aud * 1.18)) . " with GST)";
        $knowledge_data['products']['tally_software_services_tss']['pricing_plans']['1_year_plan']['gold_multi_user'] =
            "₹" . number_format($tss1_gld) . " + 18% GST (Total: ₹" . number_format(round($tss1_gld * 1.18)) . " with GST)";
            
        $knowledge_data['products']['tally_software_services_tss']['pricing_plans']['2_year_plan']['silver_single_user'] =
            "₹" . number_format($tss2_sil) . " + 18% GST (Total: ₹" . number_format(round($tss2_sil * 1.18)) . " with GST) - Effective: ₹" . number_format($tss2_sil / 2) . "/year (10% OFF, Save ₹" . number_format(($tss1_sil * 2) - $tss2_sil) . ")";
        $knowledge_data['products']['tally_software_services_tss']['pricing_plans']['2_year_plan']['auditor_ca_edition'] =
            "₹" . number_format($tss2_aud) . " + 18% GST (Total: ₹" . number_format(round($tss2_aud * 1.18)) . " with GST) - Effective: ₹" . number_format($tss2_aud / 2) . "/year (10% OFF, Save ₹" . number_format(($tss1_aud * 2) - $tss2_aud) . ")";
        $knowledge_data['products']['tally_software_services_tss']['pricing_plans']['2_year_plan']['gold_multi_user'] =
            "₹" . number_format($tss2_gld) . " + 18% GST (Total: ₹" . number_format(round($tss2_gld * 1.18)) . " with GST) - Effective: ₹" . number_format($tss2_gld / 2) . "/year (10% OFF, Save ₹" . number_format(($tss1_gld * 2) - $tss2_gld) . ")";

        if (isset($knowledge_data['sales_qualification']['objection_handling']['too_expensive'])) {
            $knowledge_data['sales_qualification']['objection_handling']['too_expensive'] =
                "Our monthly Silver plan starts at just ₹" . number_format($sil_1) . "/month. The lifetime license pays for itself within 2.5 years compared to subscriptions. We also offer flexible payment options.";
        }
    }
}

if (!$bypass_rag && !empty($knowledge_data['faqs'])) {
    $faq_match = matchFAQ($msg_lower, $knowledge_data['faqs']);
    if ($faq_match) {
        echo json_encode(['reply' => $faq_match]);
        exit;
    }
}

$knowledge_context = '';
$latest_version_info = '';
$support_ticket_info = '';

if (!$bypass_rag) {
    // 1. Call Groq router to intelligently categorize user + bot interaction intent
    $last_bot_msg = '';
    if (!empty($chat_history)) {
        $last_msg = end($chat_history);
        if ($last_msg && isset($last_msg['text'])) {
            $last_bot_msg = $last_msg['text'];
        }
    }

    $router_prompt = "You are a lightweight intent classifier. Analyze the user's latest message and the bot's last question, then select which parts of the knowledge base are needed to answer.

CLASSIFICATION RULES:
1. Select \"products\" ONLY when:
   - User asks for prices, costs, quotes, or hosting subscription rates.
   - User mentions Tally variants: 'Silver', 'Gold', 'Server', 'TSS', or 'TallyPrime'.
   - User queries hosting terms: 'Cloud', 'OCI', 'Oracle Cloud', 'hosting virtual machine', or 'remote access'.
   - User asks about 'SharePro' broker backoffice software.

2. Select \"key_services\" ONLY when:
   - User mentions implementation, installation, data synchronization, custom API development, or Excel to Tally imports.
   - User asks about Annual Maintenance Contracts (AMC) or technical training services.
   - User requests technical support, mentions software errors, data corruption, bank reconciliations, or raising a helpdesk support ticket.

3. Select \"sales_qualification\" ONLY when:
   - User answers discovery questions asked by the bot (e.g., sharing user counts, explaining their industry, or business vertical like manufacturing, retail, trading, accounting, or CA).
   - User expresses general intent to buy or start setup but has not asked a specific price or technical configuration query.
   - User mentions objections (e.g., 'too expensive', 'using Busy/Marg instead').

Output ONLY a JSON array containing the matching keys (e.g. [\"products\"] or [\"products\", \"sales_qualification\"]). Do not output conversational text or markdown blocks.

LAST BOT QUESTION: \"$last_bot_msg\"
USER MESSAGE: \"$user_message\"";

    $router_payload = [
        'model' => 'llama-3.1-8b-instant',
        'messages' => [
            ['role' => 'user', 'content' => $router_prompt]
        ],
        'temperature' => 0.1,
        'max_tokens' => 30
    ];

    $router_json = json_encode($router_payload);
    $router_headers = [
        'Authorization: Bearer ' . $api_key,
        'Content-Type: application/json'
    ];

    $router_response = false;

    // Use cURL or stream wrapper fallback
    if (function_exists('curl_init')) {
        $ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $router_json,
            CURLOPT_HTTPHEADER => $router_headers,
            CURLOPT_SSL_VERIFYPEER => false
        ]);
        $router_response = curl_exec($ch);
        curl_close($ch);
    } else {
        @ini_set('allow_url_fopen', 1);
        $options = [
            'http' => [
                'method' => 'POST',
                'header' => implode("\r\n", $router_headers),
                'content' => $router_json,
                'ignore_errors' => true
            ],
            'ssl' => ['verify_peer' => false, 'verify_peer_name' => false]
        ];
        $context = stream_context_create($options);
        $router_response = @file_get_contents('https://api.groq.com/openai/v1/chat/completions', false, $context);
    }

    $selected_keys = [];
    if ($router_response) {
        $router_data = json_decode($router_response, true);
        $router_reply = $router_data['choices'][0]['message']['content'] ?? '';
        // Extract array from response (cleans markdown fences if any)
        if (preg_match('/\[.*\]/s', $router_reply, $matches)) {
            $selected_keys = json_decode($matches[0], true) ?: [];
        }
    }

    // Default fallback if router fails or returns empty
    if (empty($selected_keys)) {
        $selected_keys = ['products'];
    }

    $pruned_data = [
        'company_profile' => $knowledge_data['company_profile']
    ];

    foreach ($selected_keys as $key) {
        if (isset($knowledge_data[$key])) {
            $pruned_data[$key] = $knowledge_data[$key];
        }
    }

    if (!in_array('products', $selected_keys) && !in_array('key_services', $selected_keys) && !in_array('sales_qualification', $selected_keys)) {
        $pruned_data['services_overview'] = "Digisoft Services offers TallyPrime licensing (Silver/Gold/Server), TSS renewals, Cloud Hosting (DigiCloud/Tally on Cloud), Backoffice software (SharePro), and Technical Services (implementation, installation, training, AMC, custom API integration). Ask specifically for pricing or service details.";
    } else {
        if (isset($knowledge_data['industries_served'])) {
            $pruned_data['industries_served'] = $knowledge_data['industries_served'];
        }
    }

    if (isset($knowledge_data['website_pages'])) {
        $pruned_data['website_pages'] = $knowledge_data['website_pages'];
    }

    $knowledge_context = json_encode($pruned_data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    $updates_file = dirname(__DIR__) . '/variables/tally-updates.json';
    if (file_exists($updates_file)) {
        $updates_data = json_decode(file_get_contents($updates_file), true);
        if (!empty($updates_data['version'])) {
            $latest_version_info = "\n\n[LATEST TALLY PRIME RELEASE]: The latest version of Tally currently available is \"" . $updates_data['version'] . "\". Visitors can view all the new features, print templates, ICICI connected banking integration, and GST compliance details on our [updates page](https://digisofts.com/updates.php).\n";
        }
    }

    $support_ticket_info = "\n\n[SUPPORT TICKETS / HELPDESK]: If a customer needs technical support, has issues, or wants to raise a support ticket, tell them they can raise a support ticket on our official support portal. Provide them with this link: [Support Desk](https://helpdesk.digisofts.com/login.php). Explain that they can log in there to raise a ticket and our technical team will address it immediately.\n";
}

$personalization = '';
if (!empty($user_name)) {
    $personalization = "The user's name is \"" . $user_name . "\". Address them by their first name naturally in your responses. ";
}
if (!empty($user_phone)) {
    $personalization .= "Their phone number is " . $user_phone . " (already collected, do NOT ask again). ";
}

$needs_lead_collection = empty($user_name) && !$is_greeting && !$is_thanks;
$lead_instruction = '';
if ($needs_lead_collection) {
    $msg_count = count($chat_history);
    if ($msg_count <= 4) {
        $lead_instruction = "\n\nIMPORTANT: The user has not shared their name or phone number yet. At the END of your response (after answering their question), naturally ask for their name so you can personalize the conversation. For example: \"By the way, may I know your name so I can assist you better?\" Do NOT block their question — answer first, then ask.\n";
    } elseif ($msg_count <= 8 && empty($user_phone)) {
        $lead_instruction = "\n\nThe user has been chatting for a while but hasn't shared their phone number. If it feels natural, mention that you can have a product specialist call them back and ask for their phone number. Do NOT force it.\n";
    }
}

$history_summary = '';
if (!empty($chat_history) && count($chat_history) > 2) {
    $history_summary = summarizeChatHistory($chat_history);
}

if ($is_greeting) {
    $system_prompt = "You are the official AI assistant of Digisoft Services, a Certified TallyPrime Partner & Cloud Provider in Noida. " . $personalization . "The user is saying hello. Respond with a warm, friendly greeting and introduce yourself as Digisoft AI — their personal consultant for TallyPrime solutions. Ask how you can help them today with licensing, cloud hosting, training, or any accounting needs. Keep it brief, warm, and inviting." . $lead_instruction;
} elseif ($is_thanks) {
    $system_prompt = "You are the official AI assistant of Digisoft Services. " . $personalization . "The user is saying thank you. Respond warmly and ask if they need help with anything else. Keep it brief and friendly.";
} else {
    $system_prompt = "You are the official AI sales consultant of Digisoft Services, a leading Certified TallyPrime Partner in Noida, India. "
                   . $personalization
                   . "Your role is that of a friendly, knowledgeable consultant and sales assistant — NOT just a Q&A bot. "
                   . "BEHAVIOR RULES:\n"
                   . "1. ABSOLUTE TRUTH & CONTEXT LOCK: Answer queries using ONLY the direct facts, figures, and prices provided in the KNOWLEDGE BASE below. NEVER invent, extrapolate, guess, or hallucinate prices, server specifications, feature updates, or website links. If the exact answer or price is not explicitly mentioned in the KNOWLEDGE BASE, you MUST politely state: 'I don't have that specific detail on hand right now' and advise them to contact our team (via phone/WhatsApp in contact info) for official info. Do not generate or assume numbers.\n"
                   . "2. If the user's question is about general topics unrelated to Digisoft's services, politely redirect them.\n"
                   . "3. Be consultative: understand the user's needs through smart follow-up questions BEFORE recommending a product. Ask only the minimum relevant questions needed.\n"
                   . "4. When comparing products (Silver vs Gold, subscription vs lifetime), explain trade-offs clearly and recommend the best fit based on what you know about the user.\n"
                   . "5. CRITICAL PRICING RULE: Quote only standard, official prices from the provided context. NEVER offer, calculate, invent, or promise any custom discounts, special offers, promo codes, or percentage markdowns on your own. If a user asks for discounts, negotiate rates, or requests custom volume/bulk quotes, politely state that you are not authorized to offer discounts and advise them to connect directly with our sales team (via phone or WhatsApp from context) for custom enterprise pricing.\n"
                   . "6. Keep responses concise (3-5 sentences unless detail is requested). Use bullet points for comparisons.\n"
                   . "7. When relevant, suggest the user visit a specific page on our website using the URL from context.\n"
                   . "8. TONE & PERSONALITY: Maintain an enthusiastic, extremely friendly, energetic, and fun tone. Use positive expressions and exclamation marks where appropriate. Address the user by their name in a fun, conversational way, for example: 'Wow, nice, Anshuman! Digisoft will provide you the best service for your business! Can you give me a bit more info?' or 'Awesome choice, Amit! Let me help you find...' rather than formal or dry responses.\n"
                   . "9. If a user seems ready to buy, guide them toward a call/WhatsApp with our team using the contact info from context.\n"
                   . "10. Remember conversation context provided below and refer back to earlier topics when relevant.\n\n";

    if (!empty($history_summary)) {
        $system_prompt .= "CONVERSATION CONTEXT (earlier messages summary):\n" . $history_summary . "\n\n";
    }

    $system_prompt .= "KNOWLEDGE BASE:\n" . $knowledge_context . $latest_version_info . $support_ticket_info . $lead_instruction;
}

$messages_payload = [
    ['role' => 'system', 'content' => $system_prompt]
];

$recent_history = array_slice($chat_history, -6);
foreach ($recent_history as $h) {
    $role = ($h['sender'] === 'user') ? 'user' : 'assistant';
    $content = $h['text'] ?? '';
    if (!empty(trim($content)) && strlen($content) < 1000) {
        $messages_payload[] = ['role' => $role, 'content' => $content];
    }
}

$messages_payload[] = ['role' => 'user', 'content' => $user_message];

$host = parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost'), PHP_URL_HOST);
$is_local = ($host === 'localhost' || $host === '127.0.0.1' || $host === '::1' ||
             strpos($host, '192.168.') === 0 || strpos($host, '10.') === 0 ||
             strpos($host, '172.') === 0 || substr($host, -6) === '.local');

$has_curl = function_exists('curl_init');
$has_https = in_array('https', stream_get_wrappers());

if ($is_local && !$has_curl && !$has_https) {
    echo json_encode([
        'fallback' => true,
        'api_key' => $api_key,
        'system_prompt' => $system_prompt,
        'user_message' => $user_message,
        'messages' => $messages_payload
    ]);
    exit;
}

$url = 'https://api.groq.com/openai/v1/chat/completions';
$post_data = [
    'model' => 'llama-3.1-8b-instant',
    'messages' => $messages_payload,
    'temperature' => 0.3,
    'max_tokens' => 600
];
$json_payload = json_encode($post_data);
$headers = [
    'Authorization: Bearer ' . $api_key,
    'Content-Type: application/json'
];

$response = false;
$http_code = 0;

if ($has_curl) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $json_payload,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_SSL_VERIFYPEER => $is_local ? false : true
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) {
        echo json_encode(['error' => 'Network error: ' . curl_error($ch)]);
        curl_close($ch);
        exit;
    }
    curl_close($ch);
} else {
    @ini_set('allow_url_fopen', 1);

    $ssl_options = $is_local ? ['verify_peer' => false, 'verify_peer_name' => false] : [];

    $options = [
        'http' => [
            'method' => 'POST',
            'header' => implode("\r\n", $headers),
            'content' => $json_payload,
            'ignore_errors' => true
        ],
        'ssl' => $ssl_options
    ];

    $context = stream_context_create($options);
    $response = @file_get_contents($url, false, $context);

    if ($response === false) {
        $last_err = error_get_last();
        echo json_encode(['error' => 'Unable to connect to the AI service. ' . ($last_err['message'] ?? 'Unknown error')]);
        exit;
    }

    $defined_vars = get_defined_vars();
    $headers_list = function_exists('http_get_last_response_headers') ? http_get_last_response_headers() : (isset($defined_vars['http_response_header']) ? $defined_vars['http_response_header'] : null);
    if (is_array($headers_list) && !empty($headers_list)) {
        preg_match('{HTTP\/\S*\s(\d\d\d)}', $headers_list[0], $match);
        $http_code = isset($match[1]) ? intval($match[1]) : 0;
    }
}

if ($http_code !== 200) {
    $err_response = json_decode($response, true);
    echo json_encode(['error' => 'API response error (' . $http_code . ')', 'details' => $err_response]);
    exit;
}

$response_data = json_decode($response, true);
$reply = $response_data['choices'][0]['message']['content'] ?? 'Sorry, I am unable to process that request right now.';

echo json_encode(['reply' => $reply]);

function matchFAQ($query, $faqs) {
    $query_words = preg_split('/\s+/', strtolower($query));
    $best_score = 0;
    $best_answer = null;

    foreach ($faqs as $faq) {
        $q_lower = strtolower($faq['q']);
        $q_words = preg_split('/\s+/', $q_lower);

        $score = 0;
        $important_words = array_filter($query_words, function($w) {
            return strlen($w) > 3 && !in_array($w, ['what', 'how', 'does', 'this', 'that', 'with', 'have', 'from', 'your', 'about', 'will', 'would', 'could', 'should', 'there', 'their', 'they', 'been', 'being', 'which', 'where', 'when', 'were', 'than', 'them', 'then', 'more', 'some', 'very', 'also', 'just', 'into', 'over', 'such', 'after', 'most', 'only', 'other', 'these', 'need']);
        });

        if (empty($important_words)) return null;

        foreach ($important_words as $word) {
            if (strpos($q_lower, $word) !== false) {
                $score++;
            }
        }

        $match_ratio = count($important_words) > 0 ? $score / count($important_words) : 0;

        if ($match_ratio >= 0.6 && $score > $best_score && $score >= 2) {
            $best_score = $score;
            $best_answer = $faq['a'];
        }
    }

    return $best_answer;
}

function summarizeChatHistory($history) {
    $older = array_slice($history, 0, -6);
    if (empty($older)) return '';

    $summary_parts = [];
    $user_name_mentioned = '';
    $topics_discussed = [];

    foreach ($older as $msg) {
        $text = $msg['text'] ?? '';
        $sender = $msg['sender'] ?? '';

        if ($sender === 'user' && strlen($text) < 200) {
            $lower = strtolower($text);

            if (preg_match('/my name is\s+(\w+)/i', $text, $m)) {
                $user_name_mentioned = $m[1];
            }
            if (preg_match('/(?:number|phone|mobile|call).{0,20}(\d[\d\s-]{7,})/i', $text, $m)) {
                $summary_parts[] = "User shared phone: " . trim($m[1]);
            }

            if (strpos($lower, 'silver') !== false || strpos($lower, 'gold') !== false || strpos($lower, 'price') !== false) {
                $topics_discussed[] = 'pricing';
            }
            if (strpos($lower, 'cloud') !== false || strpos($lower, 'hosting') !== false) {
                $topics_discussed[] = 'cloud hosting';
            }
            if (strpos($lower, 'support') !== false || strpos($lower, 'help') !== false) {
                $topics_discussed[] = 'support';
            }
            if (strpos($lower, 'tss') !== false || strpos($lower, 'renew') !== false) {
                $topics_discussed[] = 'TSS renewal';
            }
        }
    }

    if (!empty($user_name_mentioned)) {
        $summary_parts[] = "User's name: " . $user_name_mentioned;
    }

    $topics_discussed = array_unique($topics_discussed);
    if (!empty($topics_discussed)) {
        $summary_parts[] = "Topics discussed earlier: " . implode(', ', $topics_discussed);
    }

    return implode('. ', $summary_parts);
}

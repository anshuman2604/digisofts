<?php
// Centralized configuration loader for variables in the variables/ folder

$variables_dir = __DIR__ . '/../variables/';

// 1. Load Experience & Installations
$experience_file = $variables_dir . 'experience.json';
if (file_exists($experience_file)) {
    $experience_data = json_decode(file_get_contents($experience_file), true);
    $start_year = isset($experience_data['start_year']) ? intval($experience_data['start_year']) : 2011;
    $years_experience = date('Y') - $start_year;
    $successful_installations = isset($experience_data['installations']) ? $experience_data['installations'] : '2000+';
    $tally_rating = isset($experience_data['tally_rating']) ? $experience_data['tally_rating'] : '3-Star Partner';
    $google_rating = isset($experience_data['google_rating']) ? $experience_data['google_rating'] : '4.9';
    $tally_link = isset($experience_data['tally_link']) ? $experience_data['tally_link'] : 'https://tallysolutions.com/partners/digisoft-services/';
    $google_link = isset($experience_data['google_link']) ? $experience_data['google_link'] : 'https://share.google/snb6AYzTJtVNhJwbJ';
} else {
    $years_experience = date('Y') - 2011;
    $successful_installations = '2000+';
    $tally_rating = '3-Star Partner';
    $google_rating = '4.9';
    $tally_link = 'https://tallysolutions.com/partners/digisoft-services/';
    $google_link = 'https://share.google/snb6AYzTJtVNhJwbJ';
}

// Extract numeric portion of installations for counter scripts
$installations_num = intval(preg_replace('/[^0-9]/', '', $successful_installations));
if ($installations_num <= 0) {
    $installations_num = 2000;
}

// 2. Load Digisoft Team Contacts from Data Folder
$digisoft_contacts_file = __DIR__ . '/../data/digisoft/contacts.json';
if (file_exists($digisoft_contacts_file)) {
    $team = json_decode(file_get_contents($digisoft_contacts_file), true) ?: [];
} else {
    $team = [];
}

// 3. Load Contact Details
$contact_file = $variables_dir . 'contact.json';
if (file_exists($contact_file)) {
    $contact = json_decode(file_get_contents($contact_file), true);
} else {
    $contact = [
        "phone" => "+91 96505 31116",
        "phone_link" => "tel:+919650531116",
        "email" => "connect@digisofts.com",
        "whatsapp" => "919953003900",
        "address" => [
            "street" => "C-712, KLJ, Noida One, Sector 62",
            "locality" => "Noida",
            "postal_code" => "201309",
            "country" => "IN",
            "latitude" => 28.613147,
            "longitude" => 77.361955
        ],
        "socials" => [
            "facebook" => "https://www.facebook.com/TallyeInvoice",
            "linkedin" => "https://www.linkedin.com/company/digisoftservices/",
            "instagram" => "https://www.instagram.com/digisoft_services/",
            "youtube" => "https://www.youtube.com/@digisoftservices"
        ]
    ];
}

// 4. Load Pricing Details
$pricing_file = $variables_dir . 'pricing.json';
if (file_exists($pricing_file)) {
    $pricing = json_decode(file_get_contents($pricing_file), true);
} else {
    $pricing = [
        "silver" => [
            "1_month" => "750",
            "3_month" => "2,138",
            "12_month" => "8,100",
            "lifetime" => "22,500"
        ],
        "gold" => [
            "1_month" => "2,250",
            "3_month" => "6,413",
            "12_month" => "24,300",
            "lifetime" => "67,500"
        ],
        "server" => [
            "lifetime" => "2,70,000"
        ],
        "tss_1year" => [
            "silver" => "4,500",
            "auditor" => "6,750",
            "gold" => "13,500"
        ],
        "tss_2year" => [
            "silver" => "8,100",
            "auditor" => "12,150",
            "gold" => "24,300"
        ]
    ];
}
?>

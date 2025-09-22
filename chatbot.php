<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_input = strtolower(trim($_POST["user_input"]));

    // Define patterns properly
    $patterns = [
        // General greetings
        [
            "keywords" => ["hello", "hi", "good morning", "good afternoon"],
            "response" => "Hi there! How can I assist you today?"
        ],
        [
            "keywords" => ["how are you", "kumusta", "kamusta"],
            "response" => "I’m just a bot, but I’m here to help you anytime!"
        ],
        [
            "keywords" => ["what is your name", "who are you", "sino ka", "ano pangalan mo"],
            "response" => "I'm <b>AbuczzieBot</b>, the most handsome AI 🤖👉☝️"
        ],

        // 📌 Suggestion Question 1: Guidance Counselor
        [
            "keywords" => ["guidance counselor", "talk to guidance counselor", "who is the counselor"],
            "response" => "👩‍🏫 Our Guidance Counselor is <b>Ms. Santos</b>. You can visit her office anytime during working hours."
        ],

        // 📌 Suggestion Question 2: Office Hours
        [
            "keywords" => ["office hours", "guidance office hours", "schedule", "bukas ang guidance"],
            "response" => "🕒 The Guidance Office is open from <b>8:00 AM to 5:00 PM, Monday to Friday</b>."
        ],

        // 📌 Suggestion Question 3: Feeling stressed
        [
            "keywords" => ["stressed", "stress", "i feel stressed", "pagod ako"],
            "response" => "💙 It’s okay to feel stressed sometimes. You can visit the Guidance Office for counseling, or try simple self-care like breathing exercises, talking to a friend, and resting."
        ],

        // 📌 Suggestion Question 4: Certificate request
        [
            "keywords" => ["certificate", "good moral", "request certificate", "certificate of good moral"],
            "response" => "📄 To request a certificate, kindly proceed to the Guidance Office and fill out the request form. Processing usually takes 2-3 working days."
        ],

        // 📌 Suggestion Question 5: Location
        [
            "keywords" => ["where is the guidance office", "guidance office location", "saan ang guidance"],
            "response" => "📍 The Guidance Office is located at the ground floor, near the Registrar’s Office."
        ],

        // Other useful guidance Q&A
        [
            "keywords" => ["lost id", "replace id", "na wala id", "how to get new id"],
            "response" => "🆔 For lost IDs, please visit the Registrar’s Office to request a replacement. Don’t forget to bring an affidavit of loss."
        ],
        [
            "keywords" => ["bullying", "help bullying", "report bullying", "inaapi"],
            "response" => "🚨 If you are experiencing or witnessing bullying, please report it immediately to the Guidance Office. You are not alone, we are here to help!"
        ],
        [
            "keywords" => ["scholarship", "available scholarship", "requirements for scholarship"],
            "response" => "🎓 Scholarship applications are handled at the Scholarship Office, but the Guidance Office can assist you with requirements and recommendation letters."
        ],
        [
            "keywords" => ["clearance", "guidance clearance", "need clearance"],
            "response" => "✅ Guidance Office clearance can be requested during clearance week. Please settle any pending guidance-related matters first."
        ],

        // Polite responses
        [
            "keywords" => ["thank you", "thanks", "salamat"],
            "response" => "You’re very welcome! 😊"
        ],
        [
            "keywords" => ["bye", "goodbye", "see you", "alis na ako"],
            "response" => "Goodbye! Take care! 👋"
        ]
    ];

    $response = "❓ Sorry, I didn’t quite get that. Can you ask in another way?";

    // Loop through all patterns
    foreach ($patterns as $pattern) {
        foreach ($pattern["keywords"] as $word) {
            if (strpos($user_input, $word) !== false) {
                $response = $pattern["response"];
                break 2; // stop searching after match
            }
        }
    }

    echo $response;
}
?>

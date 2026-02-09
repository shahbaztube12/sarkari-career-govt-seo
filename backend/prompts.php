<?php
// backend/prompts.php

function get_scan_prompt() {
    return "You are monitoring official government recruitment websites.
Only read textual notices and links.
Ignore ads, banners, images, or third-party references.
Identify any new notice, update, or date change.
Return only factual information.";
}

function get_format_prompt($raw_text) {
    return "Convert the official notice below into original, simple, and clear informational text.
Do not copy sentences. Do not exaggerate. Use neutral government-information tone.
Structure the content into JSON format with these exact keys:
{
    \"title\": \"...\",
    \"short_intro\": \"... (2 lines)\",
    \"important_dates\": \"...\",
    \"vacancy_info\": \"...\",
    \"eligibility\": \"...\",
    \"category\": \"Choose one: Latest Job, Result, Admit Card, Answer Key, Admission\"
}

Official Notice Text:
" . $raw_text;
}
?>

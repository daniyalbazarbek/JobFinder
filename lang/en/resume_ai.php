<?php

return [
    'title' => 'Autofill with AI',
    'hint' => 'Choose a PDF up to 5 MB (first 20 pages). Only found facts will be filled. Review before saving.',
    'consent' => 'I consent to sending this resume text to the configured AI provider for autofill.',
    'action' => 'Fill from PDF',
    'loading' => 'Reading resume…',
    'done' => 'Found information added. Review the form before saving.',
    'empty' => 'No new information found. Existing fields were left unchanged.',
    'error' => 'Autofill failed. Please try again later.',
    'select' => 'Choose a PDF and confirm consent.',
    'extractor_unavailable' => 'PDF reader unavailable. The administrator needs to install poppler-utils.',
    'pdf_unreadable' => 'Cannot read PDF. Check the file and ensure it is not password protected.',
    'pdf_no_text' => 'No text in PDF. Upload a text-based PDF instead of a scan or photo.',
    'ai_invalid' => 'AI could not parse this resume. Try another PDF or complete the form manually.',
    'currency_empty' => 'Not specified',
];

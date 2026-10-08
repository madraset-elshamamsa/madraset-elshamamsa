<?php
// Resolve the registered identity by canonical URL; IDs are allocated by migration.
$articleCanonicalUrl = 'https://madraset-elshamamsa.com/articles/Ma3lomat/ExodusJourney.php';
$ma3lomaStylesheets = [
    'https://use.fontawesome.com/releases/v6.5.1/css/all.css',
    'https://assets.madraset-elshamamsa.com/static-js-css/articles/Ma3lomat/assets/exodus-journey/tour.css',
];
$ma3lomaScripts = [
    'https://assets.madraset-elshamamsa.com/static-js-css/articles/Ma3lomat/assets/exodus-journey/tour.js',
];
// The shared template emits a comment before startup; buffer it so CSP/404 headers work.
ob_start();
require __DIR__ . '/ma3lomaGeneration/generate-ma3loma.php';
ob_end_flush();

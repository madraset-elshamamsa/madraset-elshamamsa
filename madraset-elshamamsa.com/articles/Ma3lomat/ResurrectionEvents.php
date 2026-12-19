<?php

$ma3lomaCanonicalUrl = 'https://madraset-elshamamsa.com/articles/Ma3lomat/ResurrectionEvents.php';
$ma3lomaRenderBody = static function (): void {
    require __DIR__ . '/ma3lomaGeneration/resurrection-events-body.php';
};

// The shared template outputs a comment before article lookup. Buffer it so a missing row can return 404.
ob_start();
require __DIR__ . '/ma3lomaGeneration/generate-ma3loma.php';
ob_end_flush();

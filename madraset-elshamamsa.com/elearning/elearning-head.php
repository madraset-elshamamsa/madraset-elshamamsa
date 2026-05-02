<head>
    <!-- Generic head includes (meta charset, favicon, CSS bundles, analytics) -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>

    <?php
    // Page-specific SEO meta — set by each page before including this file
    // Expected variables: $pageTitle, $pageDescription, $pageCanonicalUrl, $pageImageUrl
    // For breadcrumb: $libraryContainer = "Elearning", $pageShortTitle = "..."
    $pageTitle       = $pageTitle       ?? 'المدرسة الإلكترونية | مدرسة شمامسة مار أفرام السرياني';
    $pageDescription = $pageDescription ?? 'تعلّم الطقس والألحان الكنسية القبطية بشكل تفاعلي';
    $pageCanonicalUrl = $pageCanonicalUrl ?? 'https://madraset-elshamamsa.com/elearning/';
    $pageImageUrl    = $pageImageUrl    ?? 'https://madraset-elshamamsa.com/apple-touch-icon.png';
    ?>

    <!-- Title -->
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta property="og:title"       content="<?php echo htmlspecialchars($pageTitle); ?>" />

    <!-- Description -->
    <meta name="description"        content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription); ?>">

    <!-- Canonical / OG URL -->
    <link rel="canonical"           href="<?php echo htmlspecialchars($pageCanonicalUrl); ?>" />
    <meta property="og:url"         content="<?php echo htmlspecialchars($pageCanonicalUrl); ?>" />

    <!-- OG Image -->
    <meta property="og:image"       content="<?php echo htmlspecialchars($pageImageUrl); ?>" />

    <!-- LMS-specific stylesheet -->
    <link rel="stylesheet" href="https://madraset-elshamamsa.com/elearning/css/elearning.css" />
</head>

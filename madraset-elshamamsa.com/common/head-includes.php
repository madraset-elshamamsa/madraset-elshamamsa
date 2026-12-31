<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/php/security_helpers/csrf.php";
if (!isset($skipCookie) || !$skipCookie) {
    CSRF::init();
}
require_once $_SERVER['DOCUMENT_ROOT'] . "/common/vite.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/common/canonical.php";

echo '
<!-- Parts that must be included -->
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
<meta http-equiv="x-ua-compatible" content="ie=edge" />
<meta http-equiv="Cache-control" content="public">

<!-- Icon, thanks to https://realfavicongenerator.net/-->
<!-- See https://stackoverflow.com/questions/46688663/what-is-the-difference-between-favicon-and-image -->
<!-- Not sure this is needed, to check removing it if the loading time is high -->
<link rel="apple-touch-icon" sizes="180x180" href="https://madraset-elshamamsa.com/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="https://madraset-elshamamsa.com/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="https://madraset-elshamamsa.com/favicon-16x16.png">
<link rel="mask-icon" href="https://madraset-elshamamsa.com/safari-pinned-tab.svg" color="#2b5797">
<meta name="msapplication-TileColor" content="#2b5797">
<meta name="theme-color" content="#2b5797">
<link rel="icon" href="https://madraset-elshamamsa.com/favicon.ico" type="image/x-icon" />
<link rel="manifest" href="https://madraset-elshamamsa.com/manifest.json"/>';

// iOS matches startup PNGs by logical screen dimensions, scale, and orientation.
$iphoneStartupSizes = [
    [375, 667, 2],
    [360, 780, 3],
    [375, 812, 3],
    [390, 844, 3],
    [393, 852, 3],
    [402, 874, 3],
    [420, 912, 3],
    [428, 926, 3],
    [430, 932, 3],
    [440, 956, 3],
    [466, 678, 3],
    [626, 890, 3],
];
foreach ($iphoneStartupSizes as [$width, $height, $scale]) {
    printf(
        "\n" . '<link rel="apple-touch-startup-image" href="https://assets.madraset-elshamamsa.com/images/pwa/startup/iphone-%dx%d-v2.png" media="(device-width: %dpx) and (device-height: %dpx) and (-webkit-device-pixel-ratio: %d) and (orientation: portrait)">',
        $width * $scale,
        $height * $scale,
        $width,
        $height,
        $scale
    );
}

// Pages that show one database record have it loaded before the head.
// $la7nData is last because hymn reflections load the hymn beside the article.
$canonicalRecord = $articleData ?? $cartoonData ?? $sefrData ?? $la7nData ?? null;
printf(
    "\n" . '<link rel="canonical" href="%s">' . "\n",
    htmlspecialchars(
        $pageCanonicalUrl ?? site_canonical_url(
            $_SERVER['SCRIPT_NAME'],
            $_GET,
            is_array($canonicalRecord) ? ($canonicalRecord['URL'] ?? null) : null,
            $_SERVER['DOCUMENT_ROOT']
        ),
        ENT_QUOTES
    )
);

echo csrf_meta('default');

vite_head_tags();


echo '
<!-- Theme bootstrap (inline to prevent FOUC before Vite bundle loads) -->
<script>
(function () {
  var storageKey = "madraset-theme";
  var themeAttr = "data-mdb-theme";
  var theme = localStorage.getItem(storageKey);

  if (theme !== "light" && theme !== "dark") {
    theme = window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches
      ? "dark"
      : "light";
  }

  document.documentElement.setAttribute(themeAttr, theme);
  document.documentElement.setAttribute("data-bs-theme", theme);
})();
</script>
';

if (empty($skipPageAnalytics)) {
    echo '
<!-- Google Analytics (GA4) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-3SSQY9N684"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag(\'js\', new Date());
  gtag(\'config\', \'G-3SSQY9N684\', {
    allow_google_signals: false,
    allow_ad_personalization_signals: false
  });
</script>
';
}

echo '
<!--FB share-->
<script type="application/ld+json">
    {
      "@context": "http://schema.org",
      "@type": "School",
      "name": "مدرسة شمامسة مار أفرام السرياني",
      "url": "https://madraset-elshamamsa.com",
      "logo": "https://dl.dropbox.com/s/n2s2rkuqiq9hzfy/Logo%202%20copy.JPG",
      "sameAs": [
        "https://www.facebook.com/shamamsaMEF/"
      ]
    }
</script>
';
?>

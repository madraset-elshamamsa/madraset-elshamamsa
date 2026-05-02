<?php

function isViteDevMode() {
    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
    // Matches localhost, 127.0.0.1, and Laragon-style custom domains (*.test)
    return strpos($host, 'localhost') !== false
        || strpos($host, '127.0.0.1') !== false
        || substr($host, -5) === '.test';
}

function getViteManifest() {
    static $manifest = null;
    if ($manifest === null) {
        $manifestPath = $_SERVER['DOCUMENT_ROOT'] . '/build/manifest.json';
        if (file_exists($manifestPath)) {
            $manifest = json_decode(file_get_contents($manifestPath), true);
        } else {
            $manifest = [];
        }
    }
    return $manifest;
}

function vite_head_tags() {
    if (isViteDevMode()) {
        // In dev mode, Vite injects CSS via the client script for HMR, so we load the Vite client
        echo '<script type="module" src="http://localhost:5173/@vite/client"></script>' . "\n";
    } else {
        // In prod mode, load the bundled CSS from the CDN using the manifest
        $manifest = getViteManifest();
        if (isset($manifest['frontend/app.js']['css'][0])) {
            $cssFile = $manifest['frontend/app.js']['css'][0];
            $sharedViteCssUrl = 'https://assets.madraset-elshamamsa.com/static-js-css/' . $cssFile;
            echo '<link rel="stylesheet" href="' . $sharedViteCssUrl . '" />' . "\n";
        } else {
            // Fallback to hardcoded URL if manifest is missing or malformed
            echo '<link rel="stylesheet" href="https://assets.madraset-elshamamsa.com/static-js-css/app-XnIjr7Kh.css" />' . "\n";
        }
    }
}

function vite_body_tags() {
    if (isViteDevMode()) {
        // In dev mode, load the raw app snippet from the local Vite server
        echo '<script type="module" src="http://localhost:5173/frontend/app.js"></script>' . "\n";
    } else {
        // In prod mode, load the bundled JS from the CDN using the manifest
        $manifest = getViteManifest();
        if (isset($manifest['frontend/app.js']['file'])) {
            $jsFile = $manifest['frontend/app.js']['file'];
            $sharedViteJsUrl = 'https://assets.madraset-elshamamsa.com/static-js-css/' . $jsFile;
            echo '<script type="module" src="' . $sharedViteJsUrl . '" crossorigin="anonymous"></script>' . "\n";
        } else {
            // Fallback hardcoded if manifest is missing or malformed
            echo '<script type="module" src="https://assets.madraset-elshamamsa.com/static-js-css/app-n_A37LeM.js" crossorigin="anonymous"></script>' . "\n";
        }
    }
}
?>

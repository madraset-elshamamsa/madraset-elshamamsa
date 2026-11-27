<?php
$pwaInstallPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
if (empty($pwaRenderingPublicCopy) ):
    require_once dirname(__DIR__) . '/pwa/public-routes.php';
    $pwaInstallRoute = pwa_resolve_route($pwaInstallPath);
    if (($pwaInstallRoute[2] ?? null) === 'reading' && (int) http_response_code() < 400): ?>
        <div class="container mt-4 d-print-none" data-pwa-install-panel hidden>
            <div class="note note-info mb-0 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                <p class="mb-0 fw-semibold text-body">عاجبك الموقع و حابب تنزّل التطبيق على جهازك؟</p>
                <button type="button" class="btn btn-primary flex-shrink-0" data-pwa-install hidden>
                    نزّل التطبيق <i class="fas fa-download fa-lg ms-1" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    <?php endif;
endif;
?>
<footer class="small pt-4 mt-3 text-white" id="commonPageFooter" style="background-color: #0a4275;">
    <!-- Footer Elements -->
    <div>
        <!-- Social buttons -->

        <ul class="list-unstyled list-inline text-center">
            <li class="list-inline-item">
                <a class="btn btn-primary btn-lg btn-floating lift-landkit" role="button"
                    href="https://facebook.com/shamamsaMEF/" aria-label="Facebook">
                    <i class="fab fa-lg fa-facebook-f"> </i>
                </a>
            </li>
            <li class="list-inline-item">
                <a class="btn btn-danger btn-lg btn-floating lift-landkit" role="button"
                    href="https://www.youtube.com/c/MadrasetElShamamsa" aria-label="Youtube">
                    <i class="fab fa-lg fa-youtube"> </i>
                </a>
            </li>
            <li class="list-inline-item">
                <a class="btn btn-info btn-lg btn-floating lift-landkit" role="button"
                    href="mailto:contactus@madraset-elshamamsa.com" aria-label="Email">
                    <i class="fas fa-lg fa-envelope"> </i>
                </a>
            </li>
            <li class="list-inline-item">
                <a class="btn btn-dark btn-lg btn-floating lift-landkit" role="button" href="https://x.com/shamamsaMEF"
                    aria-label="X / Twitter">
                    <i class="fab fa-lg fa-x-twitter"> </i>
                </a>
            </li>
            <li class="list-inline-item">
                <a class="btn btn-warning btn-lg btn-floating lift-landkit text-white" role="button"
                    href="https://soundcloud.com/shamamsa-mef" aria-label="Soundcloud">
                    <i class="fab fa-lg fa-soundcloud"> </i>
                </a>
            </li>
            <li class="list-inline-item">
                <a class="btn btn-dark btn-lg btn-floating lift-landkit" role="button"
                    href="https://github.com/madraset-elshamamsa/" aria-label="GitHub – source code">
                    <i class="fab fa-lg fa-github"> </i>
                </a>
            </li>
        </ul>
        <!-- Social buttons -->
        <ul class="list-inline text-center mb-3">
            <li class="list-inline-item"><a class="text-white text-decoration-underline" href="/privacy.php">سياسة الخصوصية</a></li>
            <li class="list-inline-item"><a class="text-white text-decoration-underline" href="/delete-account.php">حذف الحساب</a></li>
        </ul>

    </div>
    <!-- Footer Elements -->

    <!-- Copyright -->
    <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2);">
        <a class="text-white fw-bold" href="https://madraset-elshamamsa.com/">
            مدرسة شمامسة مار أفرام السرياني
        </a>
        2026©
    </div>
    <!-- Copyright -->
</footer>

<?php
// "ابدأ من هنا": age, then interests, then their own libraries. Filled by js/home-start.js.
// Answers stay in the visitor's own browser (localStorage); nothing is sent to the server.
$homeArt = 'https://assets.madraset-elshamamsa.com/images/home/v2/';
$libraryArt = 'https://assets.madraset-elshamamsa.com/images/library/v2/';
$startAges = [
    'kids' => ['حضانة و ابتدائي', $homeArt . 'cast-bishoy', $homeArt . 'cast-mariam'],
    'teens' => ['إعدادي و ثانوي', $libraryArt . 'cast-kiro', $libraryArt . 'cast-marina'],
    'adults' => ['شباب و كبار', $libraryArt . 'cast-fady', $libraryArt . 'cast-teta'],
    'parents' => ['ولي أمر أو خادم', $libraryArt . 'cast-mama', $libraryArt . 'cast-baba'],
];
?>
<dialog class="h2-guide d-print-none" id="h2-guide" aria-labelledby="h2-guide-title">
    <div class="h2-guide-bar">
        <button type="button" class="h2-guide-round is-off" data-guide-back aria-label="رجوع"><i class="fas fa-arrow-right" aria-hidden="true"></i></button>
        <span class="h2-guide-dots" aria-hidden="true"><i></i><i></i><i></i></span>
        <button type="button" class="h2-guide-round" data-guide-close aria-label="إغلاق"><i class="fas fa-xmark" aria-hidden="true"></i></button>
    </div>
    <h2 class="h2-title" id="h2-guide-title" tabindex="-1"></h2>
    <div class="h2-guide-step h2-guide-ages" data-guide-step="0">
        <?php foreach ($startAges as $key => [$label, $first, $second]): ?>
        <button type="button" class="h2-guide-age" data-age="<?php echo $key; ?>" aria-pressed="false">
            <span class="h2-guide-faces"><img src="<?php echo $first; ?>.webp?v=1" alt="" loading="lazy"><img src="<?php echo $second; ?>.webp?v=1" alt="" loading="lazy"></span>
            <b><?php echo $label; ?></b>
        </button>
        <?php endforeach; ?>
    </div>
    <div class="h2-guide-step" data-guide-step="1" hidden>
        <div class="h2-guide-likes"></div>
        <button type="button" class="h2-btn h2-btn-green h2-guide-go" data-guide-go disabled>ورّيني مكتباتي <i class="fas fa-arrow-left" aria-hidden="true"></i></button>
    </div>
    <div class="h2-guide-step" data-guide-step="2" hidden>
        <div class="h2-guide-libs"></div>
        <div class="h2-guide-more"></div>
    </div>
</dialog>

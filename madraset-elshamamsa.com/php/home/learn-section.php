<?php
// Home page "تحب تتعلّم إيه؟": one scroll stop per category, library tabs inside it.
// Texts come from common/library-store.php ($librariesDescription).
$homeArt = 'https://assets.madraset-elshamamsa.com/images/home/v2/';
$homeLibraries = [
    'al7an' => ['مكتبة الألحان', 'music', 'al7an', '/al7an', 'إلى مكتبة الألحان', 'all', 'cymbals', [2, 4]],
    'ta2amolat' => ['تأملات في الألحان', 'lightbulb', 'al7an', '/articles/html/Al7an.php', 'إلى مكتبة تأملات الألحان', 'older', 'bulb', [80, 2]],
    'taqs' => ['طقس', 'list-ul', 'taqs', '/articles/html/Taqs.php', 'إلى مكتبة الطقس', 'all', 'church', [80, 0]],
    'coptic' => ['قبطي', 'key', 'coptic', '/articles/html/Coptic.php', 'إلى مكتبة القبطي', 'all', 'key', [0, 6]],
    'tari5' => ['تاريخ كنيسة', 'history', 'tari5', '/articles/html/Tari5Kenisa.php', 'إلى مكتبة تاريخ الكنيسة', 'older', 'scroll', [2, 72]],
    'bible' => ['ملخص الكتاب المقدس', 'book-reader', 'bible', '/articles/html/bibleSummary.php', 'إلى مكتبة ملخص الكتاب المقدس', 'older', 'bible', [0, 2]],
    'verses' => ['تأملات على الآيات', 'praying-hands', 'verses', '/verseOfTheDay.php', 'إلى مكتبة الآيات', 'all', 'dove', [80, 0]],
    'cartoon' => ['كارتون الكتاب المقدس', 'video', 'cartoon', '/articles/html/Cartoon.php', 'إلى مكتبة كارتون الكتاب المقدس', 'young', 'film', [80, 74]],
    'wa3zat' => ['وعظات', 'microphone', 'wa3zat', '/articles/html/Wa3zat.php', 'إلى مكتبة الوعظات', 'older', 'mic', [0, 4]],
    'kotob' => ['كتب و مقالات', 'book', 'kotob', '/articles/html/Mola5asat.php', 'إلى مكتبة الكتب و المقالات', 'older', 'books', [80, 0]],
    'general' => ['معلومات عامة', 'glasses', 'general', '/articles/html/General.php', 'إلى مكتبة المعلومات العامة', 'older', 'magnifier', [0, 74]],
    'quotes' => ['أقوال آباء', 'quote-right', 'quotes', '/articles/html/AqwalAba2.php', 'إلى مكتبة أقوال الآباء', 'older', 'quote', [80, 74]],
];
$homeAges = ['all' => 'كل الأعمار', 'older' => 'إعدادي و أكبر', 'young' => 'حضانة و ابتدائي'];
$homeCategories = [
    ['ألحان', 'headphones', ['al7an', 'ta2amolat'], 'المسيح مع الأولاد و هم بيسبّحوا'],
    ['علوم كنسية', 'church', ['taqs', 'coptic', 'tari5'], 'المسيح بيدّي مينا مفتاح الكنيسة'],
    ['كتاب مقدس', 'bible', ['bible', 'verses', 'cartoon'], 'المسيح بيحكي للأولاد قصص الكتاب المقدس'],
    ['المكتبة', 'bookmark', ['wa3zat', 'kotob', 'general', 'quotes'], 'المسيح في المكتبة مع كل الأعمار'],
];
?>
<section class="h2-learn" id="categoriesSection" aria-labelledby="h2-learn-title">
    <h2 class="h2-title" id="h2-learn-title">تحب تتعلّم إيه؟</h2>
    <div class="h2-learn-wrap">
        <div class="h2-steps">
            <?php foreach ($homeCategories as $ci => [$catName, $catIcon, $catLibs]): ?>
            <article class="h2-step" data-step="<?php echo $ci; ?>">
                <div class="h2-panel">
                    <div class="h2-panel-head"><i class="fas fa-<?php echo $catIcon; ?>" aria-hidden="true"></i><h3><?php echo $catName; ?></h3></div>
                    <div class="h2-tabs" role="tablist">
                        <?php foreach ($catLibs as $i => $key): $lib = $homeLibraries[$key]; ?>
                        <button type="button" class="h2-tab lib-<?php echo $lib[2]; ?>" role="tab" id="h2-tab-<?php echo $key; ?>"
                            aria-controls="h2-slide-<?php echo $key; ?>" aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                            data-i="<?php echo $i; ?>" data-lib="<?php echo $key; ?>"><i class="fas fa-<?php echo $lib[1]; ?>" aria-hidden="true"></i><?php echo $lib[0]; ?></button>
                        <?php endforeach; ?>
                    </div>
                    <div class="h2-track">
                        <?php foreach ($catLibs as $key): $lib = $homeLibraries[$key]; ?>
                        <div class="h2-slide lib-<?php echo $lib[2]; ?>" role="tabpanel" id="h2-slide-<?php echo $key; ?>" aria-labelledby="h2-tab-<?php echo $key; ?>">
                            <span class="h2-age"><i class="fas fa-child-reaching" aria-hidden="true"></i><?php echo $homeAges[$lib[5]]; ?></span>
                            <p><?php echo $librariesDescription[$key]; ?></p>
                            <ul>
                                <?php foreach ($librariesDescription[$key . '-details'] as $line): ?>
                                <li><i class="fas fa-check" aria-hidden="true"></i><span><?php echo $line; ?></span></li>
                                <?php endforeach; ?>
                            </ul>
                            <a class="h2-cta" href="https://madraset-elshamamsa.com<?php echo $lib[3]; ?>"><?php echo $lib[4]; ?><i class="fas fa-arrow-left" aria-hidden="true"></i></a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="h2-more">
                        <button type="button" class="h2-more-prev" aria-label="اللي قبل"><i class="fas fa-arrow-right" aria-hidden="true"></i></button>
                        <span class="h2-more-dots" aria-hidden="true"><?php echo str_repeat('<i></i>', count($catLibs)); ?></span>
                        <button type="button" class="h2-more-next"><span></span><i class="fas fa-arrow-left" aria-hidden="true"></i></button>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <div class="h2-stage" aria-hidden="true">
            <div class="h2-scene-box">
                <?php foreach ($homeCategories as $ci => [$catName, $catIcon, $catLibs]): ?>
                <div class="h2-scene" data-scene="<?php echo $ci; ?>">
                    <div class="h2-disc"></div>
                    <img class="h2-sc" src="<?php echo $homeArt . 'scene-' . $ci; ?>.webp?v=1" alt="" width="900" height="830" loading="lazy" decoding="async">
                    <?php foreach ($catLibs as $key): $lib = $homeLibraries[$key]; ?>
                    <img class="h2-prop" data-lib="<?php echo $key; ?>" src="<?php echo $homeArt . 'prop-' . $lib[6]; ?>.webp?v=1" alt="" width="240" height="240" loading="lazy" decoding="async" style="left:<?php echo $lib[7][0]; ?>%;top:<?php echo $lib[7][1]; ?>%">
                    <?php endforeach; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="h2-dots">
                <?php foreach ($homeCategories as $ci => [$catName, $catIcon]): ?>
                <button type="button" data-step="<?php echo $ci; ?>" aria-label="<?php echo $catName; ?>" tabindex="-1"><i class="fas fa-<?php echo $catIcon; ?>"></i></button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

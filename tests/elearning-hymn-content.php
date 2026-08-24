<?php
require __DIR__ . '/../madraset-elshamamsa.com/elearning/hymn-lesson-content.php';

function expectContains(string $needle, string $haystack, string $label): void
{
    if (!str_contains($haystack, $needle)) {
        fwrite(STDERR, "$label: missing $needle\n");
        exit(1);
    }
}

function expectNotContains(string $needle, string $haystack, string $label): void
{
    if (str_contains($haystack, $needle)) {
        fwrite(STDERR, "$label: unexpectedly contained $needle\n");
        exit(1);
    }
}

$hymn = [
    'La7nTitle' => 'أجيوس الحزايني',
    'URL' => '/al7an/php/Osbo3ElAlam/Agios.php',
    'la7nText' => json_encode([
        'la7nCoptic' => ['Ⲁⲅⲓⲟⲥ <script>alert(1)</script>'],
        'la7nMo3arrab' => ['آجيوس'],
        'la7nArabic' => ['قدوس'],
        'OtherLanguage' => null,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
];

$html = elearning_render_hymn_lesson($hymn);
expectContains('class="el-hymn-lesson"', $html, 'lesson wrapper');
expectContains('class="el-hymn-verse"', $html, 'top-down verse');
expectContains('dir="ltr"', $html, 'Coptic direction');
expectContains('Ⲁⲅⲓⲟⲥ &lt;script&gt;', $html, 'escaped Coptic text');
expectContains('آجيوس', $html, 'transliteration text');
expectContains('قدوس', $html, 'Arabic text');
expectContains('https://madraset-elshamamsa.com/al7an/php/Osbo3ElAlam/Agios.php', $html, 'canonical link');
expectContains('اسمع اللحن وتابع الحفظ', $html, 'audio continuation CTA');
expectContains('target="_blank"', $html, 'preserve reader in current tab');
expectNotContains('<table', $html, 'no book table layout');
expectNotContains('<script>', $html, 'no executable source markup');

$legacyAgios = elearning_convert_avva_shenouda("`Ajioc `o)eoc");
if ($legacyAgios !== 'Ⲁⲅⲓⲟⲥ ⲟⲐⲉⲟⲥ') {
    fwrite(STDERR, "legacy Coptic conversion: unexpected output\n");
    exit(1);
}
if (elearning_convert_avva_shenouda('Ajioc8') !== null) {
    fwrite(STDERR, "legacy Coptic conversion: unsupported characters must use the safe fallback\n");
    exit(1);
}

$legacyHtml = elearning_render_hymn_lesson([
    'La7nTitle' => 'أجيوس',
    'URL' => '/al7an/php/Osbo3ElAlam/Agios.php',
    'la7nText' => json_encode([
        'la7nCoptic' => ["`Ajioc `o)eoc"],
        'la7nMo3arrab' => ['أجيوس أوثيؤس'],
        'la7nArabic' => ['قدوس الله'],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
]);
expectContains('Ⲁⲅⲓⲟⲥ ⲟⲐⲉⲟⲥ', $legacyHtml, 'legacy hymn renders as Unicode Coptic');
expectContains('class="el-hymn-coptic el-coptic-block"', $legacyHtml, 'converted hymn uses Unicode font class');
expectNotContains('Ajioc', $legacyHtml, 'legacy font encoding is not exposed when conversion succeeds');
expectContains('يفتح مكتبة الألحان في نافذة جديدة، ويخلي الصفحة دي مفتوحة عشان تسجّل إنهاء الدرس.', $legacyHtml, 'reader continuation guidance');

$unsupportedLegacyHtml = elearning_render_hymn_lesson([
    'URL' => '/al7an/',
    'la7nText' => json_encode(['la7nCoptic' => ['Ajioc8']]),
]);
expectContains('Ajioc8', $unsupportedLegacyHtml, 'unsupported legacy source is preserved');
expectContains('class="el-hymn-coptic el-hymn-coptic-legacy"', $unsupportedLegacyHtml, 'unsupported source uses legacy font fallback');

$fallback = elearning_render_hymn_lesson([
    'La7nTitle' => 'أجيوس',
    'URL' => '/al7an/php/Osbo3ElAlam/Agios.php',
    'la7nText' => '{invalid',
]);
expectContains('تعذر تحميل نص اللحن', $fallback, 'malformed JSON fallback');
expectContains('اسمع اللحن وتابع الحفظ', $fallback, 'fallback canonical CTA');

$unsafeUrl = elearning_render_hymn_lesson([
    'La7nTitle' => 'أجيوس',
    'URL' => 'javascript:alert(1)',
    'la7nText' => '{invalid',
]);
expectNotContains('javascript:', $unsafeUrl, 'unsafe canonical URL');

$traversalUrl = elearning_render_hymn_lesson([
    'La7nTitle' => 'أجيوس',
    'URL' => '/al7an/%2e%2e/login.php',
    'la7nText' => '{invalid',
]);
expectNotContains('login.php', $traversalUrl, 'canonical URL cannot escape hymn library');

final class FakeHymnStatement
{
    public array $params = [];

    public function execute(array $params): void
    {
        $this->params = $params;
    }

    public function fetch(): array
    {
        return ['La7nID' => 46, 'La7nTitle' => 'أجيوس', 'la7nText' => '{}', 'URL' => '/al7an/test'];
    }
}

final class FakeHymnDatabase
{
    public string $query = '';
    public FakeHymnStatement $statement;

    public function __construct()
    {
        $this->statement = new FakeHymnStatement();
    }

    public function prepare(string $query): FakeHymnStatement
    {
        $this->query = $query;
        return $this->statement;
    }
}

$database = new FakeHymnDatabase();
$loaded = elearning_fetch_hymn_lesson($database, 46);
expectContains('FROM Al7an', $database->query, 'library source table');
expectContains('toPublish = 1', $database->query, 'published hymn only');
if (($database->statement->params[':id'] ?? null) !== 46 || ($loaded['La7nID'] ?? null) !== 46) {
    fwrite(STDERR, "hymn loader: expected bound ID 46 and matching row\n");
    exit(1);
}

$reader = file_get_contents(__DIR__ . '/../madraset-elshamamsa.com/elearning/Lessons/reader.php');
expectContains("require_once __DIR__ . '/../hymn-lesson-content.php'", $reader, 'reader includes hymn renderer');
expectContains('elearning_hymn_source_id', $reader, 'reader resolves hymn source');
expectContains('elearning_fetch_hymn_lesson', $reader, 'reader fetches library hymn');
expectContains('elearning_render_hymn_lesson', $reader, 'reader renders hymn within lesson shell');
expectContains('/elearning/css/elearning-reader.css?v=6', $reader, 'reader CSS cache version');

$migration = file_get_contents(__DIR__ . '/../db_migrations/007_elearning_pilot_content_corrections.sql');
expectContains("SET content_path = 'al7an:46'", $migration, 'migration selects embedded hymn source');
expectContains("WHERE url = 'al7an-e3dady-agios-sorrowful'", $migration, 'migration remains narrowly targeted');

$readerCss = file_get_contents(__DIR__ . '/../madraset-elshamamsa.com/elearning/css/elearning-reader.css');
expectContains('.el-hymn-verse', $readerCss, 'hymn verse flow styling');
expectContains('.el-hymn-coptic-legacy', $readerCss, 'legacy library font support');
expectContains('font-family: "Avva Shenouda"', $readerCss, 'legacy source uses its matching font');
expectContains('text-align: right', $readerCss, 'LTR hymn aligns with surrounding Arabic');
expectContains('text-align: center', $readerCss, 'lesson heading is centered');
expectContains('justify-content: center', $readerCss, 'lesson metadata is centered');
expectContains('.btn-al7an', $readerCss, 'hymn CTA uses library wayfinding color');
expectContains('[data-bs-theme="dark"] .el-hymn-verse', $readerCss, 'dark hymn contrast');

echo "elearning hymn content: ok\n";

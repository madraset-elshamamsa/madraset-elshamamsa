<?php
/** Isolated preview bootstrap: no sessions, credentials, or database connections. */
if (!in_array(PHP_SAPI, ['cli', 'cli-server'], true) || getenv('ELEARNING_JOURNEY_PREVIEW') !== '1') {
    http_response_code(404);
    exit;
}
$userExists = 0;
$schools = [];

final class JourneyPreviewStatement
{
    private array $parameters = [];
    public function __construct(private string $query) {}
    public function execute(array $parameters): void { $this->parameters = $parameters; }
    public function fetch(int $mode): array
    {
        $configured = ($this->parameters[':id'] ?? 0) === 104;
        return [
            'id' => $configured ? 104 : 999,
            'name' => $configured ? 'قبطي أولى وثانية' : 'كورس بدون رحلة',
            'description' => 'معا نتعلم ونفهم صلوات كنيستنا',
            'url' => $configured ? 'coptic-primary-1-2' : 'unconfigured-preview',
            'image_url' => '', 'level' => 'beginner', 'sections' => '[]',
            'school_id' => 2, 'school_name' => 'قبطي', 'school_url' => 'Coptic',
        ];
    }
    public function fetchAll(int $mode): array
    {
        if (!str_contains($this->query, 'AND to_publish = 1')) {
            throw new RuntimeException('Preview expects the published-only lesson query');
        }
        $units = [
            [1000, 'ليه أتعلم قبطي؟', 'purpose-preview'],
            [1003, 'الحروف', 'coptic-primary-1-2-letters'],
            [1010, 'كلمات للمحادثة', 'coptic-primary-1-2-conversation-words'],
            [1011, 'الأرقام', 'numbers-preview'],
        ];
        $count = max(0, min(6, (int) ($_GET['stops'] ?? 4)));
        while (count($units) < $count) {
            $n = count($units) + 1;
            $units[] = [1100 + $n, 'درس إضافي ' . $n, 'extra-' . $n];
        }
        return array_map(static fn(array $unit): array => [
            'id' => $unit[0], 'name' => $unit[1], 'url' => $unit[2],
            'image_url' => '', 'summary' => 'ملخص الدرس للمراجعة',
            'section_id' => '', 'sort_order' => 1, 'content_path' => '',
            'media_url' => '', 'estimated_minutes' => 10,
        ], array_slice($units, 0, $count));
    }
}

function connect(): object
{
    return new class {
        public function prepare(string $query): JourneyPreviewStatement
        {
            return new JourneyPreviewStatement($query);
        }
    };
}

<?php

function pwa_holy_fifty_content(): string
{
    // The online reader loads one fragment at a time. Its offline reading copy
    // includes the seven weeks and 49 selectable days, using the same R2 files.
    $root = PWA_ASSET_HOST . '/content/articles/Ketab/KetabSummary/Afra75amasin/';
    $parts = array_merge(array_map(static fn(int $n): string => 'W' . $n, range(1, 7)),
        array_map(static fn(int $n): string => 'D' . $n, range(1, 49)));
    $multi = curl_multi_init();
    curl_multi_setopt($multi, CURLMOPT_MAX_HOST_CONNECTIONS, 4);
    $handles = [];
    $bodies = [];
    try {
        foreach ($parts as $part) {
            $bodies[$part] = '';
            $handle = curl_init($root . $part . '.txt');
            curl_setopt_array($handle, [
                CURLOPT_FOLLOWLOCATION => false,
                CURLOPT_CONNECTTIMEOUT => 8,
                CURLOPT_TIMEOUT => 25,
                CURLOPT_ENCODING => '',
                CURLOPT_WRITEFUNCTION => static function ($handle, string $chunk) use (&$bodies, $part): int {
                    if (strlen($bodies[$part]) + strlen($chunk) > 262144) {
                        return 0;
                    }
                    $bodies[$part] .= $chunk;
                    return strlen($chunk);
                },
            ]);
            $handles[$part] = $handle;
            curl_multi_add_handle($multi, $handle);
        }
        do {
            $status = curl_multi_exec($multi, $running);
            if ($status !== CURLM_OK) {
                throw new RuntimeException('Seasonal lesson content could not be fetched');
            }
            if ($running) {
                curl_multi_select($multi, 0.25);
            }
        } while ($running);
        foreach ($handles as $part => $handle) {
            $status = curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
            $type = curl_getinfo($handle, CURLINFO_CONTENT_TYPE) ?? '';
            if (curl_errno($handle) || !in_array($status, [200, 404], true) ||
                ($status === 200 && (!preg_match('~^text/(?:plain|html)\b~i', $type) || trim($bodies[$part]) === ''))) {
                throw new RuntimeException('Seasonal lesson content is incomplete');
            }
            if ($status === 404) {
                $bodies[$part] = '<p>لسة مانزلناش القراءة دي من الكتاب.</p>';
            }
        }
    } finally {
        foreach ($handles as $handle) {
            curl_multi_remove_handle($multi, $handle);
            curl_close($handle);
        }
        curl_multi_close($multi);
    }
    $days = ['الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت', 'الأحد'];
    $html = '<section data-pwa-lesson>';
    for ($week = 1; $week <= 7; $week++) {
        $html .= '<details class="card mb-4"' . ($week === 1 ? ' open' : '') . '><summary class="card-header">الأسبوع '
            . $week . '</summary><div class="card-body">' . $bodies['W' . $week];
        foreach ($days as $index => $day) {
            $number = ($week - 1) * 7 + $index + 1;
            $html .= '<details class="card mb-3" data-pwa-lesson-entry' . ($number === 1 ? ' open' : '')
                . '><summary class="card-header">' . $day . '</summary><div class="card-body">'
                . $bodies['D' . $number] . '</div></details>';
        }
        $html .= '</div></details>';
    }
    return $html . '</section>';
}

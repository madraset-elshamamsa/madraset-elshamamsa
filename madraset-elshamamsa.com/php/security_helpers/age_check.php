<?php
/**
 * Parent tick box for under-13 accounts.
 *
 * Birth date stays optional: an empty or placeholder date ('0000-00-00')
 * never asks for the box. Nothing extra is stored; the box only gates the
 * create/update request.
 */

const PARENT_CONSENT_MIN_AGE = 13;
const PARENT_CONSENT_MESSAGE = 'لو صاحب الحساب أصغر من 13 سنة، ولي الأمر لازم يعلّم على مربع «أنا ولي الأمر وبعمل الحساب ده لابني/بنتي»';

function is_under_parent_consent_age(?string $birthday): bool
{
    $birthday = trim((string) $birthday);
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $birthday, $m)) {
        return false;
    }
    [$all, $y, $mo, $d] = $m;
    if ((int) $y < 1900 || !checkdate((int) $mo, (int) $d, (int) $y)) {
        return false;
    }
    $tz = new DateTimeZone('Africa/Cairo');
    $birth = new DateTimeImmutable($birthday, $tz);
    $limit = (new DateTimeImmutable('today', $tz))->modify('-' . PARENT_CONSENT_MIN_AGE . ' years');
    return $birth > $limit;
}

function parent_consent_given(array $data): bool
{
    $value = $data['parent_consent'] ?? '';
    return in_array((string) $value, ['1', 'on', 'true', 'yes'], true);
}

/** Echo the JSON rejection and stop when an under-13 birth date has no tick. */
function require_parent_consent(?string $birthday, array $data): void
{
    if (is_under_parent_consent_age($birthday) && !parent_consent_given($data)) {
        echo json_encode([
            'message' => PARENT_CONSENT_MESSAGE,
            'code' => 0,
            'parent_consent_required' => true,
        ]);
        exit();
    }
}

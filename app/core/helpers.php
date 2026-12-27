<?php
// توابع کمکی که در همه‌ی صفحه‌ها استفاده می‌شوند

// چاپ امن متن کاربر
function e(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

// درصد پیشرفت هدف
function progress(array $goal): int
{
    return $goal['total_tasks'] ? (int) round($goal['done_tasks'] * 100 / $goal['total_tasks']) : 0;
}

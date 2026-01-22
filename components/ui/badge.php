<?php
require_once __DIR__ . '/../../src/helpers.php';

function ui_badge_pill($text, $icon = null, $class = '')
{
    $base = 'inline-flex items-center gap-2 text-sm px-4 py-2 rounded-full border';
    $tone = ' text-emerald-700 bg-emerald-50 border-emerald-200';
    $classes = $base . $tone . ($class ? ' ' . $class : '');
    $iconHtml = $icon ? '<span class="text-emerald-600">' . $icon . '</span>' : '';
    return '<span class="' . $classes . '">' . $iconHtml . e($text) . '</span>';
}


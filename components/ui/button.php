<?php
require_once __DIR__ . '/../../src/helpers.php';

function ui_btn_classes($variant = 'primary')
{
    if ($variant === 'secondary') {
        return 'h-11 px-5 rounded-full bg-white border border-gray-200 font-semibold hover:border-emerald-200';
    }
    if ($variant === 'outline') {
        return 'h-11 px-5 rounded-full bg-white border border-gray-300 text-gray-900 font-semibold hover:border-emerald-300';
    }
    return 'h-11 px-5 rounded-full bg-emerald-600 text-white font-semibold hover:bg-emerald-700';
}

function ui_button_link($label, $href, $variant = 'primary', $class = '')
{
    $classes = ui_btn_classes($variant) . ($class ? ' ' . $class : '');
    return '<a href="' . e($href) . '" class="' . $classes . '">' . e($label) . '</a>';
}

function ui_button_submit($label, $variant = 'primary', $class = '')
{
    $classes = ui_btn_classes($variant) . ($class ? ' ' . $class : '');
    return '<button type="submit" class="' . $classes . '">' . e($label) . '</button>';
}


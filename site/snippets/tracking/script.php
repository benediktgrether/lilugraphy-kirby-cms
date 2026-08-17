<?php

/**
 * Renders an editor-provided script so that the consent library
 * (zephir/kirby-cookieconsent → vanilla-cookieconsent) only executes it
 * after the visitor accepted the given category.
 *
 * Scripts marked with `type="text/plain"` are not parsed by the browser and
 * external `src` resources are not requested until the library rewrites the
 * type attribute – so nothing is loaded before consent is given.
 *
 * @var string $code     the raw snippet as pasted by the editor
 * @var string $category consent category the script is bound to
 * @var string|null $service optional service name for the consent UI
 */

$code = trim($code ?? '');

if ($code === '') {
    return;
}

$attributes = 'type="text/plain" data-category="' . esc($category) . '"';

if (empty($service) === false) {
    $attributes .= ' data-service="' . esc($service) . '"';
}

if (stripos($code, '<script') !== false) {
    // vendor snippet that brings its own <script> tags: gate every one of them
    echo preg_replace(
        '/<script\b(?![^>]*\btype\s*=\s*["\']text\/plain["\'])/i',
        '<script ' . $attributes,
        $code
    );
} else {
    // plain javascript: wrap it in a single gated <script> tag
    echo '<script ' . $attributes . '>' . $code . '</script>';
}

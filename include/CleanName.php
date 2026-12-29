<?php

namespace Genealogy\Include;

/**
 * Names are shown as HTML in many places, so they must not contain < or >.
 */
class CleanName
{
    public static function clean($text): ?string
    {
        return $text === null ? null : strtr((string) $text, '<>', '()');
    }
}

<?php

if (! function_exists('convertToInt')) {
    function convertToInt($value): int
    {
        return (int) round($value);
    }
}

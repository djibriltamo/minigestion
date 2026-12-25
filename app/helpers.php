<?php

if (! function_exists('money')) {
    function money(float|int|string|null $amount): string
    {
        return number_format((float) $amount, 2, ',', ' ') . ' €';
    }
}

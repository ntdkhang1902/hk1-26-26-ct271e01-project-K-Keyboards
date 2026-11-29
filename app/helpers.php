<?php

if (! function_exists('vnd')) {
    /** Dinh dang tien Viet Nam: 1290000 -> "1.290.000₫". */
    function vnd(int|float|null $amount): string
    {
        return number_format((float) $amount, 0, ',', '.').'₫';
    }
}

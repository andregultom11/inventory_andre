<?php

if (!function_exists('format_rupiah')) {
    function format_rupiah($amount, $decimal = 0) {
        return 'Rp ' . number_format($amount, $decimal, ',', '.');
    }
}
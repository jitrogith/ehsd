<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('warna_persen')) {
    function warna_persen($nilai) {
        preg_match('/([\d\.]+)%/', $nilai, $m);
        $persen = isset($m[1]) ? floatval($m[1]) : 0;

        if ($persen < 20) {
            return 'background-color:#f8d7da; color:#721c24;'; // merah
        } elseif ($persen < 50) {
            return 'background-color:#ffe0b2; color:#e65100;'; // orange
        } elseif ($persen < 75) {
            return 'background-color:#fff9c4; color:#f57f17;'; // kuning
        } else {
            return 'background-color:#d0f0c0; color:#1b5e20;'; // hijau
        }
    }
}

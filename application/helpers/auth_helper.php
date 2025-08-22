<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('check_login')) {
    function check_login()
    {
        $CI = &get_instance();
        if (!$CI->session->userdata('nik')) {
            redirect('auth/login');
        }
    }
}

if (!function_exists('get_sidebar_menu')) {
    function get_sidebar_menu($role)
    {
        $menus = [
            'admin' => [
                ['url' => 'dashboard', 'icon' => 'bi bi-speedometer2', 'label' => 'Dashboard', 'dropdown' => [
                    ['url' => 'analisis', 'label' => 'Analisis', 'class' => 'analisis'],
                    ['url' => 'provisioning', 'label' => 'Prov', 'dropdown' => [
                        ['url' => 'provdaily', 'label' => 'Daily'],
                        ['url' => 'provmonthly', 'label' => 'Monthly'],
                        ['url' => 'provmonitor', 'label' => 'Monitoring'],
                    ]],
                    ['url' => 'asurance', 'label' => 'Asssurance', 'dropdown' => [
                        ['url' => 'daily', 'label' => 'Daily'],
                        ['url' => 'monthly', 'label' => 'Monthly'],
                        ['url' => 'monitor', 'label' => 'Monitoring'],
                    ]],
                    ['url' => 'unsp', 'label' => 'UNSPEC', 'dropdown' => [
                        ['url' => 'global', 'label' => 'GLobal'],
                        ['url' => 'usdaily', 'label' => 'Daily'],
                    ]],
                ]],
                ['url' => 'mo', 'icon' => 'bi bi-tools', 'label' => 'Master Operasional', 'dropdown' => [
                    ['url' => 'order', 'label' => 'Data Order'], // order
                    ['url' => 'seqclose', 'label' => 'Segment Close'], // seqclose
                    ['url' => 'teknisi', 'label' => 'Data Teknisi'], // teknisi
                    ['url' => 'jadwal', 'label' => 'Jadwal Operasi'], // jadwal
                    ['url' => 'sector', 'label' => 'Data Sektor'], // sektor
                ]],
                ['url' => 'usmaster', 'icon' => 'bi bi-database', 'label' => 'Master UNSPEC', 'dropdown' => [
                    ['url' => 'uslis', 'label' => 'Data STO'],
                    ['url' => 'semesta', 'label' => 'Data UNSPEC'],
                    ['url' => 'cp', 'label' => 'Kontak Person'],
                    ['url' => 'saldo', 'label' => 'Saldo Harian'],
                    ['url' => 'tsel', 'label' => 'Daftar TSEL'],
                    ['url' => 'ibooster', 'label' => 'Monitoring Ibooster'],
                ]],
                // ['url' => 'order', 'icon' => 'bi bi-wrench-adjustable-circle', 'label' => 'Order'],
                // ['url' => 'seqclose', 'icon' => 'bi bi-check-circle', 'label' => 'Segment Close'],
                ['url' => 'user', 'icon' => 'bi bi-people', 'label' => 'Users'],
                // ['url' => 'teknisi', 'icon' => 'bi bi-tools', 'label' => 'Teknisi'],
                // ['url' => 'jadwal', 'icon' => 'bi bi-calendar4-week', 'label' => 'Jadwal'],
                // ['url' => 'sector', 'icon' => 'bi bi-geo-alt', 'label' => 'Sektor'],
            ],
            'team leader' => [
                ['url' => 'dashboard', 'icon' => 'bi bi-speedometer2', 'label' => 'Dashboard', 'dropdown' => [
                    ['url' => 'analisis', 'label' => 'Analisis', 'class' => 'analisis'],
                    ['url' => 'provisioning', 'label' => 'Prov', 'dropdown' => [
                        ['url' => 'provdaily', 'label' => 'Daily'],
                        ['url' => 'provmonthly', 'label' => 'Monthly'],
                        ['url' => 'provmonitor', 'label' => 'Monitoring'],
                    ]],
                    ['url' => 'asurance', 'label' => 'Assurance', 'dropdown' => [
                        ['url' => 'daily', 'label' => 'Daily'],
                        ['url' => 'monthly', 'label' => 'Monthly'],
                        ['url' => 'monitor', 'label' => 'Monitoring'],
                    ]],
                ]],
                ['url' => 'order', 'icon' => 'bi bi-wrench-adjustable-circle', 'label' => 'Order'],
                ['url' => 'seqclose', 'icon' => 'bi bi-check-circle', 'label' => 'Segment Close'],
                ['url' => 'teknisi', 'icon' => 'bi bi-tools', 'label' => 'Teknisi'],
                ['url' => 'jadwal', 'icon' => 'bi bi-calendar4-week', 'label' => 'Jadwal'],
            ],
            'viewer' => [
                ['url' => 'dashboard', 'icon' => 'bi bi-speedometer2', 'label' => 'Dashboard', 'dropdown' => [
                    ['url' => 'analisis', 'label' => 'Analisis', 'class' => 'analisis'],
                    ['url' => 'provisioning', 'label' => 'Prov', 'dropdown' => [
                        ['url' => 'provdaily', 'label' => 'Daily'],
                        ['url' => 'provmonthly', 'label' => 'Monthly'],
                        ['url' => 'provmonitor', 'label' => 'Monitoring'],
                    ]],
                    ['url' => 'asurance', 'label' => 'Assurance', 'dropdown' => [
                        ['url' => 'daily', 'label' => 'Daily'],
                        ['url' => 'monthly', 'label' => 'Monthly'],
                        ['url' => 'monitor', 'label' => 'Monitoring'],
                    ]],
                ]],
            ]
        ];

        return isset($menus[$role]) ? $menus[$role] : [];
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if ( ! function_exists('status_badge'))
{
    /**
     * Badge status mahasiswa. Memakai kelas .badge-status-* yang sudah
     * ada di assets/css/style.css (aktif, cuti, lulus, nonaktif).
     */
    function status_badge($status)
    {
        $status = (string) $status;
        $key    = strtolower(preg_replace('/[^a-z]/i', '', $status));
        $known  = array('aktif', 'cuti', 'lulus', 'nonaktif');
        $class  = in_array($key, $known, TRUE) ? $key : 'nonaktif';

        return '<span class="badge badge-status-'.$class.'">'.html_escape($status === '' ? '-' : $status).'</span>';
    }
}

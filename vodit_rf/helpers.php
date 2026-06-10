<?php

function format_fio($last_name, $first_name, $middle_name)
{
    return htmlspecialchars(trim($last_name . " " . $first_name . " " . $middle_name));
}

function format_date($date)
{
    if ($date && $date !== '0000-00-00') {
        return date("d.m.Y", strtotime($date));
    }
    return '—';
}

function render_status_badge($id_status, $status_name)
{
    $escaped = htmlspecialchars($status_name);
    return "<span class=\"status-badge status-{$id_status}\">{$escaped}</span>";
}

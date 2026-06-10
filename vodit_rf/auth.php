<?php
include_once __DIR__ . "/session.php";

function require_auth()
{
    if (!is_authorized()) {
        header("Location: login.php");
        exit();
    }
}

function require_admin()
{
    if (!is_authorized() || get_session_user_role() != 1) {
        header("Location: login.php");
        exit();
    }
}

function require_guest()
{
    if (is_authorized()) {
        if (get_session_user_role() == 1) {
            header("Location: admin.php");
        } else {
            header("Location: account.php");
        }
        exit();
    }
}

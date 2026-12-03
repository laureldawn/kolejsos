<?php
/**
 * logout.php -- ends the session.
 * DATA IN : session cookie only.  TABLES: none.
 * REDIRECT: login.php?msg=logged_out
 */
require_once __DIR__ . '/includes/auth.php';
destroy_session(); // clears $_SESSION, deletes the cookie, destroys server-side session
redirect('/login.php?msg=logged_out');

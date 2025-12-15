<?php
session_start();
session_destroy();
// Hapus .php pada location
header("Location: login");
exit;

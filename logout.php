<?php
// logout.php
require_once 'Session.php';
// On appelle notre méthode POO pour vider la session et rediriger vers index.php
Session::deconnecter();
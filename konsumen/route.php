
<?php

$p = $_GET['page'] ?? 'dashboard';

switch ($p) {

    case 'dashboard':
        require_once 'dashboard.php';
        break;

    case 'jajanan':
        require_once 'jajanan.php';
        break;

    case 'detail-jajanan':
        require_once 'detail-jajanan.php';
        break;

    case 'profil-usaha':
        require_once 'profil-usaha.php';
        break;

    default:
        require_once 'dashboard.php';
        break;
}

?>

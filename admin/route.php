
<?php

$p = $_GET['page'] ?? 'dashboard';

switch ($p) {

    case 'dashboard':
        require_once 'dashboard.php';
        break;

    case 'total-jajanan':
    case 'jajanan-tersedia':
    case 'stok-jajanan':
        require_once 'informasi-jajanan.php';
        break;

    case 'jajanan':
        require_once 'jajanan.php';
        break;

    case 'form-jajanan':
        require_once 'form-jajanan.php';
        break;

    case 'delete-jajanan':
        require_once 'delete-jajanan.php';
        break;

    case 'profil-usaha':
        require_once 'profil-usaha.php';
        break;

    default:
        require_once 'dashboard.php';
        break;
}

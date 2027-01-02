<?php

/**
 * Use Ajax to order children, media, sources, etc.
 */

session_start();

//if (!defined('ADMIN_PAGE')){
//  exit;
//}

// *** Autoload composer classes ***
require __DIR__ . '/../../vendor/autoload.php';

if (isset($_SESSION['admin_tree_id'])) {
    $ADMIN = TRUE; // *** Override "no database" message for admin ***
    include_once(__DIR__ . "/../../include/db_login.php"); // *** Database login ***

    $drag_kind = $_GET["drag_kind"] ?? '';

    $updateOrder = function ($table, $orderField, $idField, $ids) use ($dbh) {
        $stmt = $dbh->prepare("UPDATE $table SET $orderField=? WHERE $idField=?");
        foreach (explode(";", $ids) as $x => $id) {
            if (is_numeric($id)) {
                $stmt->execute([$x + 1, $id]);
            }
        }
    };

    if ($drag_kind == "relations") {
        $updateOrder('humo_relations_persons', 'relation_order', 'id', $_GET['relstring'] ?? '');
    }

    if ($drag_kind == "children") {
        $updateOrder('humo_relations_persons', 'relation_order', 'id', $_GET['chldstring'] ?? '');
    }

    if ($drag_kind == "media") {
        $updateOrder('humo_events', 'event_order', 'event_id', $_GET['mediastring'] ?? '');
    }

    if ($drag_kind == "sources") {
        $updateOrder('humo_connections', 'connect_order', 'connect_id', $_GET['sourcestring'] ?? '');
    }

    if ($drag_kind == "addresses") {
        $updateOrder('humo_connections', 'connect_order', 'connect_id', $_GET['order'] ?? '');
    }

    if ($drag_kind == "trees") {
        $updateOrder('humo_trees', 'tree_order', 'tree_id', $_GET['order'] ?? '');
    }

    if ($drag_kind == "ip_blacklist") {
        $updateOrder('humo_settings', 'setting_order', 'setting_id', $_GET['order'] ?? '');
    }

    if ($drag_kind == "homepage_modules") {
        $updateOrder('humo_settings', 'setting_order', 'setting_id', $_GET['order'] ?? '');
    }

    if ($drag_kind == "homepage_links") {
        $updateOrder('humo_settings', 'setting_order', 'setting_id', $_GET['order'] ?? '');
    }

    if ($drag_kind == "photocat") {
        $stmt = $dbh->prepare("UPDATE humo_photocat SET photocat_order=? WHERE photocat_prefix=?");
        foreach (explode(";", $_GET['order'] ?? '') as $x => $prefix) {
            if ($prefix !== '') {
                $stmt->execute([$x + 1, $prefix]);
            }
        }
    }

    if ($drag_kind == "cms_pages") {
        $updateOrder('humo_cms_pages', 'page_order', 'page_id', $_GET['order'] ?? '');
    }

    if ($drag_kind == "cms_categories") {
        $updateOrder('humo_cms_menu', 'menu_order', 'menu_id', $_GET['order'] ?? '');
    }

    if ($drag_kind == 'events') {
        $updateOrder('humo_events', 'event_order', 'event_id', $_GET['order'] ?? '');
    }
}

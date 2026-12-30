<?php

namespace Genealogy\Admin\Models;

use Genealogy\Admin\Models\AdminBaseModel;
use PDO;

class LogModel extends AdminBaseModel
{
    public function get_menu_tab(): string
    {
        $menu_tab = 'log_users';
        if (isset($_POST['menu_admin'])) {
            $menu_tab = $_POST['menu_admin'];
        }
        if (isset($_GET['menu_admin'])) {
            $menu_tab = $_GET['menu_admin'];
        }
        return $menu_tab;
    }

    public function update_ip($menu_tab): void
    {
        // *** IP blacklist ***
        if ($menu_tab == 'log_blacklist') {

            // *** Change IP address ***
            if (isset($_POST['change_link'])) {
                $ipBlacklistQry = $this->dbh->query("SELECT * FROM humo_settings WHERE setting_variable='ip_blacklist'");
                while ($ipBlacklist = $ipBlacklistQry->fetch(PDO::FETCH_OBJ)) {
                    if (is_numeric($_POST[$ipBlacklist->setting_id . 'id'])) {
                        $setting_value = $_POST[$ipBlacklist->setting_id . 'own_code'] . "|" . $_POST[$ipBlacklist->setting_id . 'link_text'];
                        $sql = "UPDATE humo_settings SET setting_value = :setting_value WHERE setting_id = :setting_id";
                        $stmt = $this->dbh->prepare($sql);
                        $stmt->execute([
                            ':setting_value' => $setting_value,
                            ':setting_id' => $_POST[$ipBlacklist->setting_id . 'id']
                        ]);
                    }
                }
            }

            // *** Remove IP address  ***
            $ipBlacklistQry = $this->dbh->query("SELECT * FROM humo_settings WHERE setting_variable='ip_blacklist'");
            while ($ipBlacklist = $ipBlacklistQry->fetch(PDO::FETCH_OBJ)) {
                if (isset($_POST[$ipBlacklist->setting_id . 'remove_link'])) {
                    $stmt = $this->dbh->prepare("DELETE FROM humo_settings WHERE setting_id=?");
                    $stmt->execute([$ipBlacklist->setting_id]);
                }
            }

            // *** Add IP address ***
            if (isset($_POST['add_link']) && $_POST['own_code'] != '' && is_numeric($_POST['link_order'])) {
                $setting_value = $_POST['own_code'] . "|" . $_POST['link_text'];
                $sql = "INSERT INTO humo_settings (setting_variable, setting_value, setting_order) VALUES (:setting_variable, :setting_value, :setting_order)";
                $stmt = $this->dbh->prepare($sql);
                $stmt->execute([
                    ':setting_variable' => 'ip_blacklist',
                    ':setting_value'    => $setting_value,
                    ':setting_order'    => $_POST['link_order']
                ]);
            }

        }
    }
}

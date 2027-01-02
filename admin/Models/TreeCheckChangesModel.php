<?php

namespace Genealogy\Admin\Models;

use Genealogy\Admin\Models\AdminBaseModel;
use Genealogy\Include\PersonLink;
use Genealogy\Include\LanguageDate;
use Genealogy\Include\HtmlEscaper;
use PDO;

class TreeCheckChangesModel extends AdminBaseModel
{
    public function get_editor(): string
    {
        $editor = '';
        if (isset($_POST['editor']) && is_numeric($_POST['editor'])) {
            $editor = $_POST['editor'];
        }
        return $editor;
    }

    public function get_limit(): int
    {
        $limit = 50;
        if (isset($_POST['limit']) && is_numeric($_POST['limit'])) {
            $limit = $_POST['limit'];
        }
        return $limit;
    }

    public function get_show_persons(): bool
    {
        $show_persons = false;
        if (isset($_POST['show_persons']) && $_POST['show_persons'] == '1') {
            $show_persons = true;
        }
        return $show_persons;
    }

    public function get_show_families(): bool
    {
        $show_families = false;
        if (isset($_POST['show_families']) && $_POST['show_families'] == '1') {
            $show_families = true;
        }
        return $show_families;
    }

    public function get_show_places(): bool
    {
        $show_places = false;
        if (isset($_POST['show_places']) && $_POST['show_places'] == '1') {
            $show_places = true;
        }
        return $show_places;
    }

    public function get_changes($tree_check): array
    {
        $personLink = new PersonLink();
        $languageDate = new LanguageDate();
        $htmlEscaper = new HtmlEscaper();

        $row = 0;

        if ($tree_check['show_persons']) {
            if ($tree_check['editor']) {
                // *** Show latest changes and additions: editor is selected ***
                // *** Remark: ordering is done in the array, but also needed here to get good results if $tree_check['limit'] is a low value ***
                $person_qry = "(SELECT *, pers_changed_datetime AS changed_datetime
                    FROM humo_persons WHERE pers_tree_id=? AND pers_changed_datetime IS NOT NULL AND pers_changed_user_id=?)
                    UNION (SELECT *, pers_new_datetime AS changed_datetime
                    FROM humo_persons WHERE pers_tree_id=? AND pers_changed_datetime IS NULL AND pers_new_user_id=?)
                    ORDER BY changed_datetime DESC LIMIT 0," . (int) $tree_check['limit'];
            } else {
                // *** Show latest changes and additions ***
                // *** Remark: ordering is done in the array, but also needed here to get good results if $tree_check['limit'] is a low value ***
                $person_qry = "(SELECT *, pers_changed_datetime AS changed_datetime
                    FROM humo_persons WHERE pers_tree_id=? AND pers_changed_datetime IS NOT NULL)
                    UNION (SELECT *, pers_new_datetime AS changed_datetime
                    FROM humo_persons WHERE pers_tree_id=? AND pers_changed_datetime IS NULL)
                    ORDER BY changed_datetime DESC LIMIT 0," . (int) $tree_check['limit'];
                //FROM humo_persons WHERE pers_tree_id='".$this->tree_id."')
            }

            $person_result = $this->dbh->prepare($person_qry);
            $person_result->execute($tree_check['editor'] ? [$this->tree_id, $tree_check['editor'], $this->tree_id, $tree_check['editor']] : [$this->tree_id, $this->tree_id]);
            while ($person = $person_result->fetch(PDO::FETCH_OBJ)) {
                $tree_check['changes'][$row][0] = __('Person');

                // *** Person url example (optional: "main_person=I23"): http://localhost/humo-genealogy/family/2/F10?main_person=I23/ ***
                $url = $personLink->get_person_link($person, '../');

                $text = '<a href="' . $htmlEscaper->escHtml($url) . '">' . $htmlEscaper->escHtml($person->pers_firstname . ' ' . $person->pers_prefix . $person->pers_lastname) . '</a>';
                $tree_check['changes'][$row][1] = $text;

                $text = '';
                if ($person->pers_changed_datetime) {
                    $user_name = $this->db_functions->get_user_name($person->pers_changed_user_id);
                    $text .= $htmlEscaper->escHtml($languageDate->show_datetime($person->pers_changed_datetime) . ' ' . $user_name);
                }
                $tree_check['changes'][$row][2] = $text;

                $text = '';
                if ($person->pers_new_datetime != '1970-01-01 00:00:01') {
                    $user_name = $this->db_functions->get_user_name($person->pers_new_user_id);
                    $text .= $htmlEscaper->escHtml($languageDate->show_datetime($person->pers_new_datetime) . ' ' . $user_name);
                }
                $tree_check['changes'][$row][3] = $text;

                // *** Used for ordering by date - time ***
                $tree_check['changes'][$row][4] = $person->changed_datetime;
                $row++;
            }
        }

        if ($tree_check['show_families']) {
            if ($tree_check['editor']) {
                // *** Show latest changes and additions: editor is selected ***
                // *** Remark: ordering is done in the array, but also needed here to get good results if $tree_check['limit'] is a low value ***
                $person_qry = "(SELECT f.*, f.fam_changed_datetime AS changed_datetime,
                    (SELECT rp.person_id FROM humo_relations_persons rp WHERE rp.relation_id = f.fam_id AND rp.partner_order = 1 LIMIT 1) AS partner1_id
                    FROM humo_families f WHERE f.fam_tree_id=? AND f.fam_changed_datetime IS NOT NULL AND f.fam_changed_user_id=?)
                    UNION (SELECT f.*, f.fam_new_datetime AS changed_datetime,
                    (SELECT rp.person_id FROM humo_relations_persons rp WHERE rp.relation_id = f.fam_id AND rp.partner_order = 1 LIMIT 1) AS partner1_id
                    FROM humo_families f WHERE f.fam_tree_id=? AND f.fam_changed_datetime IS NULL AND f.fam_new_user_id=?)
                    ORDER BY changed_datetime DESC LIMIT 0," . (int) $tree_check['limit'];
            } else {
                // *** Show latest changes and additions ***
                // *** Remark: ordering is done in the array, but also needed here to get good results if $tree_check['limit'] is a low value ***
                $person_qry = "(SELECT f.*, f.fam_changed_datetime AS changed_datetime,
                    (SELECT rp.person_id FROM humo_relations_persons rp WHERE rp.relation_id = f.fam_id AND rp.partner_order = 1 LIMIT 1) AS partner1_id
                    FROM humo_families f WHERE f.fam_tree_id=? AND f.fam_changed_datetime IS NOT NULL)
                    UNION (SELECT f.*, f.fam_new_datetime AS changed_datetime,
                    (SELECT rp.person_id FROM humo_relations_persons rp WHERE rp.relation_id = f.fam_id AND rp.partner_order = 1 LIMIT 1) AS partner1_id
                    FROM humo_families f WHERE f.fam_tree_id=? AND f.fam_changed_datetime IS NULL)
                    ORDER BY changed_datetime DESC LIMIT 0," . (int) $tree_check['limit'];
            }
            $person_result = $this->dbh->prepare($person_qry);
            $person_result->execute($tree_check['editor'] ? [$this->tree_id, $tree_check['editor'], $this->tree_id, $tree_check['editor']] : [$this->tree_id, $this->tree_id]);
            while ($person = $person_result->fetch(PDO::FETCH_OBJ)) {
                //$person2_qry = "(SELECT * FROM humo_persons WHERE pers_tree_id=? AND pers_gedcomnumber='" . $person->partner1 . "')";
                $person2_result = $this->dbh->prepare("(SELECT * FROM humo_persons WHERE pers_id=?)");
                $person2_result->execute([$person->partner1_id]);
                $person2 = $person2_result->fetch(PDO::FETCH_OBJ);
                if (isset($person2->pers_tree_id)) {
                    $tree_check['changes'][$row][0] = __('Family');

                    // *** Person url example (optional: "main_person=I23"): http://localhost/humo-genealogy/family/2/F10?main_person=I23/ ***
                    $url = $personLink->get_person_link($person2, '../');

                    $text = '<a href="' . $htmlEscaper->escHtml($url) . '">' . $htmlEscaper->escHtml($person2->pers_firstname . ' ' . $person2->pers_prefix . $person2->pers_lastname) . '</a>';
                    $tree_check['changes'][$row][1] = $text;

                    $text = '';
                    if ($person->fam_changed_datetime) {
                        $user_name = $this->db_functions->get_user_name($person->fam_changed_user_id);
                        $text .= $htmlEscaper->escHtml($languageDate->show_datetime($person->fam_changed_datetime) . ' ' . $user_name);
                    }
                    $tree_check['changes'][$row][2] = $text;

                    $text = '';
                    if ($person->fam_new_datetime != '1970-01-01 00:00:01') {
                        $user_name = $this->db_functions->get_user_name($person->fam_new_user_id);
                        $text .= $htmlEscaper->escHtml($languageDate->show_datetime($person->fam_new_datetime) . ' ' . $user_name);
                    }
                    $tree_check['changes'][$row][3] = $text;

                    // *** Used for ordering by date - time ***
                    $tree_check['changes'][$row][4] = $person->changed_datetime;
                    $row++;
                }
            }
        }

        if ($tree_check['show_places']) {
            if ($tree_check['editor']) {
                $place_qry = "SELECT * FROM humo_location
                    WHERE (location_changed_datetime IS NOT NULL AND location_changed_user_id=?)
                       OR (location_new_datetime IS NOT NULL AND location_new_user_id=?)
                    ORDER BY COALESCE(location_changed_datetime, location_new_datetime) DESC
                    LIMIT 0," . (int) $tree_check['limit'];
            } else {
                $place_qry = "SELECT * FROM humo_location
                    WHERE location_changed_datetime IS NOT NULL OR location_new_datetime IS NOT NULL
                    ORDER BY COALESCE(location_changed_datetime, location_new_datetime) DESC
                    LIMIT 0," . (int) $tree_check['limit'];
            }

            $place_result = $this->dbh->prepare($place_qry);
            $place_result->execute($tree_check['editor'] ? [$tree_check['editor'], $tree_check['editor']] : []);
            while ($place = $place_result->fetch(PDO::FETCH_OBJ)) {
                $tree_check['changes'][$row][0] = __('Place');

                $url = 'index.php?page=edit_places&place_select=' . urlencode($place->location_location);
                $text = '<a href="' . $htmlEscaper->escHtml($url) . '">' . $htmlEscaper->escHtml($place->location_location) . '</a>';
                $tree_check['changes'][$row][1] = $text;

                $text = '';
                if ($place->location_changed_datetime) {
                    $user_name = $this->db_functions->get_user_name($place->location_changed_user_id);
                    $text .= $htmlEscaper->escHtml($languageDate->show_datetime($place->location_changed_datetime) . ' ' . $user_name);
                }
                $tree_check['changes'][$row][2] = $text;

                $text = '';
                if ($place->location_new_datetime) {
                    $user_name = $this->db_functions->get_user_name($place->location_new_user_id);
                    $text .= $htmlEscaper->escHtml($languageDate->show_datetime($place->location_new_datetime) . ' ' . $user_name);
                }
                $tree_check['changes'][$row][3] = $text;

                $tree_check['changes'][$row][4] = $place->location_changed_datetime ?? $place->location_new_datetime;
                $row++;
            }
        }

        // *** Order array ***
        /*
        function cmp($a, $b)
        {
            //return strcmp($a[4], $b[4]);	// ascending
            return strcmp($b[4], $a[4]);    // descending
        }
        usort($tree_check['changes'], "cmp");
        */
        usort($tree_check['changes'], function ($a, $b) {
            //return strcmp($a[4], $b[4]);	// ascending
            return strcmp($b[4], $a[4]);    // descending
        });

        return $tree_check['changes'];
    }

    public function get_editors($tree_check)
    {
        // *** List of editors, depending of selected items (persons and/ or families) ***
        $select_editor_qry = "(SELECT pers_new_user_id AS user FROM humo_persons WHERE pers_tree_id=?)
            UNION (SELECT pers_changed_user_id AS user FROM humo_persons WHERE pers_tree_id=?)";
        if ($tree_check['show_families']) {
            $select_editor_qry .= " UNION (SELECT fam_new_user_id AS user FROM humo_families WHERE fam_tree_id=?)";
            $select_editor_qry .= " UNION (SELECT fam_changed_user_id AS user FROM humo_families WHERE fam_tree_id=?)";
        }
        if ($tree_check['show_places']) {
            $select_editor_qry .= " UNION (SELECT location_new_user_id AS user FROM humo_location WHERE location_new_user_id IS NOT NULL)";
            $select_editor_qry .= " UNION (SELECT location_changed_user_id AS user FROM humo_location WHERE location_changed_user_id IS NOT NULL)";
        }
        $select_editor_qry .= " ORDER BY user DESC LIMIT 0,50";
        $stmt = $this->dbh->prepare($select_editor_qry);
        $stmt->execute($tree_check['show_families'] ? [$this->tree_id, $this->tree_id, $this->tree_id, $this->tree_id] : [$this->tree_id, $this->tree_id]);
        return $stmt;
    }
}

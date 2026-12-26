<?php

/**
 * July 2023: refactor ancestor.php to MVC
 * 
 * This model is used by multiple ancestor reports (report/ chart/ sheet)
 */

namespace Genealogy\App\Model;

use Genealogy\Include\ProcessLinks;
use Genealogy\App\Model\FamilyModel;

class AncestorModel extends FamilyModel
{
    public function getMainPerson2($id): string
    {
        $main_person = 'I1'; // *** Mainperson of a family ***

        //if (isset($_GET["main_person"])) {
        //    $main_person = $_GET["main_person"];
        //}
        //if (isset($_POST["main_person"])) {
        //    $main_person = $_POST["main_person"];
        //}
        if (isset($id)) {
            // $id=last variable in link: http://127.0.0.1/humo-genealogy/ancestor_report/3/I1180
            $main_person = $id;
        }
        if (isset($_GET["id"])) {
            $main_person = $_GET["id"];
        }
        if (isset($_POST["id"])) {
            $main_person = $_POST["id"];
        }

        return $main_person;
    }

    // *** Parents as [father, mother]. A lone mother can be stored as first partner, so check her sex ***
    private function father_mother($familyDb): array
    {
        $partner1 = $familyDb->partner1_gedcomnumber;
        $partner2 = $familyDb->partner2_gedcomnumber;
        if ($partner1 && !$partner2 && $this->db_functions->(get_person($partner1)->pers_sexe ?? '') == 'F') {
            return ['', $partner1];
        }
        if ($partner2 && !$partner1 && $this->db_functions->(get_person($partner2)->pers_sexe ?? '') == 'M') {
            return [$partner2, ''];
        }
        return [$partner1, $partner2];
    }

    // TODO: use general get_ancestor function.
    // The following is used for ancestor chart, ancestor sheet and ancestor sheet PDF (ASPDF)
    public function get_ancestors2($pers_gedcomnumber, int $generations = 6): array
    {
        // person 01
        $personDb = $this->db_functions->get_person($pers_gedcomnumber);
        $data["gedcomnumber"][1] = $personDb->pers_gedcomnumber ?? '';
        $parent_relation_id[1] = $personDb->parent_relation_id ?? '';
        $data["sexe"][1] = $personDb->pers_sexe ?? '';
        $parent_array[2] = '';
        $parent_array[3] = '';

        if ($parent_relation_id[1]) {
            $parentDb = $this->db_functions->get_family_with_id($parent_relation_id[1]);
            [$parent_array[2], $parent_array[3]] = $this->father_mother($parentDb);
            $data["marr_date"][2] = $parentDb->fam_marr_date;
            $data["marr_place"][2] = $parentDb->fam_marr_place;
        }

        // Loop to find person data
        $count_max = 2 ** $generations;
        // *** hourglass report ***
        if (isset($hourglass) && $hourglass === true) {
            $count_max = pow(2, $data["chosengenanc"]);
        }

        for ($counter = 2; $counter < $count_max; $counter++) {
            $data["gedcomnumber"][$counter] = '';
            $parent_relation_id[$counter] = '';
            $data["sexe"][$counter] = '';
            if ($parent_array[$counter]) {
                $personDb = $this->db_functions->get_person($parent_array[$counter]);
                $data["gedcomnumber"][$counter] = $personDb->pers_gedcomnumber ?? '';
                $parent_relation_id[$counter] = $personDb->parent_relation_id ?? '';
                $data["sexe"][$counter] = $personDb->pers_sexe ?? '';
            }

            $Mcounter = $counter * 2;
            $Fcounter = $Mcounter + 1;
            $parent_array[$Mcounter] = '';
            $parent_array[$Fcounter] = '';
            $data["marr_date"][$Mcounter] = '';
            $data["marr_place"][$Mcounter] = '';
            if ($parent_relation_id[$counter]) {
                $parentDb = $this->db_functions->get_family_with_id($parent_relation_id[$counter]);
                [$parent_array[$Mcounter], $parent_array[$Fcounter]] = $this->father_mother($parentDb);
                $data["marr_date"][$Mcounter] = $parentDb->fam_marr_date;
                $data["marr_place"][$Mcounter] = $parentDb->fam_marr_place;
            }
        }
        return $data;
    }

    function getAncestorHeader($name, $main_person): array
    {
        $processLinks = new ProcessLinks();

        $data['header_active'] = array();
        $data['header_link'] = array();
        $data['header_text'] = array();

        $vars['id'] = $main_person;
        $link = $processLinks->get_link($this->uri_path, 'ancestor_report', $this->tree_id, false, $vars);
        //$link .= 'screen_mode=ancestor_chart';

        $data['header_link'][] = $link;
        $data['header_active'][] = $name == 'Ancestor report' ? 'active' : '';
        $data['header_text'][] = __('Ancestor report');

        // TODO improve paths and variables.
        if ($this->humo_option["url_rewrite"] == 'j') {
            $path = 'ancestor_chart/' . $this->tree_id . '/' . $main_person;
        } else {
            $path = 'index.php?page=ancestor_chart&tree_id=' . $this->tree_id . '&id=' . $main_person;
        }
        $data['header_link'][] = $path;
        $data['header_active'][] = $name == 'Ancestor chart' ? 'active' : '';
        $data['header_text'][] = __('Ancestor chart');

        if ($this->humo_option["url_rewrite"] == 'j') {
            $path = 'ancestor_sheet/' . $this->tree_id . '/' . $main_person;
        } else {
            $path = 'index.php?page=ancestor_sheet&tree_id=' . $this->tree_id . '&id=' . $main_person;
        }
        $data['header_link'][] = $path;
        $data['header_active'][] = $name == 'Ancestor sheet' ? 'active' : '';
        $data['header_text'][] = __('Ancestor sheet');

        // *** Fanchart ***
        $vars['id'] = $main_person;
        $path = $processLinks->get_link($this->uri_path, 'fanchart', $this->tree_id, false, $vars);

        $data['header_link'][] = $path;
        $data['header_active'][] = $name == 'Fanchart' ? 'active' : '';
        $data['header_text'][] = __('Fanchart');

        return $data;
    }
}

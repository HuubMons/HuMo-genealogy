<?php

namespace Genealogy\App\Controller;

use Genealogy\App\Model\AncestorModel;

class AncestorChartController
{
    private $config;

    public function __construct($config)
    {
        $this->config = $config;
    }

    public function list($id): array
    {
        $get_ancestorModel = new AncestorModel($this->config);

        $main_person = $get_ancestorModel->getMainPerson2($id);
        $ancestor_header = $get_ancestorModel->getAncestorHeader('Ancestor chart', $main_person);
        // *** Number of generations in chart, limited because the chart doubles in height per generation ***
        $generations = isset($_GET['generations']) ? max(3, min(8, (int) $_GET['generations'])) : 6;
        $get_ancestors = $get_ancestorModel->get_ancestors2($main_person, $generations);

        $data = array(
            "main_person" => $main_person,
            "ancestor_header" => $ancestor_header,
            "title" => __('Ancestor sheet'),
            "generations" => $generations
        );

        return array_merge($data, $get_ancestors);
    }
}

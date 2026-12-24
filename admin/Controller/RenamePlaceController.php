<?php

namespace Genealogy\Admin\Controller;

use Genealogy\Admin\Models\RenamePlaceModel;

class RenamePlaceController
{
    protected $admin_config;

    public function __construct($admin_config)
    {
        $this->admin_config = $admin_config;
    }

    public function detail(): array
    {
        $renamePlaceModel = new RenamePlaceModel($this->admin_config);

        // Handle bulk geocode before anything else
        $place['geocode_result'] = null;
        if (isset($_POST['place_geocode_all'])) {
            set_time_limit(0);
            $place['geocode_result'] = $renamePlaceModel->geocode_all_missing();
        }

        $renamePlaceModel->update_place();
        $place['delete_result']  = $renamePlaceModel->delete_place();
        $place['result']         = $renamePlaceModel->get_query();
        $place['select']         = $renamePlaceModel->get_place_select();
        $coords                  = $renamePlaceModel->get_location_coords($place['select']);
        $place['lat']            = $coords['lat'];
        $place['lng']            = $coords['lng'];
        $place['location_id']    = $coords['id'];
        $place['without_coords']  = $renamePlaceModel->get_places_without_coords();
        $place['counts']          = $renamePlaceModel->get_counts();
        $place['used_by']         = $renamePlaceModel->get_used_by($place['select']);
        $place['has_google_key']  = $renamePlaceModel->use_google_geocoder();

        return $place;
    }
}

<?php

namespace Genealogy\Admin\Models;

use Genealogy\Admin\Models\AdminBaseModel;

class RenamePlaceModel extends AdminBaseModel
{

    function update_place(): void
    {
        if (isset($_POST['place_change'])) {
            $sql = "UPDATE humo_addresses SET address_place = :place_new WHERE address_place = :place_old";
            $stmt = $this->dbh->prepare($sql);
            $stmt->execute([
                ':place_new' => $_POST['place_new'],
                ':place_old' => $_POST["place_old"]
            ]);

            $sql = "UPDATE humo_sources SET source_place = :place_new WHERE source_place = :place_old";
            $stmt = $this->dbh->prepare($sql);
            $stmt->execute([
                ':place_new' => $_POST['place_new'],
                ':place_old' => $_POST["place_old"]
            ]);

            $sql = "UPDATE humo_connections SET connect_place = :place_new WHERE connect_place = :place_old";
            $stmt = $this->dbh->prepare($sql);
            $stmt->execute([
                ':place_new' => $_POST['place_new'],
                ':place_old' => $_POST["place_old"]
            ]);

            // *** Latitude and longitude. Empty or invalid input is saved as NULL ***
            $latitude = $this->validCoordinate($_POST['loc_lat'] ?? '', 90);
            $longitude = $this->validCoordinate($_POST['loc_lng'] ?? '', 180);

            $user_id = isset($_SESSION['user_id_admin']) ? (int) $_SESSION['user_id_admin'] : null;
            $now = date('Y-m-d H:i:s');

            $sql = "UPDATE humo_location
                SET location_location = :place_new, location_lat = :lat, location_lng = :lng,
                    location_changed_datetime = :now, location_changed_user_id = :user_id,
                    location_new_datetime = COALESCE(location_new_datetime, :now2),
                    location_new_user_id  = COALESCE(location_new_user_id,  :user_id2)
                WHERE location_location = :place_old";
            $stmt = $this->dbh->prepare($sql);
            $stmt->execute([
                ':place_new'  => $_POST['place_new'],
                ':lat'        => $latitude,
                ':lng'        => $longitude,
                ':now'        => $now,
                ':now2'       => $now,
                ':user_id'    => $user_id,
                ':user_id2'   => $user_id,
                ':place_old'  => $_POST['place_old'],
            ]);

            // *** Show changed place again ***
            $_POST["place_select"] = $_POST['place_new'];
        }
    }

    function get_query()
    {
        $place_qry = "(
            SELECT l.location_location as place_edit,
                CASE WHEN NOT EXISTS (SELECT 1 FROM humo_events e WHERE e.place_id = l.location_id)
                      AND NOT EXISTS (SELECT 1 FROM humo_addresses a WHERE a.address_place = l.location_location)
                      AND NOT EXISTS (SELECT 1 FROM humo_sources s WHERE s.source_place = l.location_location)
                      AND NOT EXISTS (SELECT 1 FROM humo_connections c WHERE c.connect_place = l.location_location)
                     THEN 1 ELSE 0 END as place_unused
            FROM humo_location l
            WHERE l.location_location IS NOT NULL AND l.location_location != ''
            GROUP BY l.location_location, place_unused
            )
            UNION (
            SELECT a.address_place as place_edit, 0 as place_unused
            FROM humo_addresses a
            WHERE a.address_place IS NOT NULL AND a.address_place != ''
            GROUP BY a.address_place
            )
            ORDER BY place_edit";

        return $this->dbh->query($place_qry);
    }

    /**
     * Return a coordinate as float, or null if empty, not numeric or outside the range -$max to $max.
     */
    private function validCoordinate($value, int $max): ?float
    {
        $value = trim((string) $value);
        if ($value === '' || !is_numeric($value)) {
            return null;
        }
        $value = (float) $value;
        if ($value < -$max || $value > $max) {
            return null;
        }
        return $value;
    }

    /**
     * Get latitude, longitude and location_id of a place.
     */
    function get_location_coords(string $place): array
    {
        $coords = ['lat' => '', 'lng' => '', 'id' => null];
        if ($place === '') {
            return $coords;
        }

        $stmt = $this->dbh->prepare(
            "SELECT location_id, location_lat, location_lng FROM humo_location
             WHERE location_location = :place LIMIT 1"
        );
        $stmt->execute([':place' => $place]);
        $row = $stmt->fetch(\PDO::FETCH_OBJ);
        if ($row) {
            $coords['lat'] = $row->location_lat ?? '';
            $coords['lng'] = $row->location_lng ?? '';
            $coords['id']  = (int) $row->location_id;
        }
        return $coords;
    }

    /**
     * Summary counts for the badge bar.
     */
    function get_counts(): array
    {
        $stmt = $this->dbh->query(
            "SELECT
                COUNT(DISTINCT l.location_id) AS total,
                COUNT(DISTINCT CASE WHEN l.location_lat IS NOT NULL AND l.location_lng IS NOT NULL THEN l.location_id END) AS with_coords,
                COUNT(DISTINCT CASE WHEN l.location_lat IS NULL OR l.location_lng IS NULL THEN l.location_id END) AS without_coords
             FROM humo_location l
             WHERE l.location_location IS NOT NULL AND l.location_location != ''"
        );
        $row = $stmt->fetch(\PDO::FETCH_OBJ);

        $stmt2 = $this->dbh->query(
            "SELECT COUNT(DISTINCT l.location_id) AS not_used
             FROM humo_location l
             LEFT JOIN humo_events e ON e.place_id = l.location_id
             WHERE e.event_id IS NULL
             AND NOT EXISTS (SELECT 1 FROM humo_addresses a WHERE a.address_place = l.location_location)
             AND NOT EXISTS (SELECT 1 FROM humo_sources s WHERE s.source_place = l.location_location)
             AND NOT EXISTS (SELECT 1 FROM humo_connections c WHERE c.connect_place = l.location_location)"
        );
        $row2 = $stmt2->fetch(\PDO::FETCH_OBJ);

        return [
            'total'          => (int) ($row->total ?? 0),
            'with_coords'    => (int) ($row->with_coords ?? 0),
            'without_coords' => (int) ($row->without_coords ?? 0),
            'not_used'       => (int) ($row2->not_used ?? 0),
        ];
    }

    /**
     * Event, address, source and connection usage counts for a selected place.
     */
    function get_used_by(string $place): array
    {
        if ($place === '') {
            return ['events' => 0, 'addresses' => 0, 'sources' => 0, 'connections' => 0];
        }

        $stmt = $this->dbh->prepare(
            "SELECT COUNT(e.event_id) AS cnt
             FROM humo_location l
             INNER JOIN humo_events e ON e.place_id = l.location_id
             WHERE l.location_location = :place"
        );
        $stmt->execute([':place' => $place]);
        $events = (int) $stmt->fetchColumn();

        $stmt = $this->dbh->prepare("SELECT COUNT(*) FROM humo_addresses WHERE address_place = :place");
        $stmt->execute([':place' => $place]);
        $addresses = (int) $stmt->fetchColumn();

        $stmt = $this->dbh->prepare("SELECT COUNT(*) FROM humo_sources WHERE source_place = :place");
        $stmt->execute([':place' => $place]);
        $sources = (int) $stmt->fetchColumn();

        $stmt = $this->dbh->prepare("SELECT COUNT(*) FROM humo_connections WHERE connect_place = :place");
        $stmt->execute([':place' => $place]);
        $connections = (int) $stmt->fetchColumn();

        return ['events' => $events, 'addresses' => $addresses, 'sources' => $sources, 'connections' => $connections];
    }

    /**
     * Get places without latitude or longitude, with event and other-usage counts.
     */
    function get_places_without_coords(): array
    {
        $stmt = $this->dbh->query(
            "SELECT l.location_id, l.location_location,
                COUNT(DISTINCT e.event_id) AS event_count,
                (SELECT COUNT(*) FROM humo_addresses WHERE address_place = l.location_location)
                + (SELECT COUNT(*) FROM humo_sources WHERE source_place = l.location_location)
                + (SELECT COUNT(*) FROM humo_connections WHERE connect_place = l.location_location) AS other_count
             FROM humo_location l
             LEFT JOIN humo_events e ON e.place_id = l.location_id
             WHERE (l.location_lat IS NULL OR l.location_lng IS NULL)
             AND l.location_location IS NOT NULL AND l.location_location != ''
             GROUP BY l.location_id
             ORDER BY event_count DESC, l.location_location"
        );
        return $stmt->fetchAll(\PDO::FETCH_OBJ);
    }

    /**
     * Delete a place from the location table, only if nothing uses it.
     *
     * @return string 'deleted', 'in_use' or ''
     */
    function delete_place(): string
    {
        if (!isset($_POST['place_delete']) || empty($_POST['place_old'])) {
            return '';
        }
        $place = $_POST['place_old'];

        $sql = "SELECT
            (SELECT COUNT(*) FROM humo_events e INNER JOIN humo_location l ON e.place_id = l.location_id WHERE l.location_location = :place1)
            + (SELECT COUNT(*) FROM humo_addresses WHERE address_place = :place2)
            + (SELECT COUNT(*) FROM humo_sources WHERE source_place = :place3)
            + (SELECT COUNT(*) FROM humo_connections WHERE connect_place = :place4) AS used";
        $stmt = $this->dbh->prepare($sql);
        $stmt->execute([':place1' => $place, ':place2' => $place, ':place3' => $place, ':place4' => $place]);
        if ((int) $stmt->fetchColumn() > 0) {
            return 'in_use';
        }

        $stmt = $this->dbh->prepare("DELETE FROM humo_location WHERE location_location = :place");
        $stmt->execute([':place' => $place]);

        unset($_POST['place_select']);

        return 'deleted';
    }

    function get_place_select(): string
    {
        $place_select = '';
        if (isset($_POST["place_select"]) && $_POST["place_select"]) {
            $place_select = $_POST["place_select"];
        } elseif (isset($_GET["place_select"]) && $_GET["place_select"]) {
            $place_select = $_GET["place_select"];
        }
        return $place_select;
    }

    /**
     * Geocode all event-linked places that are missing coordinates, using Nominatim.
     * Respects the 1 request/second policy with sleep(1) between requests.
     */
    private function get_setting(string $variable): string
    {
        try {
            $stmt = $this->dbh->prepare("SELECT setting_value FROM humo_settings WHERE setting_variable = :var LIMIT 1");
            $stmt->execute([':var' => $variable]);
            $row = $stmt->fetch(\PDO::FETCH_OBJ);
            return trim((string) ($row->setting_value ?? ''));
        } catch (\Exception $e) {
            return '';
        }
    }

    function get_google_api_key(): string
    {
        return $this->get_setting('google_api_key');
    }

    function use_google_geocoder(): bool
    {
        $key = $this->get_setting('google_api_key');
        $map = $this->get_setting('use_world_map');
        return $key !== '' && $map === 'Google';
    }

    function geocode_all_missing(): array
    {
        $stmt = $this->dbh->query(
            "SELECT l.location_id, l.location_location
             FROM humo_location l
             INNER JOIN humo_events e ON e.place_id = l.location_id
             WHERE (l.location_lat IS NULL OR l.location_lng IS NULL)
             AND l.location_location IS NOT NULL AND l.location_location != ''
             GROUP BY l.location_id
             ORDER BY l.location_location"
        );
        $locations  = $stmt->fetchAll(\PDO::FETCH_OBJ);
        $use_google = $this->use_google_geocoder();
        $google_key = $use_google ? $this->get_google_api_key() : '';

        $found     = 0;
        $not_found = [];
        $user_id   = isset($_SESSION['user_id_admin']) ? (int) $_SESSION['user_id_admin'] : null;
        $now       = date('Y-m-d H:i:s');
        $upd = $this->dbh->prepare(
            "UPDATE humo_location
             SET location_lat = :lat, location_lng = :lng,
                 location_changed_datetime = :now, location_changed_user_id = :user_id,
                 location_new_datetime = COALESCE(location_new_datetime, :now2),
                 location_new_user_id  = COALESCE(location_new_user_id,  :user_id2)
             WHERE location_id = :id"
        );

        foreach ($locations as $loc) {
            $lat = null;
            $lng = null;

            if ($use_google) {
                $url = 'https://maps.googleapis.com/maps/api/geocode/json?address='
                     . urlencode($loc->location_location) . '&key=' . urlencode($google_key);
                $ctx = stream_context_create(['http' => ['timeout' => 10]]);
                $json = @file_get_contents($url, false, $ctx);
                $data = $json ? json_decode($json, true) : null;
                if (!empty($data['results'][0]['geometry']['location']['lat'])) {
                    $lat = (float) $data['results'][0]['geometry']['location']['lat'];
                    $lng = (float) $data['results'][0]['geometry']['location']['lng'];
                }
                usleep(200000); // 0.2 s — well within Google's rate limits
            } else {
                $url = 'https://nominatim.openstreetmap.org/search?format=json&limit=1&q='
                     . urlencode($loc->location_location);
                $ctx = stream_context_create(['http' => [
                    'header'  => "User-Agent: HuMo-genealogy/1.0\r\n",
                    'timeout' => 10,
                ]]);
                $json = @file_get_contents($url, false, $ctx);
                $data = $json ? json_decode($json, true) : null;
                if (!empty($data[0]['lat'])) {
                    $lat = (float) $data[0]['lat'];
                    $lng = (float) $data[0]['lon'];
                }
                sleep(1); // Nominatim policy: max 1 req/s
            }

            if ($lat !== null && $lng !== null) {
                $upd->execute([':lat' => $lat, ':lng' => $lng, ':id' => $loc->location_id,
                    ':now' => $now, ':now2' => $now, ':user_id' => $user_id, ':user_id2' => $user_id]);
                $found++;
            } else {
                $not_found[] = $loc->location_location;
            }
        }

        return [
            'found'      => $found,
            'not_found'  => $not_found,
            'total'      => count($locations),
            'use_google' => $use_google,
        ];
    }
}

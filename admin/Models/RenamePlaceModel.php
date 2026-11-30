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

            $sql = "UPDATE humo_location
                SET location_location = :place_new, location_lat = :lat, location_lng = :lng
                WHERE location_location = :place_old";
            $stmt = $this->dbh->prepare($sql);
            $stmt->execute([
                ':place_new' => $_POST['place_new'],
                ':lat' => $latitude,
                ':lng' => $longitude,
                ':place_old' => $_POST['place_old']
            ]);

            // *** Show changed place again ***
            $_POST["place_select"] = $_POST['place_new'];
        }
    }

    function get_query()
    {
        $place_qry = "(
            SELECT location_location as place_edit FROM humo_location GROUP BY location_location
            )
            UNION (
            SELECT address_place as place_edit FROM humo_addresses GROUP BY address_place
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
     * Get latitude and longitude of a place.
     */
    function get_location_coords(string $place): array
    {
        $coords = ['lat' => '', 'lng' => ''];
        if ($place === '') {
            return $coords;
        }

        $stmt = $this->dbh->prepare("SELECT location_lat, location_lng FROM humo_location WHERE location_location = :place LIMIT 1");
        $stmt->execute([':place' => $place]);
        $row = $stmt->fetch(\PDO::FETCH_OBJ);
        if ($row) {
            $coords['lat'] = $row->location_lat ?? '';
            $coords['lng'] = $row->location_lng ?? '';
        }
        return $coords;
    }

    /**
     * Get places without latitude or longitude, with the number of events that use the place.
     * other_count: number of addresses, sources and connections that use the place name.
     */
    function get_places_without_coords(): array
    {
        $stmt = $this->dbh->query("SELECT l.location_location, COUNT(e.event_id) AS event_count,
            (SELECT COUNT(*) FROM humo_addresses WHERE address_place = l.location_location)
            + (SELECT COUNT(*) FROM humo_sources WHERE source_place = l.location_location)
            + (SELECT COUNT(*) FROM humo_connections WHERE connect_place = l.location_location) AS other_count
            FROM humo_location l
            LEFT JOIN humo_events e ON e.place_id = l.location_id
            WHERE (l.location_lat IS NULL OR l.location_lng IS NULL)
            AND l.location_location IS NOT NULL AND l.location_location != ''
            GROUP BY l.location_location
            ORDER BY event_count DESC, l.location_location");
        return $stmt->fetchAll(\PDO::FETCH_OBJ);
    }

    /**
     * Delete a place from the location table, only if nothing uses it.
     * (Events are connected to a place by id. Deleting a used place would remove the place from those events.)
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

        // *** Select no place after deleting ***
        unset($_POST['place_select']);

        return 'deleted';
    }

    function get_place_select(): string
    {
        $place_select = '';
        if (isset($_POST["place_select"]) && $_POST["place_select"]) {
            $place_select = $_POST["place_select"];
        }
        return $place_select;
    }
}

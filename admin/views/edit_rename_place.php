<?php

/**
 * Rename places.
 */

// *** Safety line ***
if (!defined('ADMIN_PAGE')) {
    exit;
}
?>

<h1 class="center"><?= __('Rename places'); ?></h1>

<div class="p-3 my-md-2 genealogy_search container-md">
    <div class="row">
        <div class="col-auto">
            <label for="count_places" class="col-form-label">
                <?= (int) $place['result']->rowCount(); ?> <?= $HtmlEscaper->escHtml(__('Places')); ?>.
            </label>
        </div>

        <div class="col-auto">
            <label for="place_select" class="col-form-label">
                <?= $HtmlEscaper->escHtml(__('Select location')); ?>
            </label>
        </div>
        <div class="col-3">
            <form method="POST" action="index.php?page=edit_places">
                <select size="1" id="place_select" name="place_select" class="form-select form-select-sm" onChange="this.form.submit();">
                    <?php
                    while ($person = $place['result']->fetch(PDO::FETCH_OBJ)) {
                        if ($person->place_edit != '') {
                    ?>
                            <option value="<?= $HtmlEscaper->escHtml((string) $person->place_edit); ?>" <?= $place['select'] == $person->place_edit ? ' selected' : ''; ?>>
                                <?= $HtmlEscaper->escHtml((string) $person->place_edit); ?>
                            </option>
                    <?php
                        }
                    }
                    ?>
                </select>
            </form>
        </div>

        <?php /*
        <div class="col-auto">
            <input type="submit" name="dummy8" value="<?= __('Select'); ?>" class="btn btn-sm btn-success">
        </div>
        */ ?>
    </div>
</div>

<!-- Change selected place -->
<?php if ($place['select']) { ?>
    <form method="POST" action="index.php?page=edit_places" class="mt-4">
        <input type="hidden" name="place_old" value="<?= $HtmlEscaper->escHtml((string) $place['select']); ?>">

        <div class="row mb-2">
            <div class="col-2"></div>

            <div class="col-2">
                <label for="place_new" class="col-form-label">
                    <?= $HtmlEscaper->escHtml(__('Change location')); ?>:
                </label>
            </div>

            <div class="col-5">
                <input type="text" id="place_new" name="place_new" value="<?= $HtmlEscaper->escHtml((string) $place['select']); ?>" size="60" class="form-control form-control-sm">
            </div>
        </div>

        <div class="row mb-2">
            <div class="col-2"></div>

            <div class="col-2">
                <label for="loc_lat" class="col-form-label"><?= $HtmlEscaper->escHtml(__('Latitude')); ?>:</label>
            </div>

            <div class="col-2">
                <input type="text" id="loc_lat" name="loc_lat" value="<?= $HtmlEscaper->escHtml((string) $place['lat']); ?>" placeholder="12.345678" class="form-control form-control-sm">
            </div>

            <div class="col-auto">
                <label for="loc_lng" class="col-form-label"><?= $HtmlEscaper->escHtml(__('Longitude')); ?>:</label>
            </div>

            <div class="col-2">
                <input type="text" id="loc_lng" name="loc_lng" value="<?= $HtmlEscaper->escHtml((string) $place['lng']); ?>" placeholder="123.456789" class="form-control form-control-sm">
            </div>

            <div class="col-auto">
                <button type="button" id="geocode_button" class="btn btn-sm btn-outline-primary"><?= $HtmlEscaper->escHtml(__('Geocode from name')); ?></button>
            </div>
        </div>

        <div class="row mb-2">
            <div class="col-4"></div>
            <div class="col-6">
                <div id="geocode_status" class="small"></div>
                <div class="form-text">
                    <?= $HtmlEscaper->escHtml(__('Looks up the coordinates of the place name at OpenStreetMap Nominatim, only when you click the button. Empty fields are saved as no coordinates.')); ?>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-4"></div>
            <div class="col-2">
                <input type="submit" name="place_change" value="<?= $HtmlEscaper->escHtml(__('Save')); ?>" class="btn btn-sm btn-success">
            </div>
        </div>
    </form>

    <script>
        // Look up latitude and longitude of the place name at OpenStreetMap Nominatim (one request per click).
        document.getElementById('geocode_button').addEventListener('click', function() {
            var name = document.getElementById('place_new').value.trim();
            var status = document.getElementById('geocode_status');
            if (name === '') {
                return;
            }

            status.className = 'small text-muted';
            status.textContent = <?= json_encode(__('Searching...')); ?>;

            fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(name))
                .then(function(response) {
                    return response.json();
                })
                .then(function(data) {
                    if (data.length > 0) {
                        document.getElementById('loc_lat').value = parseFloat(data[0].lat).toFixed(6);
                        document.getElementById('loc_lng').value = parseFloat(data[0].lon).toFixed(6);
                        status.className = 'small text-success';
                        status.textContent = <?= json_encode(__('Found. Check the coordinates and save.')); ?>;
                    } else {
                        status.className = 'small text-danger';
                        status.textContent = <?= json_encode(__('Not found. Try a more specific name or enter the coordinates manually.')); ?>;
                    }
                })
                .catch(function() {
                    status.className = 'small text-danger';
                    status.textContent = <?= json_encode(__('The request failed. Enter the coordinates manually.')); ?>;
                });
        });
    </script>
<?php
}
?>

<!-- Places without coordinates -->
<div class="row mt-5">
    <div class="col-10 offset-1">
        <?php if ($place['delete_result'] == 'deleted') { ?>
            <div class="alert alert-success"><?= $HtmlEscaper->escHtml(__('The place is deleted.')); ?></div>
        <?php } elseif ($place['delete_result'] == 'in_use') { ?>
            <div class="alert alert-warning"><?= $HtmlEscaper->escHtml(__('The place is still used and is not deleted.')); ?></div>
        <?php } ?>

        <h4>
            <?= $HtmlEscaper->escHtml(__('Places without coordinates')); ?>
            <span class="badge text-bg-secondary"><?= count($place['without_coords']); ?></span>
        </h4>

        <?php if (count($place['without_coords']) > 0) { ?>
            <p class="small"><?= $HtmlEscaper->escHtml(__('Click a place to select it, then use Geocode from name and Save. A place that is not used can be deleted.')); ?></p>

            <table class="table table-sm table-hover">
                <thead class="table-light">
                    <tr>
                        <th><?= $HtmlEscaper->escHtml(__('Place')); ?></th>
                        <th><?= $HtmlEscaper->escHtml(__('Events')); ?></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($place['without_coords'] as $without_coords) { ?>
                        <?php $unused = ((int) $without_coords->event_count + (int) $without_coords->other_count) == 0; ?>
                        <tr>
                            <td>
                                <?php if ($unused) { ?>
                                    <?= $HtmlEscaper->escHtml((string) $without_coords->location_location); ?>
                                <?php } else { ?>
                                    <form method="POST" action="index.php?page=edit_places">
                                        <input type="hidden" name="place_select" value="<?= $HtmlEscaper->escHtml((string) $without_coords->location_location); ?>">
                                        <button type="submit" class="btn btn-link btn-sm p-0"><?= $HtmlEscaper->escHtml((string) $without_coords->location_location); ?></button>
                                    </form>
                                <?php } ?>
                            </td>
                            <td><?= (int) $without_coords->event_count; ?></td>
                            <td>
                                <?php if ($unused) { ?>
                                    <form method="POST" action="index.php?page=edit_places" onsubmit="return confirm(<?= $HtmlEscaper->escHtml(json_encode(__('Delete this place from the database?'))); ?>);">
                                        <input type="hidden" name="place_old" value="<?= $HtmlEscaper->escHtml((string) $without_coords->location_location); ?>">
                                        <button type="submit" name="place_delete" value="1" class="btn btn-sm btn-outline-danger"><?= $HtmlEscaper->escHtml(__('Delete')); ?></button>
                                    </form>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <p class="text-success"><?= $HtmlEscaper->escHtml(__('All places have coordinates.')); ?></p>
        <?php } ?>
    </div>
</div>

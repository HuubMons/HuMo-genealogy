<?php

/**
 * Places editor.
 */

// *** Safety line ***
if (!defined('ADMIN_PAGE')) {
    exit;
}

$counts        = $place['counts'];
$without_coords = $place['without_coords'];
$without_total = count($without_coords);
$geocode_count      = count(array_filter($without_coords, fn($r) => (int) $r->event_count > 0));
$geocode_secs_each  = $place['has_google_key'] ? 0.3 : 1.25;
$geocode_secs       = (int) round($geocode_count * $geocode_secs_each);
$geocode_min        = (int) floor($geocode_secs / 60);
$geocode_sec_r      = $geocode_secs % 60;
?>

<link rel="stylesheet" href="../assets/leaflet/leaflet.css">
<script src="../assets/leaflet/leaflet.js"></script>

<h1 class="center"><?= __('Places'); ?></h1>

<!-- Badge bar -->
<div class="text-center mb-3">
    <span class="badge rounded-pill fs-6 me-1" style="background:#2a7a4f">
        <?= (int) $counts['total']; ?> <?= $HtmlEscaper->escHtml(__('places')); ?>
    </span>
    <span class="badge rounded-pill fs-6 me-1" style="background:#1a6699">
        <?= (int) $counts['with_coords']; ?> <?= $HtmlEscaper->escHtml(__('with coordinates')); ?>
    </span>
    <span class="badge rounded-pill fs-6 me-1" style="background:#c05800">
        <?= (int) $counts['without_coords']; ?> <?= $HtmlEscaper->escHtml(__('without coordinates')); ?>
    </span>
    <span class="badge rounded-pill fs-6" id="not_used_badge" role="button" title="<?= $HtmlEscaper->escHtml(__('Show only not used places')); ?>" style="background:#8b1a1a;cursor:pointer">
        <?= (int) $counts['not_used']; ?> <?= $HtmlEscaper->escHtml(__('not used')); ?>
    </span>
</div>

<div class="p-3 my-md-2 genealogy_search container-md">

    <!-- Geocode-all result -->
    <?php if ($place['geocode_result'] !== null): ?>
        <?php $gr = $place['geocode_result']; ?>
        <div class="alert alert-<?= $gr['found'] > 0 ? 'success' : 'warning'; ?> mb-3">
            <?php
            printf(
                $HtmlEscaper->escHtml(__('%d of %d locations geocoded successfully.')),
                (int) $gr['found'],
                (int) $gr['total']
            );
            ?>
            <span class="text-muted small ms-2">(<?= $gr['use_google'] ? 'Google' : 'OpenStreetMap'; ?>)</span>
            <?php if (!empty($gr['not_found'])): ?>
                <br><?= $HtmlEscaper->escHtml(__('Not found:')); ?>
                <?= $HtmlEscaper->escHtml(implode(', ', $gr['not_found'])); ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Delete result -->
    <?php if ($place['delete_result'] === 'deleted'): ?>
        <div class="alert alert-success mb-3"><?= $HtmlEscaper->escHtml(__('The place is deleted.')); ?></div>
    <?php elseif ($place['delete_result'] === 'in_use'): ?>
        <div class="alert alert-warning mb-3"><?= $HtmlEscaper->escHtml(__('The place is still used and is not deleted.')); ?></div>
    <?php endif; ?>

    <!-- Select + filter row -->
    <div class="row align-items-center mb-3">
        <div class="col-auto">
            <label class="col-form-label fw-semibold"><?= $HtmlEscaper->escHtml(__('Select place')); ?></label>
        </div>
        <div class="col-5">
            <form method="POST" action="index.php?page=edit_places" id="place_select_form">
                <select size="1" id="place_select" name="place_select"
                        class="form-select form-select-sm" onChange="this.form.submit();">
                    <option value=""></option>
                    <?php while ($row = $place['result']->fetch(PDO::FETCH_OBJ)):
                        if ($row->place_edit != ''): ?>
                            <option value="<?= $HtmlEscaper->escHtml((string) $row->place_edit); ?>"
                                    data-unused="<?= !empty($row->place_unused) ? '1' : '0'; ?>"
                                    <?= $place['select'] == $row->place_edit ? 'selected' : ''; ?>>
                                <?= $HtmlEscaper->escHtml((string) $row->place_edit); ?>
                            </option>
                    <?php   endif;
                    endwhile; ?>
                </select>
            </form>
        </div>
        <div class="col-3">
            <input type="text" id="place_filter" autocomplete="off"
                   placeholder="<?= $HtmlEscaper->escHtml(__('Filter places…')); ?>"
                   class="form-control form-control-sm">
        </div>
        <div class="col-auto">
            <div class="form-check mb-0">
                <input class="form-check-input" type="checkbox" id="place_unused_only">
                <label class="form-check-label small" for="place_unused_only"><?= $HtmlEscaper->escHtml(__('Only not used')); ?></label>
            </div>
        </div>
        <div class="col-auto text-muted" style="font-size:12px">
            <?= (int) $counts['total']; ?> <?= $HtmlEscaper->escHtml(__('places')); ?>
        </div>
    </div>

    <!-- Edit form + map -->
    <?php if ($place['select']): ?>
        <?php
        $ub      = $place['used_by'];
        $ub_parts = [];
        if ($ub['events'])    $ub_parts[] = $ub['events'] . ' ' . __('events');
        if ($ub['addresses']) $ub_parts[] = $ub['addresses'] . ' ' . __('addresses');
        if ($ub['sources'])   $ub_parts[] = $ub['sources'] . ' ' . __('sources');
        if (!empty($ub['connections'])) $ub_parts[] = $ub['connections'] . ' ' . __('connections');
        $has_coords = ($place['lat'] !== '' && $place['lng'] !== '');
        ?>
        <div class="row mb-4">
            <!-- Form card -->
            <div class="col-md-7">
                <div class="bg-light border rounded p-3 h-100">
                    <div class="fw-bold mb-3" style="font-size:15px">
                        <?= $HtmlEscaper->escHtml((string) $place['select']); ?>
                    </div>

                    <form method="POST" action="index.php?page=edit_places" id="edit_place_form">
                        <input type="hidden" name="place_old"
                               value="<?= $HtmlEscaper->escHtml((string) $place['select']); ?>">

                        <div class="row mb-2 align-items-center">
                            <label class="col-3 col-form-label col-form-label-sm">
                                <?= $HtmlEscaper->escHtml(__('Name')); ?>
                            </label>
                            <div class="col-9">
                                <input type="text" id="place_new" name="place_new"
                                       value="<?= $HtmlEscaper->escHtml((string) $place['select']); ?>"
                                       class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="row mb-2 align-items-center">
                            <label class="col-3 col-form-label col-form-label-sm">
                                <?= $HtmlEscaper->escHtml(__('Latitude')); ?>
                            </label>
                            <div class="col-4">
                                <input type="text" id="loc_lat" name="loc_lat"
                                       value="<?= $HtmlEscaper->escHtml((string) $place['lat']); ?>"
                                       placeholder="41.800995"
                                       class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="row mb-2 align-items-center">
                            <label class="col-3 col-form-label col-form-label-sm">
                                <?= $HtmlEscaper->escHtml(__('Longitude')); ?>
                            </label>
                            <div class="col-4">
                                <input type="text" id="loc_lng" name="loc_lng"
                                       value="<?= $HtmlEscaper->escHtml((string) $place['lng']); ?>"
                                       placeholder="-72.723389"
                                       class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-3"></div>
                            <div class="col-9">
                                <button type="button" id="geocode_button"
                                        class="btn btn-sm btn-outline-primary mb-1">
                                    &#8659; <?= $HtmlEscaper->escHtml(__('Geocode from name')); ?>
                                </button>
                                <div id="geocode_status" class="small mb-1"></div>
                                        <div class="form-text">
                                    <?= $HtmlEscaper->escHtml(__('Drag the marker to fine-tune the location — the coordinate fields update automatically. The Geocode button looks up coordinates by name. Click Save to apply all changes.')); ?>
                                </div>
                            </div>
                        </div>

                        <?php if ($ub_parts): ?>
                            <div class="row mb-3 align-items-center">
                                <div class="col-3 col-form-label col-form-label-sm text-muted">
                                    <?= $HtmlEscaper->escHtml(__('Used by')); ?>
                                </div>
                                <div class="col-9" style="font-size:13px;color:#555">
                                    <?= $HtmlEscaper->escHtml(implode(', ', $ub_parts)); ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="row">
                            <div class="col-3"></div>
                            <div class="col-9 d-flex gap-2">
                                <input type="submit" name="place_change"
                                       value="<?= $HtmlEscaper->escHtml(__('Save')); ?>"
                                       class="btn btn-sm btn-success">
                                <?php if (!$ub_parts): ?>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger place-delete-btn"
                                            data-place="<?= $HtmlEscaper->escHtml((string) $place['select']); ?>">
                                        <?= $HtmlEscaper->escHtml(__('Delete')); ?>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Leaflet map -->
            <div class="col-md-5">
                <div id="edit_place_map" style="height:350px;border-radius:6px;border:1px solid #dee2e6"></div>
            </div>
        </div>

        <script>
            // *** Leaflet edit map ***
            var editMap = L.map('edit_place_map');
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://osm.org/copyright">OpenStreetMap</a>'
            }).addTo(editMap);

            var editMarker = null;

            function addDraggableMarker(lat, lng) {
                if (editMarker) {
                    editMarker.setLatLng([lat, lng]);
                } else {
                    editMarker = L.marker([lat, lng], { draggable: true }).addTo(editMap);
                    editMarker.on('dragend', function(e) {
                        var pos = e.target.getLatLng();
                        document.getElementById('loc_lat').value = pos.lat.toFixed(6);
                        document.getElementById('loc_lng').value = pos.lng.toFixed(6);
                    });
                }
            }

            <?php if ($has_coords): ?>
                editMap.setView([<?= (float) $place['lat']; ?>, <?= (float) $place['lng']; ?>], 10);
                addDraggableMarker(<?= (float) $place['lat']; ?>, <?= (float) $place['lng']; ?>);
            <?php else: ?>
                editMap.setView([20, 0], 2);
            <?php endif; ?>

            // *** Geocode button ***
            document.getElementById('geocode_button').addEventListener('click', function() {
                var name   = document.getElementById('place_new').value.trim();
                var status = document.getElementById('geocode_status');
                if (name === '') return;

                status.className   = 'small text-muted';
                status.textContent = <?= json_encode(__('Searching…')); ?>;

                fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(name))
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        if (data.length > 0) {
                            var lat = parseFloat(data[0].lat).toFixed(6);
                            var lng = parseFloat(data[0].lon).toFixed(6);
                            document.getElementById('loc_lat').value = lat;
                            document.getElementById('loc_lng').value = lng;
                            addDraggableMarker(parseFloat(lat), parseFloat(lng));
                            editMap.setView([parseFloat(lat), parseFloat(lng)], 10);
                            status.className   = 'small text-success';
                            status.textContent = <?= json_encode(__('Found. Check the coordinates on the map, then Save.')); ?>;
                        } else {
                            status.className   = 'small text-danger';
                            status.textContent = <?= json_encode(__('Not found. Try a more specific name or enter coordinates manually.')); ?>;
                        }
                    })
                    .catch(function() {
                        status.className   = 'small text-danger';
                        status.textContent = <?= json_encode(__('Request failed. Enter coordinates manually.')); ?>;
                    });
            });
        </script>
    <?php endif; ?>

    <!-- Places without coordinates -->
    <div class="mt-4">
        <div class="d-flex align-items-center gap-3 mb-2 flex-wrap">
            <h4 class="mb-0">
                <?= $HtmlEscaper->escHtml(__('Places without coordinates')); ?>
                <span class="badge text-bg-secondary"><?= $without_total; ?></span>
            </h4>

            <?php if ($geocode_count > 0): ?>
                <form method="POST" action="index.php?page=edit_places" id="geocode_all_form">
                    <button type="button" class="btn btn-sm btn-outline-secondary"
                            onclick="confirmGeocodeAll()">
                        &#8659; <?= $HtmlEscaper->escHtml(__('Geocode all missing')); ?>
                        (<?= $geocode_count; ?>)
                    </button>
                    <input type="hidden" name="place_geocode_all" value="1">
                    <span class="text-muted small ms-1">
                        ~<?php
                        if ($geocode_min > 0) {
                            echo $geocode_min . ' ' . __('min');
                            if ($geocode_sec_r > 0) echo ' ' . $geocode_sec_r . ' ' . __('s');
                        } else {
                            echo $geocode_secs . ' ' . __('s');
                        }
                        ?> <?= $HtmlEscaper->escHtml(__('estimated')); ?>
                    </span>
                </form>
            <?php endif; ?>
        </div>

        <?php if ($without_total > 0): ?>
            <p class="small text-muted mb-2">
                <?= $HtmlEscaper->escHtml(__('Click a place name to load it in the editor above. Unused places (no events, no other references) can be deleted.')); ?>
            </p>

            <table class="table table-sm table-hover">
                <thead class="table-light">
                    <tr>
                        <th><?= $HtmlEscaper->escHtml(__('Place')); ?></th>
                        <th><?= $HtmlEscaper->escHtml(__('Events')); ?></th>
                        <th>
                            <abbr title="<?= $HtmlEscaper->escHtml(__('Shared addresses and source records that mention this place name')); ?>">
                                <?= $HtmlEscaper->escHtml(__('Other uses')); ?>
                            </abbr>
                        </th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $row_index  = 0;
                    $extra_count = max(0, $without_total - 25);
                    foreach ($without_coords as $wc):
                        $row_index++;
                        $is_extra  = $row_index > 25;
                        $ev_count  = (int) $wc->event_count;
                        $oth_count = (int) $wc->other_count;
                        $deletable = ($ev_count + $oth_count) === 0;
                    ?>
                        <tr<?= $is_extra ? ' class="place-extra" style="display:none"' : ''; ?>>
                            <td>
                                <?php if ($ev_count > 0): ?>
                                    <form method="POST" action="index.php?page=edit_places" style="display:inline">
                                        <input type="hidden" name="place_select"
                                               value="<?= $HtmlEscaper->escHtml((string) $wc->location_location); ?>">
                                        <button type="submit" class="btn btn-link btn-sm p-0">
                                            <?= $HtmlEscaper->escHtml((string) $wc->location_location); ?>
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <?= $HtmlEscaper->escHtml((string) $wc->location_location); ?>
                                <?php endif; ?>
                            </td>
                            <td><?= $ev_count; ?></td>
                            <td><?= $oth_count; ?></td>
                            <td>
                                <?php if ($deletable): ?>
                                    <form method="POST" action="index.php?page=edit_places" style="display:inline" class="place-delete-form">
                                        <input type="hidden" name="place_old"
                                               value="<?= $HtmlEscaper->escHtml((string) $wc->location_location); ?>">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger place-delete-btn"
                                                data-place="<?= $HtmlEscaper->escHtml((string) $wc->location_location); ?>">
                                            <?= $HtmlEscaper->escHtml(__('Delete')); ?>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if ($extra_count > 0): ?>
                        <tr id="show_more_row">
                            <td colspan="4" class="text-muted">
                                … <?= $extra_count; ?> <?= $HtmlEscaper->escHtml(__('more')); ?>
                                <a href="#" id="show_more_link">
                                    <?= $HtmlEscaper->escHtml(__('Show all')); ?>
                                </a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <p class="text-muted small mt-1">
                <?= $HtmlEscaper->escHtml(__('Other uses = shared addresses and source records.')); ?>
            </p>
        <?php else: ?>
            <p class="text-success"><?= $HtmlEscaper->escHtml(__('All places have coordinates.')); ?></p>
        <?php endif; ?>
    </div>

    <!-- Bottom note -->
    <p class="text-muted small mt-4 border-top pt-2">
        <?= $HtmlEscaper->escHtml(__('Map provider and API keys are configured in Editor › World map.')); ?>
    </p>
</div>


<!-- Confirmation modal (delete place / geocode all) -->
<div class="modal fade" id="place_confirm_modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="place_confirm_title"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= $HtmlEscaper->escHtml(__('Close')); ?>"></button>
            </div>
            <div class="modal-body" id="place_confirm_body"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal"><?= $HtmlEscaper->escHtml(__('Cancel')); ?></button>
                <button type="button" class="btn btn-sm btn-danger" id="place_confirm_ok"></button>
            </div>
        </div>
    </div>
</div>

<script>
    // *** Filter places dropdown ***
    // Safari ignores display:none on <option> elements, so we rebuild the list instead.
    var allPlaceOptions = (function() {
        var sel = document.getElementById('place_select');
        var list = [];
        for (var i = 0; i < sel.options.length; i++) {
            var o = sel.options[i];
            list.push({ value: o.value, text: o.text, unused: o.getAttribute('data-unused') === '1' });
        }
        return list;
    })();

    function applyPlaceFilter() {
        var filter = document.getElementById('place_filter').value.toLowerCase();
        var unusedOnly = document.getElementById('place_unused_only').checked;
        var sel = document.getElementById('place_select');
        var currentVal = sel.value;
        sel.innerHTML = '';
        allPlaceOptions.forEach(function(o) {
            if (o.value === '') { sel.appendChild(new Option('', '')); return; }
            var matchesText = o.text.toLowerCase().indexOf(filter) !== -1;
            var matchesUnused = !unusedOnly || o.unused;
            if (matchesText && matchesUnused) {
                var opt = new Option(o.text, o.value);
                if (o.value === currentVal) opt.selected = true;
                sel.appendChild(opt);
            }
        });
    }
    document.getElementById('place_filter').addEventListener('input', applyPlaceFilter);
    document.getElementById('place_unused_only').addEventListener('change', applyPlaceFilter);
    document.getElementById('not_used_badge').addEventListener('click', function() {
        var checkbox = document.getElementById('place_unused_only');
        checkbox.checked = !checkbox.checked;
        applyPlaceFilter();
        document.getElementById('place_select').focus();
    });

    // *** Show all hidden rows ***
    <?php if ($extra_count > 0): ?>
        document.getElementById('show_more_link').addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelectorAll('.place-extra').forEach(function(r) { r.style.display = ''; });
            document.getElementById('show_more_row').style.display = 'none';
        });
    <?php endif; ?>

    // *** Geocode-all confirmation ***
    function confirmGeocodeAll() {
        var msg = <?= json_encode(sprintf(
            __('This will look up coordinates for %d locations one by one (1 per second). Estimated time: %s. Continue?'),
            $geocode_count,
            ($geocode_min > 0
                ? $geocode_min . ' ' . __('min') . ($geocode_sec_r > 0 ? ' ' . $geocode_sec_r . ' ' . __('s') : '')
                : $geocode_secs . ' ' . __('s'))
        )); ?>;
        showPlaceConfirm(
            <?= json_encode(__('Geocode all missing')); ?>,
            msg,
            <?= json_encode(__('Continue')); ?>,
            function() { document.getElementById('geocode_all_form').submit(); }
        );
    }

    // *** Confirmation modal ***
    var placeConfirmAction = null;
    function showPlaceConfirm(title, body, okLabel, action) {
        document.getElementById('place_confirm_title').textContent = title;
        document.getElementById('place_confirm_body').textContent = body;
        document.getElementById('place_confirm_ok').textContent = okLabel;
        placeConfirmAction = action;
        new bootstrap.Modal(document.getElementById('place_confirm_modal')).show();
    }
    document.getElementById('place_confirm_ok').addEventListener('click', function() {
        bootstrap.Modal.getInstance(document.getElementById('place_confirm_modal')).hide();
        if (placeConfirmAction) {
            var action = placeConfirmAction;
            placeConfirmAction = null;
            action();
        }
    });

    // *** Delete place buttons ***
    document.querySelectorAll('.place-delete-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var place = btn.getAttribute('data-place') || '';
            var form = btn.closest('form');
            showPlaceConfirm(
                <?= json_encode(__('Delete place')); ?>,
                <?= json_encode(__('Delete this place from the database?')); ?> + (place ? ' (' + place + ')' : ''),
                <?= json_encode(__('Delete')); ?>,
                function() {
                    if (!form) return;
                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'place_delete';
                    input.value = '1';
                    form.appendChild(input);
                    form.submit();
                }
            );
        });
    });
</script>

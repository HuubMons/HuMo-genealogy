<?php

/**
 * First test scipt made by: Klaas de Winkel
 * Graphical script made by: Theo Huitema
 * Graphical part: better lay-out (colours) and pictures made by: Rene Janssen
 * Graphical part: improved lay-out by: Huub Mons.
 * Ancestor sheet, PDF export for ancestor report and ancestor sheet, image generation for chart made by: Yossi Beck.
 * July 2011 Huub: translated all variables to english.
 * July 2024 Huub: removed doublescroll and html2canvas. Just use browser to print and scroll.
 */

$ancestorBox = new \Genealogy\Include\AncestorBox();

// *** Check if person gedcomnumber is valid ***
$db_functions->check_person($data["main_person"]);

$generations = $data["generations"];

// *** The last column needs 30px per box, so the height doubles for each generation above 6 ***
$chart_height = max(960, 30 * 2 ** ($generations - 1));
$chart_top = 120;

// *** First three columns overlap horizontally, the next columns are 220px apart ***
$column_left = [1 => 10, 2 => 58, 3 => 120];
for ($generation = 4; $generation <= $generations; $generation++) {
    $column_left[$generation] = 120 + 220 * ($generation - 3);
}

// *** Vertical center of each box. Ancestor number 1 = main person, 2n = father of n, 2n+1 = mother of n ***
$center = [];
for ($generation = 1; $generation <= $generations; $generation++) {
    $first = 2 ** ($generation - 1);
    for ($i = $first; $i < 2 * $first; $i++) {
        $center[$i] = $chart_top + (int) (($i - $first + 0.5) * $chart_height / $first);
    }
}

include __DIR__ . '/partial/ancestor_header.php';

// *** Link to the ancestor chart of a person, ready to add more parameters ***
$chart_link = function (string $gedcomnumber) use ($uri_path, $tree_id, $humo_option): string {
    if ($humo_option['url_rewrite'] == 'j') {
        return $uri_path . 'ancestor_chart/' . $tree_id . '/' . rawurlencode($gedcomnumber) . '?';
    }
    return $uri_path . 'index.php?page=ancestor_chart&tree_id=' . $tree_id . '&id=' . rawurlencode($gedcomnumber) . '&';
};
$path_generations = $chart_link((string) $data["main_person"]);
?>

<style>
    /* Picture left, text beside it. The box grows if the text needs more room */
    div.ancestorPhotoBox {
        display: flex;
        align-items: flex-start;
    }

    div.ancestorPhotoBox>img {
        float: none !important;
        flex: 0 0 auto;
        max-width: 56px !important;
        margin: 4px 4px 4px 2px !important;
    }

    div.ancestorPhotoBox>.dropdown {
        flex: 1;
        min-width: 0;
    }

    div.ancestorPhotoBox>.dropdown>button {
        white-space: normal;
        line-height: 12px;
    }

    /* Room for the link to more ancestors */
    div.ancestorMore {
        padding-right: 24px;
    }

    div.ancestorMore>a.ancestorMoreLink {
        position: absolute;
        right: 3px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 10px;
        line-height: 14px;
        text-decoration: none;
    }

    /* Small boxes have one line: shorten long names, the pop-up shows the full name */
    div.ancestorSmallBox>.dropdown>button {
        display: block;
        max-width: 100%;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
        line-height: 14px;
    }
</style>

<div class="d-print-none mb-2">
    <?= __('Choose number of generations to display'); ?>:
    <select size="1" name="generations" aria-label="<?= __('Select number of generations to display'); ?>" class="form-select form-select-sm" onChange="window.location=this.value;" style="display:inline; width: 100px;">
        <?php for ($i = 3; $i <= 8; $i++) { ?>
            <option <?= $i == $generations ? 'selected' : ''; ?> value="<?= $HtmlEscaper->escHtml($path_generations . 'generations=' . $i); ?>"><?= $i; ?></option>
        <?php } ?>
    </select>
</div>

<div class="container-xl" style="position: relative; height: <?= $chart_height + $chart_top + 20; ?>px; width: <?= max(1000, $column_left[$generations] + 220); ?>px; max-width: none;">
    <?php
    // *** Connector lines are drawn first, so the boxes are on top of them ***
    for ($i = 1; $i < 2 ** ($generations - 1); $i++) {
        $generation = (int) floor(log($i, 2)) + 1;
        $left = $column_left[$generation + 1] - 8;
        $father = !empty($data["gedcomnumber"][2 * $i]);
        $mother = !empty($data["gedcomnumber"][2 * $i + 1]);

        if ($father) {
            echo '<div class="ancestor_split" style="top: ' . $center[2 * $i] . 'px; left: ' . $left . 'px; height: ' . ($center[$i] - $center[2 * $i]) . 'px; border-bottom: 0;"></div>';
        }
        if ($mother) {
            echo '<div class="ancestor_split" style="top: ' . $center[$i] . 'px; left: ' . $left . 'px; height: ' . ($center[2 * $i + 1] - $center[$i]) . 'px; border-top: 0;"></div>';
        }
        if ($generation >= 3 && ($father || $mother)) {
            echo '<div class="ancestor_line" style="top: ' . $center[$i] . 'px; left: ' . ($left - 12) . 'px; width: 12px; height: 0; border-bottom: 0;"></div>';
        }
    }

    // *** Names ***
    for ($i = 1; $i < 2 ** $generations; $i++) {
        if (empty($data["gedcomnumber"][$i])) {
            continue;
        }
        $generation = (int) floor(log($i, 2)) + 1;
        if ($generation <= 4) {
            $appearance = 'large';
            $height = 80;
        } elseif ($generation == $generations && $generations >= 6) {
            $appearance = 'small';
            $height = 16;
        } else {
            $appearance = 'medium';
            $height = 50;
        }

        // *** Last column: show a link if this person has parents ***
        $more_link = '';
        if ($generation == $generations) {
            $personDb = $db_functions->get_person($data["gedcomnumber"][$i]);
            if ($personDb->parent_relation_gedcomnumber) {
                $more_link = $chart_link($data["gedcomnumber"][$i]) . 'generations=' . $generations;
            }
        }

        $box_class = $data["sexe"][$i] == 'M' ? 'box_man' : 'box_woman';
        $box_class .= $appearance == 'large' ? ' ancestorPhotoBox' : '';
        $box_class .= $appearance == 'small' ? ' ancestorSmallBox' : '';
        $box_class .= $more_link ? ' ancestorMore' : '';

        // *** Large boxes may grow, other boxes have a fixed height ***
        $height_style = ($appearance == 'large' ? 'min-height: ' : 'height: ') . $height . 'px';
    ?>
        <div class="ancestorName <?= $box_class; ?>" style="top: <?= $center[$i] - intdiv($height, 2); ?>px; left: <?= $column_left[$generation]; ?>px; <?= $height_style; ?>; width:200px;">
            <?= $ancestorBox->ancestorBox($i, $appearance); ?>
            <?php if ($more_link) { ?>
                <a class="ancestorMoreLink" href="<?= $HtmlEscaper->escHtml($more_link); ?>" title="<?= __('Ancestor chart'); ?>" aria-label="<?= __('Ancestor chart'); ?>" rel="nofollow">&gt;&gt;&gt;</a>
            <?php } ?>
        </div>
    <?php } ?>
</div>


<?php /*
<!-- TODO: Test 1 new layout -->
<div class="container-xl my-4">
    <?php
    // Example: $generations = array of arrays, each subarray is a generation with person IDs
    // You need to build $generations from your $data array
    $generations = [
        [1],           // Generation 1 (root)
        [2, 3],         // Generation 2
        [4, 5, 6, 7],     // Generation 3
        [8, 9, 10, 11, 12, 13, 14, 15] // Generation 4
    ];
    foreach ($generations as $gen) {
        $colWidth = intval(12 / count($gen)); // Bootstrap columns per ancestor
    ?>
        <div class="row justify-content-center mb-4">
            <?php
            foreach ($gen as $id) {
                $sexClass = isset($data["sexe"][$id]) && $data["sexe"][$id] == 'M' ? 'box_man' : 'box_woman';
            ?>
                <div class="col-<?php echo $colWidth; ?> d-flex justify-content-center">
                    <div class="card p-2 text-center <?php echo $sexClass; ?>" style="min-width:180px; max-width:220px;">
                        <?php echo ancestor_chart_person($id, 'large'); ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
</div>
*/ ?>




<!-- Test 2 use SVG, first do a full test in this script -->
<?php /*
<style>
  .person { fill: #fff; stroke: #333; stroke-width: 2; }
  .line   { stroke: #666; stroke-width: 2; }
</style>
*/
?>
<?php
$showTEST = false; // Set to false to disable test

if ($showTEST) {
    $personId = $data["main_person"]; // GEDCOM number of the main person (e.g., I23)
    $maxGen = 6; // Number of generations to display

    // Disable test here.
    $tree = buildAncestorTree($personId, $maxGen);
    $layout = calculateAncestorLayout($tree);

    // Store SVG output
    $ancestorSvg = renderAncestorSvg($layout);

    // Test: output SVG length
    error_log('SVG length: ' . strlen($ancestorSvg));
}

// Output zoom controls and SVG
?>


<?php if ($showTEST) { ?>
    <style>
        #ancestor-svg-container {
            border: 1px solid #ddd;
            margin: 10px 0;
            overflow: auto;
            background: #f9f9f9;
            padding: 10px;
            max-width: 100%;
            max-height: 80vh;
        }

        #ancestor-svg-wrapper {
            display: inline-block;
            transform-origin: 0 0;
            transition: transform 0.2s ease;
        }

        #ancestor-svg-wrapper svg {
            display: block;
            width: 2000px;
            height: auto;
            max-width: none;
        }

        .zoom-controls {
            margin-bottom: 10px;
        }

        .zoom-controls button {
            padding: 8px 15px;
            margin-right: 5px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .zoom-controls button:hover {
            background: #45a049;
        }

        .zoom-level {
            display: inline-block;
            margin-left: 15px;
            font-size: 14px;
            color: #333;
        }
    </style>

    <div class="zoom-controls">
        <button onclick="zoomOut()">🔍− Zoom Out</button>
        <button onclick="zoomReset()">Reset</button>
        <button onclick="zoomIn()">🔍+ Zoom In</button>
        <span class="zoom-level">Zoom: <span id="zoomPercent">100</span>%</span>
    </div>

    <div id="ancestor-svg-container">
        <div id="ancestor-svg-wrapper">
            <?php echo $ancestorSvg; ?>
        </div>
    </div>

    <script>
        let currentZoom = 1;
        const zoomStep = 0.2;
        const minZoom = 0.2;
        const maxZoom = 5;

        function updateZoom() {
            const wrapper = document.getElementById('ancestor-svg-wrapper');
            wrapper.style.transform = `scale(${currentZoom})`;
            document.getElementById('zoomPercent').textContent = Math.round(currentZoom * 100);
        }

        function zoomIn() {
            if (currentZoom < maxZoom) {
                currentZoom = Math.min(currentZoom + zoomStep, maxZoom);
                updateZoom();
            }
        }

        function zoomOut() {
            if (currentZoom > minZoom) {
                currentZoom = Math.max(currentZoom - zoomStep, minZoom);
                updateZoom();
            }
        }

        function zoomReset() {
            currentZoom = 1;
            updateZoom();
        }

        // Allow keyboard shortcuts
        document.addEventListener('keydown', function(event) {
            if (event.ctrlKey || event.metaKey) {
                if (event.key === '+' || event.key === '=') {
                    event.preventDefault();
                    zoomIn();
                } else if (event.key === '-') {
                    event.preventDefault();
                    zoomOut();
                } else if (event.key === '0') {
                    event.preventDefault();
                    zoomReset();
                }
            }
        });

        // Fit chart to container width on load
        document.addEventListener('DOMContentLoaded', () => {
            const svg = document.querySelector('#ancestor-svg-wrapper svg');
            const container = document.getElementById('ancestor-svg-container');
            if (svg && container) {
                const vb = svg.viewBox && svg.viewBox.baseVal ? svg.viewBox.baseVal : null;
                const viewBoxWidth = vb && vb.width ? vb.width : 2000;
                const availableW = container.clientWidth || viewBoxWidth;

                // Fit to width, gentle boost for readability
                const fitW = availableW / viewBoxWidth;
                const boosted = fitW * 1.2;

                currentZoom = Math.max(minZoom, Math.min(boosted, maxZoom));
                updateZoom();
            }
        });
    </script>

<?php } ?>

<?php
function buildAncestorTree($personGedcom, $maxGen)
{
    // Build a nested array representing the ancestor tree from real data
    // Minimal viable implementation: uses parent relations to fetch parents up to $maxGen generations
    global $db_functions;

    $personDb = $db_functions->get_person($personGedcom);
    if (!$personDb) {
        return [];
    }

    // Helper to format display name with privacy
    $personPrivacy = new \Genealogy\Include\PersonPrivacy();
    $personName = new \Genealogy\Include\PersonName();

    $root_priv = $personPrivacy->get_privacy($personDb);
    $root_name = $personName->get_person_name($personDb, $root_priv);

    // Build recursively
    $buildParents = function ($personDb, $gen, $y) use ($db_functions, $maxGen, $personPrivacy, $personName, &$buildParents) {
        $node = [
            'id' => $personDb->pers_gedcomnumber ?? '',
            'gen' => $gen,
            'x' => 0,
            'y' => $y,
            'name' => $personName->get_person_name($personDb, $personPrivacy->get_privacy($personDb))["standard_name"] ?? '',
            'sex' => $personDb->pers_sexe ?? 'U',
            'birth_date' => $personDb->pers_birth_date ?? '',
            'death_date' => $personDb->pers_death_date ?? '',
            'picture' => '' // Will be filled below
        ];

        // Try to get first picture and prefix with tree media path
        $picture_qry = $db_functions->get_events_connect('person', $personDb->pers_gedcomnumber, 'picture');
        if (isset($picture_qry[0])) {
            $pictureFile = $picture_qry[0]->event_event ?? '';

            // Derive media base path as AncestorBox does
            $tree_pict_path = $selectedFamilyTree->tree_pict_path ?? 'media/';
            if (substr($tree_pict_path, 0, 1) === '|') {
                $tree_pict_path = 'media/';
            }
            // Ensure trailing slash
            if ($tree_pict_path && substr($tree_pict_path, -1) !== '/' && substr($tree_pict_path, -1) !== '\\') {
                $tree_pict_path .= '/';
            }

            // Build full relative URL for the image
            $node['picture'] = $tree_pict_path . $pictureFile;
        }

        if ($gen >= $maxGen) {
            $node['children'] = [];
            return $node;
        }

        // Find family of parents (either via relation id or relation gedcomnumber)
        $familyDb = null;
        if (isset($personDb->parent_relation_id) && $personDb->parent_relation_id) {
            // get_family_partners returns both partner1 and partner2
            $familyDb = $db_functions->get_family_partners($personDb->parent_relation_id);
        } elseif (isset($personDb->parent_relation_gedcomnumber) && $personDb->parent_relation_gedcomnumber) {
            $familyDb = $db_functions->get_family($personDb->parent_relation_gedcomnumber);
        }

        $children = [];
        if ($familyDb) {
            // Partner1 = father (usually), Partner2 = mother — sex can be unknown, we only link
            // Spread parents vertically more aggressively to keep lines from converging in older generations
            $yOffset = pow(2, max(0, ($maxGen - $gen)));

            if (!empty($familyDb->partner1_gedcomnumber)) {
                $fatherDb = $db_functions->get_person($familyDb->partner1_gedcomnumber);
                if ($fatherDb) {
                    // Place father above current node
                    $children[] = $buildParents($fatherDb, $gen + 1, $y - $yOffset);
                }
            }
            if (!empty($familyDb->partner2_gedcomnumber)) {
                $motherDb = $db_functions->get_person($familyDb->partner2_gedcomnumber);
                if ($motherDb) {
                    // Place mother below current node
                    $children[] = $buildParents($motherDb, $gen + 1, $y + $yOffset);
                }
            }
        }

        $node['children'] = $children;
        return $node;
    };

    return $buildParents($personDb, 1, 0);
}

function calculateAncestorLayout($tree)
{
    // Calculate positions for each ancestor box and collect parent-child edges
    $nodes = []; // map id => node info
    $edges = []; // list of ['parent' => id, 'child' => id]

    function traverse($node, $parent, &$nodes, &$edges)
    {
        $nodes[$node['id']] = [
            'id' => $node['id'],
            'gen' => $node['gen'],
            'x' => $node['x'],
            'y' => $node['y'],
            'name' => $node['name'],
            'sex' => $node['sex'] ?? 'U',
            'birth_date' => $node['birth_date'] ?? '',
            'death_date' => $node['death_date'] ?? '',
            'picture' => $node['picture'] ?? ''
        ];
        if ($parent !== null) {
            $edges[] = ['parent' => $parent['id'], 'child' => $node['id']];
        }
        foreach ($node['children'] as $child) {
            traverse($child, $node, $nodes, $edges);
        }
    }

    traverse($tree, null, $nodes, $edges);
    return ['nodes' => $nodes, 'edges' => $edges];
}

function renderAncestorSvg($layout)
{
    // Render the SVG with boxes and elbow lines based on the layout
    // Moderate viewBox so boxes render larger by default
    //$svg = '<svg viewBox="0 0 2000 1300" xmlns="http://www.w3.org/2000/svg">';
    $svg = '<svg viewBox="0 0 4000 40000" xmlns="http://www.w3.org/2000/svg">';

    // Constants for box size (match rects below)
    $BOX_W = 380;
    $BOX_H = 110;

    // Find actual generation depth
    $maxActualGen = 1;
    if (isset($layout['nodes'])) {
        foreach ($layout['nodes'] as $n) {
            if ($n['gen'] > $maxActualGen) {
                $maxActualGen = $n['gen'];
            }
        }
    }

    // Scale y-spacing based on actual depth: fewer gens = smaller spacing
    // If only 2-3 gens, use 60; if 4-5, use 85; if 6+, use 110
    if ($maxActualGen <= 3) {
        $ySpacing = 60;
    } elseif ($maxActualGen <= 5) {
        $ySpacing = 85;
    } else {
        $ySpacing = 110;
    }

    // Compute vertical offset so the minimum Y is visible
    $minY = PHP_FLOAT_MAX;
    $maxY = -PHP_FLOAT_MAX;
    if (isset($layout['nodes'])) {
        foreach ($layout['nodes'] as $n) {
            $baseY = $n['y'] * $ySpacing;
            if ($baseY < $minY) $minY = $baseY;
            if ($baseY > $maxY) $maxY = $baseY;
        }
    }
    // Add 20px top margin
    $offsetY = ($minY === PHP_FLOAT_MAX) ? 0 : (0 - $minY + 20);

    // Draw connections first (behind boxes)
    if (isset($layout['edges']) && isset($layout['nodes'])) {
        foreach ($layout['edges'] as $edge) {
            $parent = $layout['nodes'][$edge['parent']];
            $child = $layout['nodes'][$edge['child']];

            // Compute top-left positions from gen/y (increased spacing)
            $px0 = $parent['gen'] * 450;
            $py0 = ($parent['y'] * $ySpacing) + $offsetY;
            $cx0 = $child['gen'] * 450;
            $cy0 = ($child['y'] * $ySpacing) + $offsetY;

            // Centers of boxes
            $px = $px0 + ($BOX_W / 2);
            $py = $py0 + ($BOX_H / 2);
            $cx = $cx0 + ($BOX_W / 2);
            $cy = $cy0 + ($BOX_H / 2);

            // Midpoint x for elbow path
            $mx = ($cx + $px) / 2;

            // Draw elbow path from child to parent
            $svg .= "<path d='M $cx $cy L $mx $cy L $mx $py L $px $py' fill='none' stroke='#555' stroke-width='2'/>";
        }
    }

    // Draw boxes and labels
    if (isset($layout['nodes'])) {
        foreach ($layout['nodes'] as $node) {
            $x = $node['gen'] * 450;
            $y = ($node['y'] * $ySpacing) + $offsetY;

            // Determine fill color based on sex (matching box_man and box_woman CSS)
            $fillColor = '#ffffff'; // default
            if (isset($node['sex'])) {
                if ($node['sex'] == 'M') {
                    $fillColor = '#e0f0ff'; // box_man color
                } elseif ($node['sex'] == 'F') {
                    $fillColor = '#ffe5e0'; // box_woman color
                }
            }

            // Box with gender-based color and border
            $svg .= "<rect x='$x' y='$y' width='$BOX_W' height='$BOX_H' fill='$fillColor' stroke='#AAA' stroke-width='1' rx='4' ry='4'/>";

            // Add picture if available (left side, 60px tall)
            $textStartX = $x + 10;
            if (!empty($node['picture'])) {
                $imgPath = htmlspecialchars($node['picture']);
                $svg .= "<image x='" . ($x + 5) . "' y='" . ($y + 5) . "' width='60' height='60' href='$imgPath' preserveAspectRatio='xMidYMid slice' clip-path='url(#roundClip)'/>";
                $textStartX = $x + 75;
            }

            // Text with wrapping and centering - break into two lines if needed
            // Decode any incoming HTML entities (e.g., &quot;) before escaping for SVG
            $name = htmlspecialchars(html_entity_decode($node['name'], ENT_QUOTES | ENT_HTML5));
            $words = explode(' ', $name);

            // Simple wrap: if more than 2 words or very long, split after first part
            $line1 = '';
            $line2 = '';
            if (strlen($name) > 20) {
                // Break at space if possible, near the middle
                $midpoint = intval(strlen($name) / 2);
                $spacePos = strpos($name, ' ', $midpoint);
                if ($spacePos !== false) {
                    $line1 = substr($name, 0, $spacePos);
                    $line2 = substr($name, $spacePos + 1);
                } else {
                    $line1 = $name;
                }
            } else {
                $line1 = $name;
            }

            // Birth/Death dates
            $birthYear = '';
            $deathYear = '';
            if (!empty($node['birth_date'])) {
                // Extract year from date (format: YYYY or YYYY-MM-DD)
                $birthYear = preg_replace('/^(\d{4}).*/', '$1', $node['birth_date']);
            }
            if (!empty($node['death_date'])) {
                $deathYear = preg_replace('/^(\d{4}).*/', '$1', $node['death_date']);
            }
            $dateStr = '';
            if ($birthYear && $deathYear) {
                $dateStr = "* $birthYear — † $deathYear";
            } elseif ($birthYear) {
                $dateStr = "* $birthYear";
            } elseif ($deathYear) {
                $dateStr = "† $deathYear";
            }

            // Semi-transparent background for text (for readability)
            $textBoxHeight = $line2 ? 55 : 35;
            $svg .= "<rect x='" . ($textStartX - 2) . "' y='" . ($y + 5) . "' width='" . ($BOX_W - $textStartX + $x - 2) . "' height='$textBoxHeight' fill='white' opacity='0.8' rx='2'/>";

            // Name text
            $svg .= "<text x='$textStartX' y='" . ($y + 20) . "' fill='#000' font-family='Arial' font-size='14' font-weight='bold'>";
            $svg .= "<tspan x='$textStartX' dy='0'>$line1</tspan>";
            if ($line2) {
                $svg .= "<tspan x='$textStartX' dy='16'>$line2</tspan>";
            }
            $svg .= "</text>";

            // Date text (smaller)
            if ($dateStr) {
                $svg .= "<text x='$textStartX' y='" . ($y + 65) . "' fill='#666' font-family='Arial' font-size='11'>";
                $svg .= htmlspecialchars($dateStr);
                $svg .= "</text>";
            }
        }
    }

    $svg .= '</svg>';
    return $svg;
}

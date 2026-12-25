<?php
// *** Safety line ***
if (!defined('ADMIN_PAGE')) {
    exit;
}

/**
 * Automatic installation or update
 * Januari 2016: Older updates are moved to update and installation script (was already a long list...)!
 */

$column_qry = $dbh->query('SHOW COLUMNS FROM humo_groups');
while ($columnDb = $column_qry->fetch()) {
    $field_value = $columnDb['Field'];
    $field[$field_value] = $field_value;
}
if (!isset($field['group_citation_generation'])) {
    $sql = "ALTER TABLE humo_groups ADD group_citation_generation VARCHAR(1) CHARACTER SET utf8 NOT NULL DEFAULT 'n' AFTER group_own_code;";
    $dbh->query($sql);
}
if (!isset($field['group_menu_change_password'])) {
    $sql = "ALTER TABLE humo_groups ADD group_menu_change_password VARCHAR(1) CHARACTER SET utf8 NOT NULL DEFAULT 'y' AFTER group_menu_login;";
    $dbh->query($sql);
}
if (!isset($field['group_menu_cms'])) {
    $sql = "ALTER TABLE humo_groups ADD group_menu_cms VARCHAR(1) CHARACTER SET utf8 NOT NULL DEFAULT 'y' AFTER group_menu_login;";
    $dbh->query($sql);
}

if (!isset($field['group_menu_chat'])) {
    $sql = "ALTER TABLE humo_groups ADD group_menu_chat VARCHAR(1) CHARACTER SET utf8 NOT NULL DEFAULT 'n' AFTER group_menu_cms;";
    $dbh->query($sql);
}

if (!isset($field['group_show_age_living_person'])) {
    $sql = "ALTER TABLE humo_groups ADD group_show_age_living_person VARCHAR(1) CHARACTER SET utf8 NOT NULL DEFAULT 'y' AFTER group_maps_presentation;";
    $dbh->query($sql);
}
?>

<h1 class="center"><?= __('User groups'); ?></h1>

<?php
if (isset($_POST['group_remove'])) {
    $usersql = "SELECT * FROM humo_users WHERE user_group_id=" . $groups['group_id'];
    $user = $dbh->query($usersql);
    $nr_users = $user->rowCount();
?>
    <div class="alert alert-danger">
        <?php if ($nr_users > 0) { ?>
            <!-- There are still users connected to this group -->
            <strong><?= __('It\'s not possible to delete this group: there is/ are'); ?> <?= $nr_users; ?> <?= __('user(s) connected to this group!'); ?></strong>
        <?php } else { ?>
            <strong><?= __('Are you sure you want to remove the group:'); ?> "<?= $HtmlEscaper->escHtml((string) ($_POST['group_name'] ?? '')); ?>"?</strong>
            <form method="post" action="index.php?page=groups" style="display : inline;">
                <input type="hidden" name="group_id" value="<?= $HtmlEscaper->escHtml((string) $groups['group_id']); ?>">
                <input type="submit" name="group_remove2" value="<?= __('Yes'); ?>" class="btn btn-sm btn-danger">
                <input type="submit" name="submit" value="<?= __('No'); ?>" class="btn btn-sm btn-success ms-3">
            </form>
        <?php } ?>
    </div>
<?php
}

// *** User groups ***
printf(__('You can have multiple users in %s. Every user can be connected to 1 group.<br>
Examples:<br>
Group "guest" = <b>guests at the website (who are not logged in).</b><br>
Group "admin" = website administrator.<br>
Group "family" = family members or genealogists.'), 'HuMo-genealogy');

$groupsql = "SELECT group_id, group_name FROM humo_groups";
$groupresult = $dbh->query($groupsql);
?>
<br>
<b><?= __('Choose a user group: '); ?></b>
<?php while ($groupDb = $groupresult->fetch(PDO::FETCH_OBJ)) { ?>
    <form method="POST" action="index.php?page=groups" style="display : inline;">
        <input type="hidden" name="group_id" value="<?= $HtmlEscaper->escHtml((string) $groupDb->group_id); ?>">
        <input type="submit" name="submit" value="<?= $HtmlEscaper->escHtml((string) ($groupDb->group_name == '' ? 'NO NAME' : $groupDb->group_name)); ?>" <?= $groupDb->group_id == $groups['group_id'] ? 'class="btn btn-sm btn-primary"' : 'class="btn btn-sm btn-secondary"'; ?>>
    </form>
<?php } ?>

<!-- Add group -->
<form method="POST" action="index.php?page=groups" style="display : inline;">
    <input type="submit" name="group_add" value="<?= __('ADD GROUP'); ?>" class="btn btn-sm btn-secondary">
</form><br><br>

<?php
// *** Show usergroup ***
$groupsql = "SELECT * FROM humo_groups WHERE group_id='" . $groups['group_id'] . "'";
$groupresult = $dbh->query($groupsql);
$groupDb = $groupresult->fetch(PDO::FETCH_OBJ);
?>

<form method="POST" action="index.php?page=groups">
    <input type="hidden" name="group_id" value="<?= $HtmlEscaper->escHtml((string) $groups['group_id']); ?>">
    <table class="table table-light">
        <thead class="table-primary">
            <tr>
                <th><?= __('Group'); ?>
                    <?php if ($groupDb->group_id > '3') { ?>
                        <input type="submit" name="group_remove" value="<?= __('REMOVE GROUP'); ?>" class="btn btn-sm btn-secondary">
                    <?php } ?>
                </th>
                <th><input type="submit" name="group_change" value="<?= __('Change'); ?>" class="btn btn-sm btn-success"></th>
            </tr>
        </thead>

        <tr>
            <td><?= __('Group name'); ?></td>
            <td>
                <input type="text" name="group_name" value="<?= $HtmlEscaper->escHtml((string) $groupDb->group_name); ?>" size="15" class="form-control form-control-sm">
            </td>
        </tr>

        <tr>
            <td><?= __('Administrator'); ?></td>
            <td>
                <label><input type="radio" name="group_admin" value="n" class="form-check-input" <?= $groupDb->group_admin == 'n' ? 'checked' : ''; ?> <?= $groupDb->group_id == '1' || $groupDb->group_id == '3' ? 'disabled' : ''; ?>> <?= __('Standard'); ?></label>
                <label class="ms-3"><input type="radio" name="group_admin" value="e" class="form-check-input" <?= $groupDb->group_admin == 'e' ? 'checked' : ''; ?> <?= $groupDb->group_id == '1' || $groupDb->group_id == '3' ? 'disabled' : ''; ?>> <?= __('Editor'); ?></label>
                <label class="ms-3"><input type="radio" name="group_admin" value="j" class="form-check-input" <?= $groupDb->group_admin == 'j' ? 'checked' : ''; ?> <?= $groupDb->group_id == '1' || $groupDb->group_id == '3' ? 'disabled' : ''; ?>> <?= __('Administrator'); ?></label>
            </td>
        </tr>

        <tr>
            <td><?= __('Save statistics data'); ?></td>
            <td><input type="checkbox" name="group_statistics" class="form-check-input" <?= $groupDb->group_statistics != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr class="table-primary">
            <th><?= __('Menu'); ?></th>
            <th><input type="submit" name="group_change" value="<?= __('Change'); ?>" class="btn btn-sm btn-success"></th>
        </tr>

        <tr>
            <td><?= __('Birthday RSS in main menu'); ?></td>
            <td><input type="checkbox" name="group_birthday_rss" class="form-check-input" <?= $groupDb->group_birthday_rss != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('INFORMATION menu: show "CMS" pages'); ?></td>
            <td><input type="checkbox" name="group_menu_cms" class="form-check-input" <?= $groupDb->group_menu_cms != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('Chat menu: show "Chat Genealogy" page'); ?></td>
            <td><input type="checkbox" name="group_menu_chat" class="form-check-input" <?= $groupDb->group_menu_chat != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('FAMILY TREE menu: show "Persons" submenu'); ?></td>
            <td><input type="checkbox" name="group_menu_persons" class="form-check-input" <?= $groupDb->group_menu_persons != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('FAMILY TREE menu: show "Names" submenu'); ?></td>
            <td><input type="checkbox" name="group_menu_names" class="form-check-input" <?= $groupDb->group_menu_names != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('FAMILY TREE menu: show "Places" submenu'); ?></td>
            <td><input type="checkbox" name="group_menu_places" class="form-check-input" <?= $groupDb->group_menu_places != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('FAMILY TREE menu: show "Addresses" submenu (only shown if there really are addresses)'); ?></td>
            <td><input type="checkbox" name="group_addresses" class="form-check-input" <?= $groupDb->group_addresses != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('FAMILY TREE menu: show "Photobook" submenu'); ?></td>
            <td><input type="checkbox" name="group_photobook" class="form-check-input" <?= $groupDb->group_photobook != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('TOOLS menu: show "Anniversary" (birthday list) submenu'); ?></td>
            <td><input type="checkbox" name="group_birthday_list" class="form-check-input" <?= $groupDb->group_birthday_list != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('TOOLS menu: show "Statistics" submenu'); ?></td>
            <td><input type="checkbox" name="group_showstatistics" class="form-check-input" <?= $groupDb->group_showstatistics != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('TOOLS menu: show "Relationship Calculator" submenu'); ?></td>
            <td><input type="checkbox" name="group_relcalc" class="form-check-input" <?= $groupDb->group_relcalc != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('TOOLS menu: show "Google maps" submenu (only shown if geolocation database was created)'); ?></td>
            <td><input type="checkbox" name="group_googlemaps" class="form-check-input" <?= $groupDb->group_googlemaps != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('TOOLS menu: show "Contact" submenu (only shown if tree owner and email were entered)'); ?></td>
            <td><input type="checkbox" name="group_contact" class="form-check-input" <?= $groupDb->group_contact != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('TOOLS menu: show "Latest changes" submenu'); ?></td>
            <td><input type="checkbox" name="group_latestchanges" class="form-check-input" <?= $groupDb->group_latestchanges != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('Show "Login" link (can be changed in group "guest" only)'); ?></td>
            <!-- Only change this item for guest group -->
            <td><input type="checkbox" name="group_menu_login" class="form-check-input" <?= $groupDb->group_menu_login != 'n' ? 'checked' : ''; ?> <?= $groupDb->group_id != '3' ? 'disabled' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('Is allowed to change password'); ?></td>
            <td><input type="checkbox" name="group_menu_change_password" class="form-check-input" <?= $groupDb->group_menu_change_password != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr class="table-primary">
            <th><?= __('General'); ?></th>
            <th><input type="submit" name="group_change" value="<?= __('Change'); ?>" class="btn btn-sm btn-success"></th>
        </tr>

        <tr>
            <td><?= __('Show pictures'); ?>
                <i><?= __('(option can only be disabled if option "Show photobook in submenu" is disabled)'); ?></i><br>
                <a href="index.php?page=thumbs"><?= __('Pictures/ create thumbnails'); ?></a>
            </td>
            <td><input type="checkbox" name="group_pictures" class="form-check-input" <?= $groupDb->group_pictures != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('Show Gedcom number (from gedcom file)'); ?></td>
            <td><input type="checkbox" name="group_gedcomnr" class="form-check-input" <?= $groupDb->group_gedcomnr != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('Show residence and address'); ?></td>
            <td><input type="checkbox" name="group_living_place" class="form-check-input" <?= $groupDb->group_living_place != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('Show places with bapt., birth, death and cemetery.'); ?></td>
            <td><input type="checkbox" name="group_places" class="form-check-input" <?= $groupDb->group_places != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('Show religion (with bapt. and wedding)'); ?></td>
            <td><input type="checkbox" name="group_religion" class="form-check-input" <?= $groupDb->group_religion != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('Show date and place (i.e. with birth, bapt., death, cemetery.)'); ?></td>
            <td>
                <select size="1" name="group_place_date" class="form-select">
                    <option value="j">Alkmaar 18 feb 1965</option>
                    <option value="n" <?= $groupDb->group_place_date == 'n' ? 'selected' : ''; ?>>18 feb 1965 Alkmaar</option>
                </select>
            </td>
        </tr>

        <tr>
            <td><?= __('Show name in indexes'); ?></td>
            <td>
                <select size="1" name="group_kindindex" class="form-select">
                    <option value='j'>van Mons, Henk</option>
                    <option value="n" <?= $groupDb->group_kindindex == 'n' ? 'selected' : ''; ?>>Mons, Henk van</option>
                </select>
            </td>
        </tr>

        <tr>
            <td><?= __('Show events'); ?></td>
            <td><input type="checkbox" name="group_event" class="form-check-input" <?= $groupDb->group_event != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('Show own code'); ?></td>
            <td><input type="checkbox" name="group_own_code" class="form-check-input" <?= $groupDb->group_own_code != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <!-- First default presentation of a family page (visitor can override value) -->
        <tr>
            <td><?= __('Default presentation of family page'); ?></td>
            <td>
                <select size="1" name="group_family_presentation" class="form-select">
                    <option value="compact" <?= $groupDb->group_family_presentation == 'compact' ? 'selected' : ''; ?>><?= __('Compact view'); ?></option>
                    <option value="expanded1" <?= $groupDb->group_family_presentation == 'expanded1' ? 'selected' : ''; ?>><?= __('Expanded view'); ?> 1</option>
                    <option value="expanded2" <?= $groupDb->group_family_presentation == 'expanded2' ? 'selected' : ''; ?>><?= __('Expanded view'); ?> 2</option>
                </select>
            </td>
        </tr>

        <!-- First default presentation of Google maps in family page (visitor can override value) -->
        <tr>
            <td><?= __('Default presentation of Google maps in family page'); ?></td>
            <td>
                <select size="1" name="group_maps_presentation" class="form-select">
                    <option value="show" <?= $groupDb->group_maps_presentation == 'show' ? 'selected' : ''; ?>><?= __('Show Google maps'); ?></option>
                    <option value="hide" <?= $groupDb->group_maps_presentation == 'hide' ? 'selected' : ''; ?>><?= __('Hide Google maps'); ?></option>
                </select>
            </td>
        </tr>

        <!-- Show age of living person -->
        <tr>
            <td><?= __('Show age of living person'); ?></td>
            <td><input type="checkbox" name="group_show_age_living_person" class="form-check-input" <?= $groupDb->group_show_age_living_person != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <!-- Show PDF report button -->
        <tr>
            <td><?= __('Show "PDF Report" button in family screen and reports'); ?></td>
            <td><input type="checkbox" name="group_pdf_button" class="form-check-input" <?= $groupDb->group_pdf_button != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <!-- Show RTF report button -->
        <tr>
            <td><?= __('Show "RTF Report" button in family screen and reports'); ?></td>
            <td><input type="checkbox" name="group_rtf_button" class="form-check-input" <?= $groupDb->group_rtf_button != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <!-- Show Citation generation -->
        <tr>
            <td><?= __('Generate citations (can be used as source).'); ?></td>
            <td><input type="checkbox" name="group_citation_generation" class="form-check-input" <?= $groupDb->group_citation_generation != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('User is allowed to add notes/ remarks by a person in the family tree') . '. ' . __('Disabled in group "Guest"'); ?></td>
            <!-- Disable this option in "Guest" group -->
            <td><input type="checkbox" name="group_user_notes" class="form-check-input" <?= $groupDb->group_user_notes != 'n' ? 'checked' : ''; ?> <?= $groupDb->group_id == '3' ? 'disabled' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('User can see notes/ remarks added by other users in the family tree'); ?></td>
            <td><input type="checkbox" name="group_user_notes_show" class="form-check-input" <?= $groupDb->group_user_notes_show != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <!-- Sources -->
        <tr class="table-primary">
            <th><?= __('Sources'); ?></th>
            <th><input type="submit" name="group_change" value="<?= __('Change'); ?>" class="btn btn-sm btn-success"></th>
        </tr>

        <tr>
            <td>
                <?= __('Don\'t show sources'); ?><br>
                <?= __('Only show source titles'); ?><br>
                <?= __('Show sources and menu sources'); ?><br>
            </td>
            <td>
                <input type="radio" name="group_sources" value="n" class="form-check-input" <?= $groupDb->group_sources == 'n' ? 'checked' : ''; ?>><br>
                <input type="radio" name="group_sources" value="t" class="form-check-input" <?= $groupDb->group_sources == 't' ? 'checked' : ''; ?>><br>
                <input type="radio" name="group_sources" value="j" class="form-check-input" <?= $groupDb->group_sources == 'j' ? 'checked' : ''; ?>><br>
            </td>
        </tr>

        <!-- First default presentation of sources, by administrator (visitor can override value) -->
        <tr>
            <td><?= __('Default presentation of source'); ?></td>
            <td>
                <select size="1" name="group_source_presentation" class="form-select">
                    <option value="title" <?= $groupDb->group_source_presentation == 'title' ? 'selected' : ''; ?>><?= __('Show source'); ?></option>
                    <option value="footnote" <?= $groupDb->group_source_presentation == 'footnote' ? 'selected' : ''; ?>><?= __('Show source as footnote'); ?></option>
                    <option value="hide" <?= $groupDb->group_source_presentation == 'hide' ? 'selected' : ''; ?>><?= __('Hide sources'); ?></option>
                </select>
            </td>
        </tr>

        <tr>
            <td><?= __('Show restricted source'); ?></td>
            <td><input type="checkbox" name="group_show_restricted_source" class="form-check-input" <?= $groupDb->group_show_restricted_source != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr class="table-primary">
            <th><?= __('Texts'); ?></th>
            <th><input type="submit" name="group_change" value="<?= __('Change'); ?>" class="btn btn-sm btn-success"></th>
        </tr>

        <!-- First default presentation of texts, by administrator (visitor can override value) -->
        <tr>
            <td><?= __('Default presentation of text'); ?></td>
            <td>
                <select size="1" name="group_text_presentation" class="form-select">
                    <option value="show" <?= $groupDb->group_text_presentation == 'show' ? 'selected' : ''; ?>><?= __('Show texts'); ?></option>
                    <option value="popup" <?= $groupDb->group_text_presentation == 'popup' ? 'selected' : ''; ?>><?= __('Show texts in popup screen'); ?></option>
                    <option value="hide" <?= $groupDb->group_text_presentation == 'hide' ? 'selected' : ''; ?>><?= __('Hide texts'); ?></option>
                </select>
            </td>
        </tr>

        <tr>
            <td><?= __('Show hidden text/ own remarks (text between # characters in text fields, example: #check birthday#)'); ?></td>
            <td><input type="checkbox" name="group_work_text" class="form-check-input" <?= $groupDb->group_work_text != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td>
                <!-- SPARE ITEM -->
                <input type="hidden" name="group_texts" value="j">
                <?php
                /*
                <tr><td><?= __('Show text at wedding [NOT YET IN USE]');?></td>
                <td><select size="1" name="group_texts" class="form-select"><option value="j"><?= __('Yes');?></option>
                <option value="n" <?= $groupDb->group_texts=='n' ? 'selected':'';?>><?= __('No');?></option></select></td></tr>
                */
                ?>
                <?= __('Show text with person'); ?>
            </td>
            <td><input type="checkbox" name="group_text_pers" class="form-check-input" <?= $groupDb->group_text_pers != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('Show text with bapt., birth, death, cemetery'); ?></td>
            <td><input type="checkbox" name="group_texts_pers" class="form-check-input" <?= $groupDb->group_texts_pers != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('Show text with pre-nuptial etc.'); ?></td>
            <td><input type="checkbox" name="group_texts_fam" class="form-check-input" <?= $groupDb->group_texts_fam != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr class="table-primary">
            <th><?= __('Privacy filter'); ?></th>
            <th><input type="submit" name="group_change" value="<?= __('Change'); ?>" class="btn btn-sm btn-success"></th>
        </tr>

        <!-- New dec 2024: use privacy profile -->
        <tr>
            <td>
                <b><?= __('Use privacy profile'); ?></b><br><br>
                <?php printf(__('Use %s to calculate privacy filter birthdates.'), '<a href="index.php?page=cal_date">' . __('Calculated birth date') . '</a>'); ?><br>
                <?php printf(__('If needed use: %s per family tree.'), '<a href="index.php??page=tree&menu_admin=tree_data">' . __('Tree privacy') . '</a>'); ?>
            </td>

            <th>
                <select id="privacy_profile" onchange="myFunction()" class="form-select">
                    <option value=""><?= __('Set a default privacy profile'); ?></option>

                    <option value="high" <?= ($groupDb->group_privacy == 'n' && $groupDb->group_alive != 'n' && $groupDb->group_filter_name == 'n') ? 'selected' : ''; ?>>
                        <?= __('Privacy profile: high (don\'t show names, hide data)'); ?>
                    </option>

                    <option value="medium" <?= ($groupDb->group_privacy == 'n' && $groupDb->group_alive != 'n' && $groupDb->group_filter_name == 'i') ? 'selected' : ''; ?>>
                        <?= __('Privacy profile: medium (partly show names, hide data)'); ?>
                    </option>

                    <option value="low" <?= ($groupDb->group_privacy == 'n' && $groupDb->group_alive != 'n' && $groupDb->group_filter_name == 'j') ? 'selected' : ''; ?>>
                        <?= __('Privacy profile: low (show names, hide data)'); ?>
                    </option>
                </select>
            </th>

            <script>
                function myFunction() {
                    var x = document.getElementById("privacy_profile").value;
                    // Remark: use ID's so items could be changed!
                    if (x == "high") {
                        document.getElementById("group_privacy").checked = true;
                        document.getElementById("group_alive").checked = true;

                        document.getElementById("group_alive_date_act").checked = true;
                        document.getElementById("group_death_date_act").checked = true;

                        document.getElementById("group_filter_name").value = "n";
                    }
                    if (x == "medium") {
                        document.getElementById("group_privacy").checked = true;
                        document.getElementById("group_alive").checked = true;

                        document.getElementById("group_alive_date_act").checked = true;
                        document.getElementById("group_death_date_act").checked = true;

                        document.getElementById("group_filter_name").value = "i";
                    }
                    if (x == "low") {
                        document.getElementById("group_privacy").checked = true;
                        document.getElementById("group_alive").checked = true;

                        document.getElementById("group_alive_date_act").checked = true;
                        document.getElementById("group_death_date_act").checked = true;

                        document.getElementById("group_filter_name").value = "j";
                    }
                }
            </script>
        </tr>

        <tr>
            <th><?= __('Activate privacy filter'); ?></th>
            <td></td>
        </tr>

        <tr>
            <td><?= __('Activate privacy filter'); ?><br>
                <i><?= __('TIP: the best privacy filter is your genealogy program<br>
If possible, try to filter with that'); ?></i>
            </td>
            <!-- BE AWARE: REVERSED CHECK OF VARIABLE! -->
            <td><input type="checkbox" id="group_privacy" name="group_privacy" class="form-check-input" <?= $groupDb->group_privacy == 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <th><?= __('Privacy filter settings'); ?></th>
            <td></td>
        </tr>

        <tr>
            <td>1)
                <?php printf(__('%s (alive or deceased), Aldfaer (death sign), Haza-data (filter living persons)'), 'HuMo-genealogy'); ?>
            </td>
            <td><input type="checkbox" id="group_alive" name="group_alive" class="form-check-input" <?= $groupDb->group_alive != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td>2) <?= __('Privacy filter, filter persons born in or after this year'); ?></td>
            <td>
                <div class="row">
                    <div class="col-md-auto">
                        <input type="checkbox" id="group_alive_date_act" name="group_alive_date_act" class="form-check-input" <?= $groupDb->group_alive_date_act != 'n' ? 'checked' : ''; ?>>
                    </div>
                    <div class="col-md-auto">
                        <?= __('Year'); ?>:
                    </div>
                    <div class="col-md-auto">
                        <input type="text" name="group_alive_date" value="<?= $HtmlEscaper->escHtml((string) $groupDb->group_alive_date); ?>" size="4" class="form-control form-control-sm">
                    </div>
                </div>
            </td>
        </tr>

        <tr>
            <td>3) <?= __('Privacy filter, filter persons deceased in or after this year'); ?></td>
            <td>
                <div class="row">
                    <div class="col-md-auto">
                        <input type="checkbox" id="group_death_date_act" name="group_death_date_act" class="form-check-input" <?= $groupDb->group_death_date_act != 'n' ? 'checked' : ''; ?>>
                    </div>
                    <div class="col-md-auto">
                        <?= __('Year'); ?>:
                    </div>
                    <div class="col-md-auto">
                        <input type="text" name="group_death_date" value="<?= $HtmlEscaper->escHtml((string) $groupDb->group_death_date); ?>" size="4" class="form-control form-control-sm">
                    </div>
                </div>
            </td>
        </tr>

        <tr>
            <td><?= __('Also filter data of deceased persons (for filter 2)'); ?></td>
            <td><input type="checkbox" name="group_filter_death" class="form-check-input" <?= $groupDb->group_filter_death != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <th><?= __('Privacy filter exceptions'); ?></th>
            <td></td>
        </tr>

        <tr>
            <td><?= __('DO show privacy data of persons (with the following text in own code)'); ?></td>
            <td>
                <div class="row">
                    <div class="col-md-auto">
                        <input type="checkbox" name="group_filter_pers_show_act" class="form-check-input" <?= $groupDb->group_filter_pers_show_act != 'n' ? 'checked' : ''; ?>>
                    </div>
                    <div class="col-md-auto">
                        <?= __('Year'); ?>:
                    </div>
                    <div class="col-md-auto">
                        <input type="text" name="group_filter_pers_show" value="<?= $HtmlEscaper->escHtml((string) $groupDb->group_filter_pers_show); ?>" size="10" class="form-control form-control-sm">
                    </div>
                </div>
            </td>
        </tr>

        <tr>
            <td><?= __('HIDE privacy data of persons (with the following text in own code)'); ?></td>
            <td>
                <div class="row">
                    <div class="col-md-auto">
                        <input type="checkbox" name="group_filter_pers_hide_act" class="form-check-input" <?= $groupDb->group_filter_pers_hide_act != 'n' ? 'checked' : ''; ?>>
                    </div>
                    <div class="col-md-auto">
                        <?= __('Text'); ?>:
                    </div>
                    <div class="col-md-auto">
                        <input type="text" name="group_filter_pers_hide" value="<?= $HtmlEscaper->escHtml((string) $groupDb->group_filter_pers_hide); ?>" size="10" class="form-control form-control-sm">
                    </div>
                </div>
            </td>
        </tr>

        <tr>
            <td><?= __('TOTALLY filter persons (with the following text in own code)'); ?></td>
            <td>
                <div class="row">
                    <div class="col-md-auto">
                        <input type="checkbox" name="group_pers_hide_totally_act" class="form-check-input" <?= $groupDb->group_pers_hide_totally_act != 'n' ? 'checked' : ''; ?>>
                    </div>
                    <div class="col-md-auto">
                        <?= __('Text'); ?>:
                    </div>
                    <div class="col-md-auto">
                        <input type="text" name="group_pers_hide_totally" value="<?= $HtmlEscaper->escHtml((string) $groupDb->group_pers_hide_totally); ?>" size="10" class="form-control form-control-sm">
                    </div>
                </div>
            </td>
        </tr>

        <tr>
            <th><?= __('Extra privacy filter option'); ?></th>
            <td></td>
        </tr>

        <tr>
            <td><?= __('Show persons with no date information<br>
<i>with these persons the privacy filter cannot calculate if they are alive</i>'); ?></td>
            <td><input type="checkbox" name="group_filter_date" class="form-check-input" <?= $groupDb->group_filter_date != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr>
            <td><?= __('With privacy show names'); ?></td>
            <td>
                <select size="1" id="group_filter_name" name="group_filter_name" class="form-select">
                    <option value="j"><?= __('Yes'); ?></option>
                    <option value="n" <?= $groupDb->group_filter_name == 'n' ? 'selected' : ''; ?>><?= __('No'); ?></option>
                    <option value="i" <?= $groupDb->group_filter_name == 'i' ? 'selected' : ''; ?>><?= __('Show initials: D. E. Duck'); ?></option>
                </select>
            </td>
        </tr>

        <tr>
            <td><?= __('Genealogical copy protection<br>
<i>family browsing disabled, no family trees</i>'); ?></td>
            <td><input type="checkbox" name="group_gen_protection" class="form-check-input" <?= $groupDb->group_gen_protection != 'n' ? 'checked' : ''; ?>></td>
        </tr>

        <tr class="table-primary">
            <th>
                <!-- SPARE ITEM -->
                <input type="hidden" name="group_filter_fam" value="n">
                <?php
                /*
                <tr><td><?= __('Filter family');?></td>
                <td><select size="1" name="group_filter_fam" class="form-select"><option value="j"><?= __('Yes');?></option>
                <option value="n" <?= $groupDb->group_filter_fam=='n' ? 'selected': '';?>><?= __('No');?></option></select></td></tr>
                */
                ?>

                <!-- SPARE ITEM -->
                <input type="hidden" name="group_filter_total" value="n">

                <?php
                /*
                <tr><td><?= __('Filter totally');?></td>
                <td><select size="1" name="group_filter_total" class="form-select"><option value="j"><?= __('Yes');?></option>
                <option value="n" <?= $groupDb->group_filter_total=='n' ? 'selected':''><?= __('No');?></option></select></td></tr>
                */
                ?>

                <?= __('Save all changes'); ?>
            </th>
            <th><input type="submit" name="group_change" value="<?= __('Change'); ?>" class="btn btn-sm btn-success"></th>
        </tr>
    </table>

    <?php
    // *** User settings per family tree (hide or show tree, edit tree etc.) ***
    $hide_tree_array = explode(";", $groupDb->group_hide_trees);
    $edit_tree_array = explode(";", $groupDb->group_edit_trees);

    // *** Update tree settings ***
    //if (isset($_POST['group_change']) and is_numeric($_POST["id"])) {
    if (isset($_POST['group_change']) and is_numeric($_POST["group_id"])) {
        $group_hide_trees = '';
        $group_edit_trees = '';
        $data3sql = $dbh->query("SELECT * FROM humo_trees WHERE tree_prefix!='EMPTY'");
        while ($data3Db = $data3sql->fetch(PDO::FETCH_OBJ)) {
            // *** Show/ hide trees ***
            $check = 'show_tree_' . $data3Db->tree_id;
            if (!isset($_POST["$check"])) {
                if ($group_hide_trees != '') {
                    $group_hide_trees .= ';';
                }
                $group_hide_trees .= $data3Db->tree_id;
            }

            // *** Edit trees (NOT USED FOR ADMINISTRATOR) ***
            $check = 'edit_tree_' . $data3Db->tree_id;
            if (isset($_POST["$check"])) {
                if ($group_edit_trees != '') {
                    $group_edit_trees .= ';';
                }
                $group_edit_trees .= $data3Db->tree_id;
            }
        }
        $sql = "UPDATE humo_groups SET group_hide_trees='" . $group_hide_trees . "',  group_edit_trees='" . $group_edit_trees . "' WHERE group_id=" . $_POST["group_id"];
        $dbh->query($sql);

        $hide_tree_array = explode(";", $group_hide_trees);
        $edit_tree_array = explode(";", $group_edit_trees);
    }
    ?>

    <h2><?= __('Hide or show family trees per user group.'); ?></h2>
    <?= __('Editor') . ': ' . __('Editor users log in with username and password and can only use the editor pages.'); ?><br>
    <?= __('These settings can also be set per user!'); ?>

    <table class="table">
        <thead class="table-primary">
            <tr>
                <th><?= __('Family tree'); ?></th>
                <th><?= __('Show tree?'); ?></th>
                <th><?= __('Edit tree?'); ?> <input type="submit" name="group_change" value="<?= __('Change'); ?>" class="btn btn-sm btn-success"></th>
            </tr>
        </thead>
        <?php
        $data3sql = $dbh->query("SELECT * FROM humo_trees WHERE tree_prefix!='EMPTY' ORDER BY tree_order");
        while ($data3Db = $data3sql->fetch(PDO::FETCH_OBJ)) {
            $treetext = $showTreeText->show_tree_text($data3Db->tree_id, $selected_language);
            $treetext_name = $treetext['name'];
        ?>
            <tr>
                <td><?= $HtmlEscaper->escHtml((string) $data3Db->tree_id); ?> <?= $HtmlEscaper->escHtml((string) $treetext_name); ?></td>
                <!-- Show/ hide tree for user -->
                <td><input type="checkbox" name="show_tree_<?= (int) $data3Db->tree_id; ?>" class="form-check-input" <?= !in_array($data3Db->tree_id, $hide_tree_array) ? 'checked' : ''; ?>></td>

                <td>
                    <?php
                    // *** Editor rights per family tree (NOT USED FOR ADMINISTRATOR) ***
                    $check = '';
                    if (in_array($data3Db->tree_id, $edit_tree_array)) $check = ' checked';
                    $disabled = '';
                    if ($groupDb->group_admin == 'j') {
                        $check = ' checked';
                        $disabled = ' disabled';
                        echo '<input type="hidden" name="edit_tree_' . (int) $data3Db->tree_id . '" value="1">';
                    }
                    // *** Guest group is not allowed to edit ***
                    if ($groupDb->group_id == '3') {
                        $disabled = ' disabled';
                    }
                    ?>
                    <input type="checkbox" name="edit_tree_<?= (int) $data3Db->tree_id; ?>" class="form-check-input" <?= $check . $disabled; ?>>
                </td>
            </tr>
        <?php } ?>
    </table>

    <?php
    // *** Photo categories ***
    // *** User settings per photo category ***
    $hide_photocat_array = explode(";", $groupDb->group_hide_photocat);

    // *** Update photocat settings ***
    $table_exists = $dbh->query("SHOW TABLES LIKE 'humo_photocat'")->rowCount() > 0;
    if ($table_exists and isset($_POST['change_photocat']) and is_numeric($_POST["group_id"])) {
        /*
        $group_hide_photocat='';
        $data3sql = $dbh->query("SELECT * FROM humo_photocat GROUP BY photocat_prefix ORDER BY photocat_order");
        while($data3Db=$data3sql->fetch(PDO::FETCH_OBJ)){
            // *** Show/ hide categories ***
            $check='show_photocat_'.$data3Db->photocat_id;
            if (!isset($_POST["$check"])){
                if ($group_hide_photocat!=''){ $group_hide_photocat.=';'; }
                $group_hide_photocat.=$data3Db->photocat_id;
            }
        }
        */

        $group_hide_photocat = '';
        $photocat_prefix_array[] = '';
        // *** Can't use GROUP BY in this querie because we need multiple fields (not allowed in MySQL 5.7) ***
        $data3sql = $dbh->query("SELECT * FROM humo_photocat ORDER BY photocat_order");
        while ($data3Db = $data3sql->fetch(PDO::FETCH_OBJ)) {
            // *** Only use first found prefix ***
            if (!in_array($data3Db->photocat_prefix, $photocat_prefix_array)) {
                $photocat_prefix_array[] = $data3Db->photocat_prefix;

                // *** Show/ hide categories ***
                $check = 'show_photocat_' . $data3Db->photocat_id;
                if (!isset($_POST["$check"])) {
                    if ($group_hide_photocat != '') {
                        $group_hide_photocat .= ';';
                    }
                    $group_hide_photocat .= $data3Db->photocat_id;
                }
            }
        }
        // *** Remove array, so it can be re-used ***
        unset($photocat_prefix_array);
        $sql = "UPDATE humo_groups SET group_hide_photocat='" . $group_hide_photocat . "'  WHERE group_id=" . $_POST["group_id"];
        $dbh->query($sql);

        $hide_photocat_array = explode(";", $group_hide_photocat);
    }
    ?>

    <h2><?= __('Hide or show photo categories per user group.'); ?></h2>
    <table class="table">
        <thead class="table-primary">
            <tr>
                <th><?= __('Category prefix'); ?></th>
                <th><?= __('Show category?'); ?> <input type="submit" name="change_photocat" value="<?= __('Change'); ?>" class="btn btn-sm btn-success"></th>
            </tr>
        </thead>

        <?php
        $temp = $dbh->query("SHOW TABLES LIKE 'humo_photocat'");
        if ($temp->rowCount()) {
            // a humo_photocat table exists
            /*
            $data3sql = $dbh->query("SELECT * FROM humo_photocat GROUP BY photocat_prefix ORDER BY photocat_order");
            // MySQL 5.7: doesn't work yet:
            //$data3sql = $dbh->query("SELECT photocat_id,photocat_prefix FROM humo_photocat GROUP BY photocat_prefix,photocat_id ORDER BY photocat_order");
            while ($data3Db = $data3sql->fetch(PDO::FETCH_OBJ)) {
                // *** Show/ hide photo categories for user ***
                $check = ' checked';
                if (in_array($data3Db->photocat_id, $hide_photocat_array)) {
                    $check = '';
                }
                echo '<tr><td>' . $HtmlEscaper->escHtml((string) $data3Db->photocat_prefix) . '</td>';
                echo '<td><input type="checkbox" name="show_photocat_' . (int) $data3Db->photocat_id . '" class="form-check-input"' . $check . '></td></tr>';
            }
            */

            // *** Show/ hide photo categories for user ***
            // *** Can't do GROUP BY because we need multiple fields and MySQL 5.7 doesn't like that ***
            $data3sql = $dbh->query("SELECT * FROM humo_photocat ORDER BY photocat_order");
            $photocat_prefix_array[] = '';
            while ($data3Db = $data3sql->fetch(PDO::FETCH_OBJ)) {
                // *** Only use first found prefix ***
                if (!in_array($data3Db->photocat_prefix, $photocat_prefix_array)) {
                    $photocat_prefix_array[] = $data3Db->photocat_prefix;
        ?>
                    <tr>
                        <td><?= $HtmlEscaper->escHtml((string) $data3Db->photocat_prefix); ?></td>
                        <td><input type="checkbox" name="show_photocat_<?= (int) $data3Db->photocat_id; ?>" class="form-check-input" <?= in_array($data3Db->photocat_id, $hide_photocat_array) ? '' : 'checked'; ?>></td>
                    </tr>
        <?php
                }
            }
        } else
        ?>
        <tr>
            <td colspan="2"><?= __('No photo categories available.'); ?></td>
        </tr>
    </table>
</form>
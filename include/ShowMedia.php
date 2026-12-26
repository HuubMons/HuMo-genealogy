<?php

/**
 * Class to show media by person, marriage, etc.
 * 
 * Updated feb 2013, aug 2015, feb 2023.
 * Dec. 2024: rebuild to class
 */

namespace Genealogy\Include;

use Genealogy\Include\DatePlace;
use Genealogy\Include\MediaPath;
use Genealogy\Include\ProcessText;
use Genealogy\Include\ShowSources;
use Genealogy\Include\ResizePicture;
use PDO; // For database access

class ShowMedia
{
    public $pcat_dirs = array();

    public function __construct()
    {
        $this->set_pcat_dirs();
    }

    public function get_pcat_dirs(): array
    {
        return $this->pcat_dirs;
    }

    public function show_media($event_connect_kind, $event_connect_id): array
    {
        global $dbh, $db_functions, $tree_id, $user, $selectedFamilyTree, $data, $page;
        global $screen_mode; // *** RTF Export ***

        $datePlace = new DatePlace();
        $mediaPath = new MediaPath();
        $processText = new ProcessText();
        $showSources = new ShowSources();

        $templ_person = array(); // local version
        $process_text = '';
        $media_nr = 0;

        // *** Pictures/ media ***
        if ($user['group_pictures'] == 'j' && isset($data["picture_presentation"]) && $data["picture_presentation"] != 'hide') {
            if (isset($selectedFamilyTree->tree_pict_path)) {
                $tree_pict_path = $selectedFamilyTree->tree_pict_path;
            } else {
                $tree_pict_path = 'media/';
            }
            //$tree_pict_path = $selectedFamilyTree->tree_pict_path ?? 'media/';

            // *** Use default folder: media ***
            if (substr($tree_pict_path, 0, 1) === '|') {
                $tree_pict_path = 'media/';
            }

            //TODO check PDF code
            if ($screen_mode == 'PDF') {
                $tree_pict_path = __DIR__ . '/../' . $tree_pict_path;
            }

            // *** Standard connected media by person and family ***
            // TODO: show these items seperately: picture_birth, picture_death, picture_marriage, picture_burial etc.
            $sql = "SELECT e.*, l.location_location AS event_place
                FROM humo_events e
                LEFT JOIN humo_location l ON e.place_id = l.location_id
                WHERE e.event_tree_id = :tree_id
                AND e.event_connect_kind = :event_connect_kind
                AND e.event_connect_id = :event_connect_id
                AND LEFT(e.event_kind, 7) = 'picture'
                ORDER BY e.event_kind, e.event_order";
            $picture_qry = $dbh->prepare($sql);
            $picture_qry->execute([
                ':tree_id' => $tree_id,
                ':event_connect_kind' => $event_connect_kind,
                ':event_connect_id' => $event_connect_id
            ]);
            while ($pictureDb = $picture_qry->fetch(PDO::FETCH_OBJ)) {
                $media_nr++;
                $media_event_id[$media_nr] = $pictureDb->event_id;
                $media_event_event[$media_nr] = $pictureDb->event_event;
                $media_event_date[$media_nr] = $pictureDb->event_date;
                $media_event_place[$media_nr] = $pictureDb->event_place;
                $media_event_text[$media_nr] = $pictureDb->event_text;
                // *** Remove last seperator ***
                if ($media_event_text[$media_nr] && substr(rtrim($media_event_text[$media_nr]), -1) === "|") {
                    $media_event_text[$media_nr] = substr($media_event_text[$media_nr], 0, -1);
                }
                //$media_event_source[$media_nr]=$pictureDb->event_source;
            }

            // *** Search for all external connected objects by a person, family or source ***
            if ($event_connect_kind == 'person') {
                $connect_sql = $db_functions->get_connections_connect_id('person', 'pers_object', $event_connect_id);
            } elseif ($event_connect_kind == 'family') {
                $connect_sql = $db_functions->get_connections_connect_id('family', 'fam_object', $event_connect_id);
            } elseif ($event_connect_kind == 'source') {
                $connect_sql = $db_functions->get_connections_connect_id('source', 'source_object', $event_connect_id);
            }

            if ($event_connect_kind == 'person' || $event_connect_kind == 'family' || $event_connect_kind == 'source') {
                foreach ($connect_sql as $connectDb) {
                    $sql = "SELECT e.*, l.location_location AS event_place
                        FROM humo_events e
                        LEFT JOIN humo_location l ON e.place_id = l.location_id
                        WHERE e.event_tree_id = :tree_id
                        AND e.event_gedcomnr = :event_gedcomnr
                        AND e.event_kind = 'object'
                        ORDER BY e.event_order";
                    $picture_qry = $dbh->prepare($sql);
                    $picture_qry->execute([
                        ':tree_id' => $tree_id,
                        ':event_gedcomnr' => $connectDb->connect_source_id
                    ]);
                    while ($pictureDb = $picture_qry->fetch(PDO::FETCH_OBJ)) {
                        $media_nr++;
                        $media_event_id[$media_nr] = $pictureDb->event_id;
                        $media_event_event[$media_nr] = $pictureDb->event_event;
                        $media_event_date[$media_nr] = $pictureDb->event_date;
                        $media_event_place[$media_nr] = $pictureDb->event_place;
                        $media_event_text[$media_nr] = $pictureDb->event_text;
                        // *** Remove last seperator ***
                        if (substr(rtrim($media_event_text[$media_nr]), -1) === "|") {
                            $media_event_text[$media_nr] = substr($media_event_text[$media_nr], 0, -1);
                        }
                        //$media_event_source[$media_nr]=$pictureDb->event_source;
                    }
                }
            }

            // ******************
            // *** Show media ***
            // ******************
            if ($media_nr > 0) {
                if ($screen_mode == "RTF") {
                    $process_text .= "\n";
                } else {
                    $process_text .= '<br>';
                }
            }

            if ($media_nr > 0) {
                $process_text .= '<div class="container-fluid mt-2">';
                $process_text .= '<div class="row g-3">';
            }
            for ($i = 1; $i < ($media_nr + 1); $i++) {
                $dateplace = $datePlace->date_place($media_event_date[$i], $media_event_place[$i]);
                // *** If possible show a thumb ***

                // *** Don't use entities in a picture ***
                //$event_event = html_entity_decode($pictureDb->event_event, ENT_NOQUOTES, 'ISO-8859-15');
                $event_event = $media_event_event[$i];

                // in case subfolders are made for photobook categories and this was not already set in $picture_path, look there
                // (if the $picture_path is already set with subfolder this anyway gives false and so the $picture_path given will work)
                $temp_path = $tree_pict_path; // use temp path to modify

                // look in category subfolder if exists
                if (array_key_exists(substr($event_event, 0, 3), $this->pcat_dirs)) {
                    $temp_path .= substr($event_event, 0, 2) . '/';
                }

                // *** In some cases the picture name must be converted to lower case ***
                if (file_exists($temp_path . strtolower($event_event))) {
                    $event_event = strtolower($event_event);
                }
                // *** Show photo using the lightbox effect ***
                if (in_array(strtolower(pathinfo($event_event, PATHINFO_EXTENSION)), array('jpeg', 'jpg', 'png', 'gif', 'bmp', 'tif', 'avif'))) {

                    $line_pos = 0;
                    if ($media_event_text[$i]) {
                        $line_pos = strpos($media_event_text[$i], "|");
                    }
                    $title_txt = $media_event_text[$i];
                    if ($line_pos > 0) {
                        $title_txt = substr($media_event_text[$i], 0, $line_pos);
                    }
                    $href_path = $mediaPath->give_media_path($temp_path, str_ireplace("%2F", "/", rawurlencode($event_event)));
                    // *** April 2021: using GLightbox ***
                    // *** lightbox can't handle brackets etc so encode it. ("urlencode" doesn't work since it changes spaces to +, so we use rawurlencode)
                    // *** But: reverse change of / character (if sub folders are used) ***
                    $picture = '<a href="' . $href_path . '" class="glightbox3" data-gallery="gallery' . $event_connect_id . '" data-glightbox="description: .custom-desc' . $media_event_id[$i] . '">';
                    // $picture = '<a href="' . $temp_path . str_ireplace("%2F", "/", rawurlencode($event_event)) . '" class="glightbox3" data-gallery="gallery' . $event_connect_id . '" data-glightbox="description: .custom-desc' . $media_event_id[$i] . '">';

                    // *** Need a class for multiple lines and HTML code in a text ***
                    $picture .= '<div class="glightbox-desc custom-desc' . $media_event_id[$i] . '">';
                    if ($dateplace) {
                        $picture .= $dateplace . '<br>';
                    }
                    $picture .= $title_txt . '</div>';

                    //$picture .= $this->print_thumbnail($tree_pict_path, $event_event); // sing default height
                    $picture .= $this->print_thumbnail($tree_pict_path, $event_event, 175, 120, 'BOOTSTRAP_CARD');

                    $picture .= '</a>';

                    $thumb_url = $this->thumbnail_exists($temp_path, $event_event); // returns url of thumb or empty string
                    if (!empty($thumb_url)) {
                        $templ_person["pic_path" . $i] = $thumb_url; //for the time being pdf only with thumbs
                    } else {
                        $templ_person["pic_path" . $i] = $temp_path . $event_event; // use original picture instead
                    }
                    // *** Remove spaces ***
                    $templ_person["pic_path" . $i] = trim($templ_person["pic_path" . $i]);
                } else {
                    // other media formats not to be displayed with lightbox
                    $href_path = $mediaPath->give_media_path($temp_path, $event_event);
                    $picture = '<a href="' . $href_path . '" target="_blank">' . $this->print_thumbnail($temp_path, $event_event) . '</a>';
                }

                // *** Show picture date and place ***
                $picture_text = '';
                if ($media_event_date[$i] || $media_event_place[$i]) {
                    if ($screen_mode != 'RTF') {
                        $picture_text = $dateplace . ' ';
                    }
                    $templ_person["pic_text" . $i] = $dateplace;
                }

                // *** Show text by picture of little space ***
                if (isset($media_event_text[$i]) && $media_event_text[$i]) {
                    if ($screen_mode != 'RTF') {
                        $picture_text .= ' ' . str_replace("&", "&amp;", $processText->process_text($media_event_text[$i], 'media'));
                    }
                    if (isset($templ_person["pic_text" . $i])) {
                        $templ_person["pic_text" . $i] .= ' ' . $media_event_text[$i];
                    } else {
                        $templ_person["pic_text" . $i] = $media_event_text[$i];
                    }
                }

                if ($screen_mode != 'RTF') {
                    // Jan. 2024: Don't connect a source to a picture if source page is shown.
                    if ($page != 'source') {
                        // *** Show source by picture ***
                        $source_array = '';
                        if ($event_connect_kind == 'person') {
                            $source_array = $showSources->show_sources2("person", "pers_event_source", $media_event_id[$i]);
                        } else {
                            $source_array = $showSources->show_sources2("family", "fam_event_source", $media_event_id[$i]);
                        }
                        if ($source_array) {
                            $picture_text .= $source_array['text'];
                        }
                    }

                    /*
                    // Original code
                    $process_text .= '<div class="photo">';
                    $process_text .= $picture;
                    if (!file_exists($temp_path . $event_event) && !file_exists($temp_path . strtolower($event_event))) {
                        $picture_text .= '<br><b>' . __('Missing image') . ':<br>' . $temp_path . $event_event . '</b>';
                    }
                    // *** Show text by picture ***
                    if (isset($picture_text)) {
                        $process_text .= '<div class="phototext">' . $picture_text . '</div>';
                    }
                    $process_text .= '</div>' . "\n";
                    */

                    $process_text .= '<div class="col-6 col-sm-6 col-md-3 col-lg-2">';
                    $process_text .= '<div class="card h-100 shadow-sm">';

                    $process_text .= $picture;
                    if (!file_exists($temp_path . $event_event) && !file_exists($temp_path . strtolower($event_event))) {
                        $picture_text .= '<br><b>' . __('Missing image') . ':<br>' . $temp_path . $event_event . '</b>';
                    }
                    // *** Show text by picture ***
                    if (isset($picture_text)) {
                        $process_text .= '<div class="card-text small">' . $picture_text . '</div>';
                    }

                    $process_text .= '</div>';
                    $process_text .= '</div>';
                }
            }

            if ($media_nr > 0) {
                $process_text .= '</div>';
                $process_text .= '</div>';

                $process_text .= '<br clear="All">';
                $templ_person["got_pics"] = 1;
            }
        }
        //return $process_text;
        $result[0] = $process_text;
        $result[1] = $templ_person; // local version with pic data
        return $result;
    }

    //search for a thumbnail or mime type placeholder and returns the image tag
    public function print_thumbnail($folder, $file, $maxw = 0, $maxh = 120, $css = '', $attrib = ''): string
    {
        $mediaPath = new MediaPath();
        $resizePicture = new ResizePicture();
        $htmlEscaper = new HtmlEscaper();

        // in current state this function is not displaying all formats of pictures that are allowed - for example it's not displaying webp
        $style = '';
        if ($maxw > 0 && $maxh > 0) {
            $style = 'width:auto; height:auto; max-width:' . (int) $maxw . 'px; max-height:' . (int) $maxh . 'px; ' . $css;
        } elseif ($maxw > 0) {
            $style = 'height:auto; max-width:' . (int) $maxw . 'px; ' . $css;
        } elseif ($maxh > 0) {
            $style = 'width:auto; max-height:' . (int) $maxh . 'px; ' . $css;
        } else {
            $style = 'width:auto; height:120px; ' . $css;
        }
        $img_style = ' style="' . $htmlEscaper->escHtml($style) . '" ' . $attrib;

        // *** Photoalbum, use bootstrap cards ***
        $img_class = '';
        if ($css == 'BOOTSTRAP_CARD') {
            $img_style = '';
            $img_class = ' class="card-img-top img-fluid"';
        }

        // *** Change path for admin scripts ***
        if (file_exists('images/missing-image.jpg')) {
            $prefix = '';
        } else {
            $prefix = '../';
        }

        if (!$file || !$folder) {
            // *** Don't change class or style in editor (at this moment) ***
            if (!$prefix) {
                $img_style = '';
                $img_class = ' class="card-img-top img-fluid"';
            }
            return '<img src="' . $htmlEscaper->escHtml($prefix . 'images/thumb_missing-image.jpg') . '" ' . $img_style . $img_class . ' title="' . $htmlEscaper->escHtml((string) $folder . $file . ' missing path/filename') . '">';
        }

        $thumb_url =  $this->thumbnail_exists($folder, $file);
        // *** found thumbnail ***
        if (!empty($thumb_url)) {
            // 01-03-2026: This code doesn't work for media path: media/tst/
            /*
            // There are problems with these relative paths - when called from lvl +1 (showMedia) its ok, when called from lvl +2 (editorEvent.php, thumbs.php) it gives bad directory argument for give_media_path
            // So i quick fix this by deciding dir and prefix dependant on calling file
            $backtrace = debug_backtrace();
            if (isset($backtrace[0]['file']) && isset($backtrace[0]['line'])) {
                $calling_file = basename($backtrace[0]['file']);
                // echo "<br>Function was called by:" . $calling_file;
            }

            if ($calling_file === 'editorEvent.php' || $calling_file === 'thumbs.php' || $calling_file === 'editor_media_select.php') {
                $folder_for_give_media_path = substr($folder, 3);
                //$prefix = '../';
            } else {
                $folder_for_give_media_path = $folder;
                //$prefix = '';
            }

            // I modified thumbnail_exist function to serve also only file in second mode with its logic because i have not enough knowledge for new/old paths/files format - so i copy the logic to be consistent
            $mode = 'onlyfile';
            $fileName = $this->thumbnail_exists($folder, $file, $mode);

            $src_path = $mediaPath->give_media_path($folder_for_give_media_path, $fileName);
            return '<img src="' . $htmlEscaper->escHtml($prefix . $src_path) . '"' . $img_style . $img_class . '>';
            */

            return '<img src="' . $htmlEscaper->escHtml($thumb_url) . '"' . $img_style . $img_class . '>';
        }

        // No thumbnail found, create a new one, first check if and where org_file exist
        if (array_key_exists(substr($file, 0, 3), $this->pcat_dirs)) {
            // photobook categories
            $folder .= substr($file, 0, 2) . '/';
        }
        if (!file_exists($folder . $file)) {
            return '<img src="' . $htmlEscaper->escHtml($prefix . 'images/thumb_missing-image.jpg') . '" ' . $img_style . $img_class . ' title="' . $htmlEscaper->escHtml((string) $folder . $file . ' not found') . '">';
        }

        // check for mime type and no_thumb file
        //if ($resizePicture->check_media_type($folder, $file) && !is_file($folder . '.' . $file . '.no_thumb')) {
        if ($resizePicture->check_media_type($folder, $file)) {
            // script will possibily die here and hidden no_thumb file becomes persistent
            // so this code might be skipped afterwards

            // TODO: aug 2025 thumbnails are created always at this moment, because of new thumbnail size.
            //if ($humo_option["thumbnail_auto_create"] == 'y' && $resizePicture->create_thumbnail($folder, $file)) {
            if ($resizePicture->create_thumbnail($folder, $file)) {
                $src_path = $mediaPath->give_media_path($folder, 'thumb_' . $file . '.jpg');
                return '<img src="' . $htmlEscaper->escHtml($src_path) . '"' . $img_style . $img_class . '>';
            }
        }

        $extensions_check = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $src_path = $mediaPath->give_media_path($folder, $file);
        switch ($extensions_check) {
            case 'pdf':
                return '<img src="' . $prefix . 'images/pdf.jpg"' . $img_class . ' alt="PDF">';
            case 'docx':
                return '<img src="' . $htmlEscaper->escHtml($src_path) . '"' . $img_style . $img_class . '>';
            case 'doc':
                return '<img src="' . $htmlEscaper->escHtml($src_path) . '"' . $img_style . $img_class . '>';
            case 'wmv':
                return '<img src="' . $htmlEscaper->escHtml($src_path) . '"' . $img_style . $img_class . '>';
            case 'avi':
                return '<img src="' . $htmlEscaper->escHtml($src_path) . '"' . $img_style . $img_class . '>';
            case 'mp4':
                return '<img src="' . $htmlEscaper->escHtml($src_path) . '"' . $img_style . $img_class . '>';
            case 'mpg':
                return '<img src="' . $htmlEscaper->escHtml($src_path) . '"' . $img_style . $img_class . '>';
            case 'mov':
                return '<img src="' . $htmlEscaper->escHtml($src_path) . '"' . $img_style . $img_class . '>';
            case 'wma':
                return '<img src="' . $prefix . 'images/video-file.png"' . $img_class . ' alt="WMA">';
            case 'wav':
                return '<img src="' . $prefix . 'images/audio.gif"' . $img_class . ' alt="WAV">';
            case 'mp3':
                return '<img src="' . $prefix . 'images/audio.gif"' . $img_class . ' alt="MP3">';
            case 'mid':
                return '<img src="' . $prefix . 'images/audio.gif"' . $img_class . ' alt="MID">';
            case 'ram':
                return '<img src="' . $prefix . 'images/audio.gif"' . $img_class . ' alt="RAM">';
            case 'ra':
                return '<img src="' . $prefix . 'images/audio.gif"' . $img_class . ' alt="RA">';
            case 'jpg':
                return '<img src="' . $htmlEscaper->escHtml($src_path) . '"' . $img_style . $img_class . '>';
            case 'jpeg':
                return '<img src="' . $src_path . '"' . $img_style . $img_class . '>';
            case 'png':
                return '<img src="' . $src_path . '"' . $img_style . $img_class . '>';
            case 'gif':
                return '<img src="' . $src_path . '"' . $img_style . $img_class . '>';
            case 'tif':
                return '<img src="' . $src_path . '"' . $img_style . $img_class . '>';
            case 'tiff':
                return '<img src="' . $src_path . '"' . $img_style . $img_class . '>';
            case 'bmp':
                return '<img src="' . $src_path . '"' . $img_style . $img_class . '>';
        }

        // No thumbnail found, return the original file.
        $src_path = $mediaPath->give_media_path($folder, $file);
        return '<img src="' . $htmlEscaper->escHtml($src_path) . '"' . $img_style . $img_class . '>';
    }

    public function thumbnail_exists($folder, $file, $mode = 'both'): string
    {
        //added second mode to return only the filename part for function give_media_path (see line ~159)
        if ($mode === 'onlyfile') {
            $folder1 = '';
        } elseif ($mode === 'both') {
            $folder1 = $folder;
        }

        $pparts = pathinfo($file);

        if (!$file || !file_exists($folder . $file)) {
            return '';
        }

        if (file_exists($folder . 'thumb_' . $file . '.jpg')) {
            // *** Check for old thumbnails ***
            list($width, $height) = getimagesize($folder . 'thumb_' . $file . '.jpg');
            if ($height == 120 || $width == 400) {
                // *** Remove old thumbnail. Will be recreated. ***
                unlink($folder . 'thumb_' . $file . '.jpg');

                // *** Recreate thumbnail using new size. ***
                $resizePicture = new ResizePicture();
                $resizePicture->create_thumbnail($folder, $file);
                if (!file_exists($folder . 'thumb_' . $file . '.jpg')) {
                    // Recreation failed.
                    return '';
                }
            }

            return ($folder1 . 'thumb_' . $file . '.jpg');
        }

        // *** Old naming of thumbnails ***
        if (file_exists($folder . 'thumb_' . $file)) {
            // *** Check for old thumbnails ***
            list($width, $height) = getimagesize($folder . 'thumb_' . $file);
            if ($height == 120) {
                // *** Remove old thumbnail. Will be recreated. ***
                unlink($folder . 'thumb_' . $file);
                return '';
            }

            return ($folder1 . 'thumb_' . $file);
        }
        if (file_exists($folder . $pparts['dirname'] . '/thumb_' . $pparts['basename'] . '.jpg')) {
            return ($folder1 . $pparts['dirname'] . '/thumb_' . $pparts['basename'] . '.jpg');
        }
        if (file_exists($folder . $pparts['dirname'] . '/thumb_' . $pparts['basename'])) {
            // old naming
            return ($folder1 . $pparts['dirname'] . '/thumb_' . $pparts['basename']);
        }

        if (array_key_exists(substr($file, 0, 3), $this->pcat_dirs)) {
            // check for cat folder
            $folder .= substr($file, 0, 2) . '/';
        }
        if (file_exists($folder . 'thumb_' . $file . '.jpg')) {
            return ($folder1 . 'thumb_' . $file . '.jpg');
        }
        if (file_exists($folder . 'thumb_' . $file)) {
            // old naming
            return ($folder1 . 'thumb_' . $file);
        }
        return '';
    }

    // returns a.array with existing cat subfolders key=>dir val=>category name localized
    private function set_pcat_dirs(): void
    {
        global $dbh, $tree_id, $selected_language;

        $data2sql = $dbh->prepare("SELECT * FROM humo_trees WHERE tree_id = :tree_id");
        $data2sql->execute([':tree_id' => $tree_id]);
        $FamilyTree = $data2sql->fetch(PDO::FETCH_OBJ);
        $tree_pict_path = $FamilyTree->tree_pict_path;
        if (substr($tree_pict_path, 0, 1) === '|') {
            $tree_pict_path = 'media/';
        }
        // adjust path to media dir
        $tree_pict_path = __DIR__ . '/../../' . $tree_pict_path;
        $tmp_pcat_dirs = array();
        $temp = $dbh->query("SHOW TABLES LIKE 'humo_photocat'");
        if ($temp->rowCount()) {
            // there is a category table
            $catg = $dbh->query("SELECT photocat_prefix FROM humo_photocat WHERE photocat_prefix != 'none' GROUP BY photocat_prefix");
            if ($catg->rowCount()) {
                while ($catDb = $catg->fetch(PDO::FETCH_OBJ)) {
                    $dirtest = $catDb->photocat_prefix;
                    if (is_dir($tree_pict_path . '/' . substr($dirtest, 0, 2))) {
                        // there is a subfolder of this prefix
                        $name = $dbh->prepare("SELECT * FROM humo_photocat WHERE photocat_prefix=? AND photocat_language=?");
                        $name->execute([$catDb->photocat_prefix, $selected_language]);
                        if ($name->rowCount()) {
                            // there is a name for this language
                            $nameDb = $name->fetch(PDO::FETCH_OBJ);
                            $catname = $nameDb->photocat_name;
                        } else {
                            // maybe a default is set
                            $name = $dbh->prepare("SELECT * FROM humo_photocat WHERE photocat_prefix=? AND photocat_language='default'");
                            $name->execute([$catDb->photocat_prefix]);
                            if ($name->rowCount()) {
                                // there is a default name for this category
                                $nameDb = $name->fetch(PDO::FETCH_OBJ);
                                $catname = $nameDb->photocat_name;
                            } else {
                                // no name found => show directory name
                                $catname = substr($dirtest, 0, 2);
                            }
                        }
                        $tmp_pcat_dirs[$dirtest] = $catname;
                    }
                }
            }
        }

        $this->pcat_dirs = $tmp_pcat_dirs;
    }
}

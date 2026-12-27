<?php

// *** Only logged in administrator or editor may download a GEDCOM file ***
session_start();
if (!isset($_SESSION['user_id_admin'])) {
    http_response_code(403);
    exit;
}

// *** Only download a GEDCOM file (.ged) from the gedcom folder. ***
//     The file name comes from POST, so do not trust the path:
//     use only the file name itself and check the extension.
$file_name = basename($_POST['file_name'] ?? '');
$extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

if ($file_name !== '' && $extension === 'ged') {
    // *** Same folders as GedcomExportModel::get_path() ***
    $folders = ['../gedcom_files/', '../../gedcom-bestanden/', '../../../gedcom-bestanden/'];
    foreach ($folders as $folder) {
        $file = $folder . $file_name;
        if (is_file($file)) {
            header("Content-Description: File Transfer");
            header("Content-Type: application/octet-stream");
            header("Content-Disposition: attachment; filename=\"" . $file_name . "\"");
            readfile($file);
            break;
        }
    }
}

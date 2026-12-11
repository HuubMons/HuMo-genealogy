<?php

namespace Genealogy\Admin\Migrations;

class Migration22
{
    private $dbh;

    public function __construct($dbh)
    {
        $this->dbh = $dbh;
    }

    public function up()
    {
        $cols = [
            'location_new_datetime'    => "ADD location_new_datetime DATETIME NULL",
            'location_new_user_id'     => "ADD location_new_user_id INT NULL",
            'location_changed_datetime' => "ADD location_changed_datetime DATETIME NULL",
            'location_changed_user_id'  => "ADD location_changed_user_id INT NULL",
        ];

        foreach ($cols as $col => $def) {
            $result = $this->dbh->query("SHOW COLUMNS FROM `humo_location` LIKE '$col'");
            if ($result->rowCount() === 0) {
                $this->dbh->exec("ALTER TABLE humo_location $def");
            }
        }
    }
}

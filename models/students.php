<?php

class StudentsModel extends Model {

    public function getAll() {
        $q = "SELECT s.*, g.name as `group` FROM students as s 
              LEFT JOIN groups as g ON (g.id = s.group_id)";
        return $this->db_select_array($q);
    }

    public function getGroups() {
        return $this->db_select_array("SELECT * FROM groups");
    }

    public function add() {
        $q = $this->insert_db_query($_POST, 'students');
        $this->db_query($q);
    }

    public function update() {
        $id = (int)$_POST['update'];
        $name = $_POST['name'][$id];
        $group_id = (int)$_POST['group_id'][$id];

        $q = "UPDATE students SET name = '$name', group_id = $group_id WHERE id = $id";
        $this->db_query($q);
    }

    public function delete() {
        $q = "DELETE FROM students WHERE id = " . (int)$_POST['delete'];
        $this->db_query($q);
    }
}
?>
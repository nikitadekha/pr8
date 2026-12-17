<?php

class SubjectsModel extends Model {

    public function getAll() {
        return $this->db_select_array("SELECT * FROM subjects");
    }

    public function add() {
        $q = $this->insert_db_query($_POST, 'subjects');
        $this->db_query($q);
    }

    public function update() {
        $id = (int)$_POST['update'];
        $name = $_POST['name'][$id];

        $q = "UPDATE subjects SET name = '$name' WHERE id = $id";
        $this->db_query($q);
    }

    public function delete() {
        $q = "DELETE FROM subjects WHERE id = " . (int)$_POST['delete'];
        $this->db_query($q);
    }
}
?>
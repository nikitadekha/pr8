<?php

class UspishnistModel extends Model {

    public function getAll() {
        $where = '';
        if (!empty($_GET['search'])) {
            $safe = mysqli_real_escape_string($this->link, trim($_GET['search']));
            $where = "WHERE st.name LIKE '%$safe%' OR sb.name LIKE '%$safe%'";
        }

        $q = "SELECT u.*, st.name as student_name, sb.name as subject_name 
              FROM uspishnist u
              LEFT JOIN students st ON st.id = u.student_id
              LEFT JOIN subjects sb ON sb.id = u.subject_id
              $where";
        return $this->db_select_array($q);
    }

    public function getStudents() {
        return $this->db_select_array("SELECT * FROM students");
    }

    public function getSubjects() {
        return $this->db_select_array("SELECT * FROM subjects");
    }

    public function add() {
        $q = $this->insert_db_query($_POST, 'uspishnist');
        $this->db_query($q);
    }

    public function update() {
        $id = (int)$_POST['update'];
        $student_id = (int)$_POST['student_id'][$id];
        $subject_id = (int)$_POST['subject_id'][$id];
        $mark = (int)$_POST['mark'][$id];

        $q = "UPDATE uspishnist SET student_id = $student_id, subject_id = $subject_id, mark = $mark WHERE id = $id";
        $this->db_query($q);
    }

    public function delete() {
        $q = "DELETE FROM uspishnist WHERE id = " . (int)$_POST['delete'];
        $this->db_query($q);
    }
}
?>
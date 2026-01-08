<?php
class Student
{
    protected $db;

    public function __construct($db)
    {
        $this->db = $db; // expects a mysqli connection
    }

    public function all()
    {
        $rows = [];
        $res = $this->db->query("SELECT * FROM students");
        if ($res) {
            while ($r = $res->fetch_assoc()) {
                $rows[] = $r;
            }
            $res->free();
        }
        return $rows;
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM students WHERE id = ? LIMIT 1");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();
        return $row;
    }

    public function create($name, $email, $course)
    {
        $stmt = $this->db->prepare("INSERT INTO students (name, email, course) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $name, $email, $course);
        $ok = $stmt->execute();
        $id = $this->db->insert_id;
        $stmt->close();
        return $ok ? $id : false;
    }

    public function update($id, $name, $email, $course)
    {
        $stmt = $this->db->prepare("UPDATE students SET name = ?, email = ?, course = ? WHERE id = ?");
        $stmt->bind_param('sssi', $name, $email, $course, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM students WHERE id = ?");
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}

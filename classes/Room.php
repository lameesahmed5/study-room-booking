<?php
class Room
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getAll()
    {
        $stmt = $this->db->query('SELECT * FROM rooms ORDER BY id');
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM rooms WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($name, $building, $capacity, $image)
    {
        $stmt = $this->db->prepare(
            'INSERT INTO rooms (name, building, capacity, image) VALUES (?, ?, ?, ?)'
        );
        return $stmt->execute([$name, $building, $capacity, $image]);
    }

    public function update($id, $name, $building, $capacity, $image)
    {
        $stmt = $this->db->prepare(
            'UPDATE rooms SET name = ?, building = ?, capacity = ?, image = ? WHERE id = ?'
        );
        return $stmt->execute([$name, $building, $capacity, $image, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM rooms WHERE id = ?');
        return $stmt->execute([$id]);
    }
}

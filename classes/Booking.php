<?php
class Booking
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function create($userId, $roomId, $date, $time)
    {
        $stmt = $this->db->prepare('INSERT INTO bookings (user_id, room_id, booking_date, start_time) VALUES (?, ?, ?, ?)');
        return $stmt->execute([$userId, $roomId, $date, $time]);
    }

    public function isSlotTaken($roomId, $date, $time)
    {
        $stmt = $this->db->prepare('SELECT id FROM bookings WHERE room_id = ? AND booking_date = ? AND start_time = ?');
        $stmt->execute([$roomId, $date, $time]);
        return $stmt->fetch() !== false;
    }

    public function getBookedTimes($roomId, $date)
    {
        $stmt = $this->db->prepare("SELECT TIME_FORMAT(start_time, '%H:%i') FROM bookings WHERE room_id = ? AND booking_date = ?");
        $stmt->execute([$roomId, $date]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getByUser($userId)
    {
        $stmt = $this->db->prepare(
            "SELECT bookings.id, bookings.booking_date, TIME_FORMAT(bookings.start_time, '%H:%i') AS start_time, rooms.name
             FROM bookings
             JOIN rooms ON bookings.room_id = rooms.id
             WHERE bookings.user_id = ?
             ORDER BY bookings.booking_date, bookings.start_time"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getAll()
    {
        $stmt = $this->db->query(
            "SELECT bookings.booking_date, TIME_FORMAT(bookings.start_time, '%H:%i') AS start_time,
                    users.full_name, rooms.name
             FROM bookings
             JOIN users ON bookings.user_id = users.id
             JOIN rooms ON bookings.room_id = rooms.id
             ORDER BY bookings.booking_date, bookings.start_time"
        );
        return $stmt->fetchAll();
    }

    public function cancel($id, $userId)
    {
        $stmt = $this->db->prepare('DELETE FROM bookings WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
        return $stmt->rowCount() > 0;
    }
}

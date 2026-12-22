<?php
require_once __DIR__ . "/db.php";

// In db.php, NurseDatabase::$connection must be protected for its child class.
class ShiftModel extends NurseDatabase
{
    public function myShifts(int $nurseId): array
    {
        $sql = "SELECT shift_id, shift_date, shift_type, ward, notes
                FROM shifts WHERE nurse_ref_id = ?
                ORDER BY shift_date, shift_type, shift_id";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $nurseId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function createShift(int $nurseId, string $date, string $type, string $ward, string $notes): void
    {
        $sql = "INSERT INTO shifts (nurse_ref_id, shift_date, shift_type, ward, notes)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("issss", $nurseId, $date, $type, $ward, $notes);
        $stmt->execute();
        $stmt->close();
    }

    public function updateShift(int $nurseId, int $shiftId, string $date, string $type, string $ward, string $notes): bool
    {
        // Both IDs are checked in the query that changes the record.
        $sql = "UPDATE shifts SET shift_date = ?, shift_type = ?, ward = ?, notes = ?
                WHERE shift_id = ? AND nurse_ref_id = ?";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("ssssii", $date, $type, $ward, $notes, $shiftId, $nurseId);
        $stmt->execute();
        $changed = $stmt->affected_rows;
        $stmt->close();

        // Saving the existing values also counts as a successful edit.
        if ($changed === 1) {
            return true;
        }

        $sql = "SELECT shift_id FROM shifts WHERE shift_id = ? AND nurse_ref_id = ?";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("ii", $shiftId, $nurseId);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows === 1;
        $stmt->close();
        return $exists;
    }

    public function cancelShift(int $nurseId, int $shiftId): bool
    {
        $sql = "DELETE FROM shifts WHERE shift_id = ? AND nurse_ref_id = ?";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("ii", $shiftId, $nurseId);
        $stmt->execute();
        $deleted = $stmt->affected_rows === 1;
        $stmt->close();
        return $deleted;
    }
}

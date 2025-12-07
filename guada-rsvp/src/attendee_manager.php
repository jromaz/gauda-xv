<?php
// filepath: /guada-rsvp/guada-rsvp/src/attendee_manager.php

require_once 'db.php';

function getConfirmedAttendees($filterName = '', $filterSurname = '', $filterTableNumber = '') {
    $db = connectToDatabase();
    $query = "SELECT * FROM rsvps WHERE 1=1";
    
    if (!empty($filterName)) {
        $query .= " AND name LIKE :name";
    }
    if (!empty($filterSurname)) {
        $query .= " AND surname LIKE :surname";
    }
    if (!empty($filterTableNumber)) {
        $query .= " AND table_number = :table_number";
    }

    $stmt = $db->prepare($query);

    if (!empty($filterName)) {
        $stmt->bindValue(':name', '%' . $filterName . '%');
    }
    if (!empty($filterSurname)) {
        $stmt->bindValue(':surname', '%' . $filterSurname . '%');
    }
    if (!empty($filterTableNumber)) {
        $stmt->bindValue(':table_number', $filterTableNumber);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function updateGuestCount($id, $newGuestCount) {
    $db = connectToDatabase();
    $query = "UPDATE rsvps SET guests = :guests WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindValue(':guests', $newGuestCount);
    $stmt->bindValue(':id', $id);
    return $stmt->execute();
}
?>
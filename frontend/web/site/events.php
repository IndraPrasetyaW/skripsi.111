<?php
// Mengatur header untuk JSON
header('Content-Type: application/json');

// Mengambil data booking dari database (misalnya menggunakan model Booking)
$events = [
    [
        "title" => "Event 1",
        "start" => "2024-10-17T10:00:00",
        "end" => "2024-10-17T12:00:00",
        "color" => "#ff0000"
    ],
    [
        "title" => "Event 2",
        "start" => "2024-10-18T14:00:00",
        "end" => "2024-10-18T16:00:00",
        "color" => "#00a65a"
    ]
];

// Mengembalikan data sebagai JSON
echo json_encode($events);

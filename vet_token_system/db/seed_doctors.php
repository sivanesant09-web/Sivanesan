<?php
require 'config.php';

$doctors = [
    ['Dr. James Wilson', 'Surgery Specialist', 'DVM, PhD (Surgery)', '9 AM - 1 PM', 'Available'],
    ['Dr. Sarah Miller', 'General Practitioner', 'BVSc & AH', '2 PM - 6 PM', 'Available'],
    ['Dr. Robert Brown', 'Emergency Medicine', 'MVSc (Emergency Care)', '6 PM - 10 PM', 'Available'],
    ['Dr. Emily Davis', 'Avian & Exotic Specialist', 'DVM (Exotic Pets)', '10 AM - 2 PM', 'On Leave']
];

$success_count = 0;
foreach ($doctors as $doc) {
    $stmt = $conn->prepare("INSERT INTO doctors (name, specialization, qualification, timing, availability) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $doc[0], $doc[1], $doc[2], $doc[3], $doc[4]);
    if ($stmt->execute()) {
        $success_count++;
    }
}

echo "Seeded $success_count doctors successfully.";
?>

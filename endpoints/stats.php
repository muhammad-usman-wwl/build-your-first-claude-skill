<?php
/**
 * QuickNotes API
 * Purpose: Return note totals and counts grouped by tag.
 * Conventions: PDO prepared statements only; JSON in, JSON out.
 */

function handleStats(PDO $pdo): void
{
    $totalStatement = $pdo->prepare('SELECT COUNT(*) AS total FROM notes');
    $totalStatement->execute();
    $total = (int) $totalStatement->fetch()['total'];

    $tagStatement = $pdo->prepare('SELECT tag, COUNT(*) AS count FROM notes GROUP BY tag ORDER BY tag');
    $tagStatement->execute();

    $notesPerTag = [];
    foreach ($tagStatement->fetchAll() as $row) {
        $notesPerTag[$row['tag']] = (int) $row['count'];
    }

    echo json_encode([
        'total_notes' => $total,
        'notes_per_tag' => $notesPerTag,
    ]);
}

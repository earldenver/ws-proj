<?php

// Mga helper ni para masuta kung naa ang edited_at column ug magamit kini sa query.
/** Susiha kausa kung naa ang edited_at column sa questions table. */
function questionHasEditedAtColumn(PDO $pdo): bool
{
    static $exists = null;
    if ($exists !== null) {
        return $exists;
    }

    $stmt = $pdo->query(
        "SELECT EXISTS (
            SELECT 1
            FROM information_schema.columns
            WHERE table_schema = current_schema()
              AND table_name = 'questions'
              AND column_name = 'edited_at'
        )"
    );
    $exists = (bool)$stmt->fetchColumn();
    $stmt->closeCursor();

    return $exists;
}

/** Ibalik ang SQL nga column expression; gamita ang NULL kung wala ang column. */
function questionEditedAtSelect(PDO $pdo): string
{
    return questionHasEditedAtColumn($pdo)
        ? "q.edited_at"
        : "NULL::timestamptz";
}

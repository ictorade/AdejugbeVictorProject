<?php
session_start();

if (!isset($_SESSION['flagged_questions'])) {
    $_SESSION['flagged_questions'] = [];
}

$qid = $_POST['question_id'] ?? null;
$flagged = $_POST['flagged'] ?? null;

if ($qid !== null) {
    if ($flagged === 'true') {
        $_SESSION['flagged_questions'][$qid] = true;
    } else {
        unset($_SESSION['flagged_questions'][$qid]);
    }
}

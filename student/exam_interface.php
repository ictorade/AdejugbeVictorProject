<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

// Save submitted answers and flags to session
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'answer_') === 0) {
            $qid = str_replace('answer_', '', $key);
            $_SESSION['student_answers'][$qid] = $value;
        }
    }
    $_SESSION['flagged_questions'] = $_POST['flagged'] ?? [];
}

$questions = $_SESSION['exam_questions'] ?? [];
$student_answers = $_SESSION['student_answers'] ?? [];
$flagged_questions = $_SESSION['flagged_questions'] ?? [];
$exam_start_time = $_SESSION['exam_start_time'] ?? time();
$exam_duration = $_SESSION['exam_duration'] ?? (30 * 60);

// Group questions by subject
$grouped_questions = [];
foreach ($questions as $q) {
    $subject = $q['subject'];
    $grouped_questions[$subject][] = $q;
}
$subjects = array_keys($grouped_questions);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exam Interface</title>
    <link rel="stylesheet" href="../assets/css/exam_interface.css">
</head>
<body>
<h2>Exam In Progress</h2>
<div id="timer">Loading timer...</div>
<button id="review-flagged-btn" type="button" onclick="reviewFlagged()">🔍 Review Flagged</button> 


<div>
    <?php foreach ($subjects as $index => $subject): ?>
        <button class="subject-btn<?php echo $index === 0 ? ' active' : ''; ?>" data-subject="<?php echo $subject; ?>" onclick="showSubject('<?php echo $subject; ?>')">
            <?php echo htmlspecialchars($subject); ?>
        </button>
    <?php endforeach; ?>
</div>


<form id="exam-form" action="submit_exam.php" method="POST">
    <input type="hidden" name="subject" value="<?php echo $subjects[0]; ?>">
    <?php foreach ($grouped_questions as $subject => $subject_questions): ?>
        <div class="question-box" data-subject="<?php echo $subject; ?>" style="<?php echo ($subject === $subjects[0]) ? 'display:block;' : ''; ?>">
            <h3><?php echo $subject; ?> Questions</h3>
            <?php foreach ($subject_questions as $index => $q): ?>
                <?php $qid = $q['id']; ?>
               <div id="q_<?php echo $qid; ?>" class="<?= in_array($qid, $flagged_questions) ? 'flagged' : '' ?>">
                    <p><strong>Q<?php echo $index + 1; ?>:</strong> <?php echo htmlspecialchars($q['question']); ?></p>
                    <?php foreach (['A', 'B', 'C', 'D'] as $option): 
                        $checked = isset($student_answers[$qid]) && $student_answers[$qid] === $option ? 'checked' : '';
                    ?>
                        <label>
                            <input type="radio" name="answer_<?php echo $qid; ?>" value="<?php echo $option; ?>" <?php echo $checked; ?>>
                            <?php echo $option; ?>. <?php echo htmlspecialchars($q['option_' . strtolower($option)]); ?>
                        </label><br>
                    <?php endforeach; ?>
                    <label style="color: orange;">
                    <input type="checkbox" name="flagged[]" value="<?php echo $qid; ?>" <?php echo array_key_exists($qid, $flagged_questions) ? 'checked' : ''; ?>>
                    ⚑ Flag this question
                    </label>
                    <input type="hidden" name="question_ids[]" value="<?php echo $qid; ?>">
                </div>
                <hr>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
    <br>
    <button type="button" onclick="checkFlagsBeforeSubmit()">Submit Exam</button>
</form>

<script>
    const currentSubject = "<?php echo $subjects[0]; ?>";
    let flaggedIndex = 0;

    function showSubject(subject) {
        document.querySelectorAll('.question-box').forEach(box => {
            box.style.display = box.dataset.subject === subject ? 'block' : 'none';
        });
        document.querySelectorAll('.subject-btn').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.subject === subject);
        });
    }

    function updateTimer() {
        const endTime = <?php echo $exam_start_time + $exam_duration; ?>;
        const now = Math.floor(Date.now() / 1000);
        let remaining = endTime - now;
        if (remaining <= 0) {
            document.getElementById('timer').textContent = "Time's up! Submitting...";
            document.getElementById('exam-form').submit();
            return;
        }
        const minutes = Math.floor(remaining / 60);
        const seconds = remaining % 60;
        document.getElementById('timer').textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
    }

    function saveAnswer(qid, value) {
        fetch("save_answer.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: `question_id=${qid}&answer=${value}`
        });
    }

    function saveFlag(qid, isFlagged) {
        fetch("save_flag.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: `question_id=${qid}&flagged=${isFlagged}`
        });
    }

    function attachListeners() {
        document.querySelectorAll("input[type=radio]").forEach(radio => {
            radio.addEventListener("change", function () {
                saveAnswer(this.name.replace('answer_', ''), this.value);
            });
        });

        document.querySelectorAll("input[type=checkbox][name='flagged[]']").forEach(box => {
            box.addEventListener("change", function () {
                saveFlag(this.value, this.checked);
            });
        });
    }
    document.querySelectorAll("input[type=checkbox][name='flagged[]']").forEach(box => {
    box.addEventListener("change", function () {
        const parent = this.closest("div");
        if (this.checked) {
            parent.classList.add("flagged");
        } else {
            parent.classList.remove("flagged");
        }
        saveFlag(this.value, this.checked);
    });
});
document.querySelectorAll("input[type=checkbox][name='flagged[]']").forEach(box => {
    box.addEventListener("change", function () {
        const parent = this.closest("div");
        if (this.checked) {
            parent.classList.add("flagged");
        } else {
            parent.classList.remove("flagged");
        }
        saveFlag(this.value, this.checked);
    });
});



    function checkFlagsBeforeSubmit() {
        const flagged = document.querySelectorAll("input[type=checkbox][name='flagged[]']:checked").length;
        if (flagged > 0) {
            const confirmSubmit = confirm(`🚩 You have flagged ${flagged} question(s).\nAre you sure you want to submit the exam?`);
            if (!confirmSubmit) return;
        }
        document.getElementById('exam-form').submit();
    }
    
    function reviewFlagged() {
        const flaggedDivs = document.querySelectorAll('.flagged');
        if (flaggedDivs.length === 0) {
            alert("✅ No flagged questions.");
            return;
        }
        if (flaggedIndex >= flaggedDivs.length) flaggedIndex = 0;

        const el = flaggedDivs[flaggedIndex];
        el.classList.add("flag-highlight");
        el.scrollIntoView({ behavior: "smooth", block: "center" });

        setTimeout(() => el.classList.remove("flag-highlight"), 1500);
        flaggedIndex++;
    }

document.addEventListener("visibilitychange", function () {
    if (document.visibilityState === "hidden") {
        // Wait 300ms to confirm real tab switch (not just link click)
        visibilityTimer = setTimeout(() => {
            tabSwitchCount++;
            if (tabSwitchCount === 1) {
                alert("❌ You disobeyed the instruction and switched tabs. Submitting your exam.");
                document.getElementById('exam-form').submit();
            }
        }, 300);
    } else {
        // If user returns quickly, cancel the false positive
        clearTimeout(visibilityTimer);
    }
});

    document.addEventListener("DOMContentLoaded", () => {
        showSubject(currentSubject);
        updateTimer();
        attachListeners();
        setInterval(updateTimer, 1000);
    });
</script>
</body>
</html>
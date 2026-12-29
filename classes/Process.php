<?php
declare(strict_types=1);

$filepath = realpath(__DIR__);
include_once $filepath . '/../lib/Session.php';
include_once $filepath . '/../lib/Database.php';
include_once $filepath . '/../helpers/Format.php';
include_once $filepath . '/Exam.php';

class Process
{
    private Database $db;
    private Format $fm;
    private Exam $exm;

    public function __construct()
    {
        $this->db = new Database();
        $this->fm = new Format();
        $this->exm = new Exam();
    }

    public function processData(array $data): string
    {
        $selectedAns = (int) ($data['ans'] ?? 0);
        $number = (int) ($data['number'] ?? 0);

        if ($number <= 0) {
            header('Location: exam.php');
            exit();
        }
        if ($selectedAns <= 0) {
            return "<span class='error'>Please select an answer before continuing!</span>";
        }

        if (!isset($_SESSION['score'])) {
            $_SESSION['score'] = 0;
        }
        if (!isset($_SESSION['answered_ques']) || !is_array($_SESSION['answered_ques'])) {
            $_SESSION['answered_ques'] = [];
        }

        if (!in_array($number, $_SESSION['answered_ques'], true)) {
            $right = $this->rightAns($number);
            if ($right !== null && $right === $selectedAns) {
                $_SESSION['score'] = (int) $_SESSION['score'] + 1;
            }
            $_SESSION['answered_ques'][] = $number;
        }

        $nextQuesNo = $this->exm->getNextQuesNoAfter($number);
        if ($nextQuesNo === null) {
            $score = (int) $_SESSION['score'];
            $total = max(1, $this->exm->getTotalRows());
            $percentage = round(($score / $total) * 100, 2);
            $userid = (int) Session::get('userid');

            if ($userid > 0) {
                $this->db->insert(
                    'INSERT INTO tbl_exam_results (userid, score, total_questions, percentage) VALUES (?, ?, ?, ?)',
                    [$userid, $score, $total, $percentage]
                );
            }

            $_SESSION['last_score'] = $score;
            $_SESSION['last_total'] = $total;
            $_SESSION['last_percentage'] = $percentage;
            unset($_SESSION['score'], $_SESSION['answered_ques']);

            header('Location: final.php');
            exit();
        }

        header('Location: test.php?q=' . $nextQuesNo);
        exit();
    }

    private function rightAns(int $number): ?int
    {
        $row = $this->db->selectOne(
            'SELECT id FROM tbl_ans WHERE quesNo = ? AND rightAns = 1 LIMIT 1',
            [$number]
        );
        return $row !== null ? (int) $row['id'] : null;
    }
}

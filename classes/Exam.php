<?php
declare(strict_types=1);

$filepath = realpath(__DIR__);
include_once $filepath . '/../lib/Database.php';
include_once $filepath . '/../helpers/Format.php';

class Exam
{
    private Database $db;
    private Format $fm;

    public function __construct()
    {
        $this->db = new Database();
        $this->fm = new Format();
    }

    public function addQuestions(array $data): string
    {
        $quesNo = (int) ($data['quesNo'] ?? 0);
        $ques = $this->fm->validation($data['ques'] ?? '');
        $ans = [
            1 => $this->fm->validation($data['ans1'] ?? ''),
            2 => $this->fm->validation($data['ans2'] ?? ''),
            3 => $this->fm->validation($data['ans3'] ?? ''),
            4 => $this->fm->validation($data['ans4'] ?? ''),
        ];
        $rightAns = (int) ($data['rightAns'] ?? 0);

        if ($quesNo <= 0 || $ques === '') {
            return "<span class='error'>Question number and text are required!</span>";
        }
        if ($rightAns < 1 || $rightAns > 4 || $ans[$rightAns] === '') {
            return "<span class='error'>Correct answer number must be between 1 and 4 and point to a non-empty choice!</span>";
        }
        foreach ($ans as $choice) {
            if ($choice === '') {
                return "<span class='error'>All four answer choices are required!</span>";
            }
        }
        if (count(array_unique($ans)) < 4) {
            return "<span class='error'>All four answer choices must be distinct!</span>";
        }

        $exists = $this->db->selectOne('SELECT id FROM tbl_ques WHERE quesNo = ? LIMIT 1', [$quesNo]);
        if ($exists !== null) {
            return "<span class='error'>Question No {$quesNo} already exists!</span>";
        }

        $statements = [
            ['sql' => 'INSERT INTO tbl_ques (quesNo, ques) VALUES (?, ?)', 'params' => [$quesNo, $ques]],
        ];
        foreach ($ans as $key => $ansName) {
            $isRight = ($rightAns === $key) ? 1 : 0;
            $statements[] = [
                'sql' => 'INSERT INTO tbl_ans (quesNo, rightAns, ans) VALUES (?, ?, ?)',
                'params' => [$quesNo, $isRight, $ansName],
            ];
        }

        $this->db->batch($statements);
        return "<span class='success'>Question Added Successfully...</span>";
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getQueByOrder(): array
    {
        return $this->db->select('SELECT id, quesNo, ques, created_at FROM tbl_ques ORDER BY quesNo ASC');
    }

    public function delQuestion(int $quesNo): string
    {
        if ($quesNo <= 0) {
            return "<span class='error'>Invalid question number!</span>";
        }

        $this->db->batch([
            ['sql' => 'DELETE FROM tbl_ans WHERE quesNo = ?', 'params' => [$quesNo]],
            ['sql' => 'DELETE FROM tbl_ques WHERE quesNo = ?', 'params' => [$quesNo]],
        ]);

        return "<span class='success'>Data Deleted Successfully...</span>";
    }

    public function getTotalRows(): int
    {
        $row = $this->db->selectOne('SELECT COUNT(*) AS total FROM tbl_ques');
        return (int) ($row['total'] ?? 0);
    }

    public function getNextQuesNo(): int
    {
        $row = $this->db->selectOne('SELECT COALESCE(MAX(quesNo), 0) + 1 AS next_no FROM tbl_ques');
        return (int) ($row['next_no'] ?? 1);
    }

    public function getQuestion(): ?array
    {
        return $this->db->selectOne('SELECT id, quesNo, ques FROM tbl_ques ORDER BY quesNo ASC LIMIT 1');
    }

    public function getQuesByNumber(int $number): ?array
    {
        return $this->db->selectOne('SELECT id, quesNo, ques FROM tbl_ques WHERE quesNo = ? LIMIT 1', [$number]);
    }

    public function getQuestionPosition(int $quesNo): int
    {
        $row = $this->db->selectOne('SELECT COUNT(*) AS pos FROM tbl_ques WHERE quesNo <= ?', [$quesNo]);
        return (int) ($row['pos'] ?? 1);
    }

    public function getNextQuesNoAfter(int $quesNo): ?int
    {
        $row = $this->db->selectOne(
            'SELECT quesNo FROM tbl_ques WHERE quesNo > ? ORDER BY quesNo ASC LIMIT 1',
            [$quesNo]
        );
        return $row !== null ? (int) $row['quesNo'] : null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAnswer(int $number): array
    {
        return $this->db->select(
            'SELECT id, quesNo, rightAns, ans FROM tbl_ans WHERE quesNo = ? ORDER BY id ASC',
            [$number]
        );
    }
}

<?php
declare(strict_types=1);

$filepath = realpath(__DIR__);
include_once $filepath . '/../lib/Session.php';
include_once $filepath . '/../lib/Database.php';
include_once $filepath . '/../helpers/Format.php';

class Admin
{
    private Database $db;
    private Format $fm;

    public function __construct()
    {
        $this->db = new Database();
        $this->fm = new Format();
    }

    public function getAdminData(array $data): string
    {
        $adminUser = $this->fm->validation($data['adminUser'] ?? '');
        $adminPass = (string) ($data['adminPass'] ?? '');

        if ($adminUser === '' || $adminPass === '') {
            return "<span class='error'>Username and Password must not be empty!</span>";
        }

        $value = $this->db->selectOne(
            'SELECT adminId, adminUser, adminPass, role FROM tbl_admin WHERE LOWER(adminUser) = LOWER(?) LIMIT 1',
            [$adminUser]
        );

        $trimmedPass = trim($adminPass);
        $passMatched = $value !== null && (
            password_verify($adminPass, (string) $value['adminPass'])
            || ($trimmedPass !== $adminPass && password_verify($trimmedPass, (string) $value['adminPass']))
        );

        if ($passMatched) {
            $role = (string) ($value['role'] ?? 'admin');
            if (!in_array($role, ['admin', 'staff'], true)) {
                return "<span class='error'>Account is not authorized for admin access!</span>";
            }

            Session::regenerate();
            Session::set('adminLogin', true);
            Session::set('adminUser', (string) $value['adminUser']);
            Session::set('adminId', (int) $value['adminId']);
            Session::set('adminRole', $role);
            session_write_close();

            header('Location: ' . Session::adminUrl('index.php'));
            exit();
        }

        return "<span class='error'>Username or Password Not Matched!</span>";
    }

    /**
     * Fetch live dashboard statistics from Cloudflare D1.
     *
     * @return array<string, mixed>
     */
    public function getDashboardStats(): array
    {
        $usersRow = $this->db->selectOne(
            'SELECT COUNT(*) AS total_users, COALESCE(SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END), 0) AS active_users FROM tbl_user'
        );
        $quesRow = $this->db->selectOne('SELECT COUNT(*) AS total_questions FROM tbl_ques');
        $attemptsRow = $this->db->selectOne('SELECT COUNT(*) AS total_attempts FROM tbl_exam_results');
        $recentResults = $this->db->select(
            'SELECT r.resultId, r.score, r.total_questions, r.percentage, r.submitted_at, u.name, u.username
             FROM tbl_exam_results r
             INNER JOIN tbl_user u ON u.userid = r.userid
             ORDER BY r.submitted_at DESC, r.resultId DESC
             LIMIT 5'
        );

        return [
            'total_users' => (int) ($usersRow['total_users'] ?? 0),
            'active_users' => (int) ($usersRow['active_users'] ?? 0),
            'total_questions' => (int) ($quesRow['total_questions'] ?? 0),
            'total_attempts' => (int) ($attemptsRow['total_attempts'] ?? 0),
            'recent_results' => $recentResults,
        ];
    }
}

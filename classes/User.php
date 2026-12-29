<?php
declare(strict_types=1);

$filepath = realpath(__DIR__);
include_once $filepath . '/../lib/Session.php';
include_once $filepath . '/../lib/Database.php';
include_once $filepath . '/../helpers/Format.php';

class User
{
    private Database $db;
    private Format $fm;

    public function __construct()
    {
        $this->db = new Database();
        $this->fm = new Format();
    }

    public function userRegistration(string $name, string $username, string $password, string $email): void
    {
        $name = $this->fm->validation($name);
        $username = $this->fm->validation($username);
        $email = strtolower($this->fm->validation($email));

        if ($name === '' || $username === '' || $password === '' || $email === '') {
            echo "<span class='error'>Fields Must Not be Empty!</span>";
            return;
        }
        if (strlen($password) < 6) {
            echo "<span class='error'>Password must be at least 6 characters!</span>";
            return;
        }
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            echo "<span class='error'>Invalid Email Address!</span>";
            return;
        }

        $existing = $this->db->selectOne(
            'SELECT userid, email, username FROM tbl_user WHERE LOWER(email) = LOWER(?) OR LOWER(username) = LOWER(?) LIMIT 1',
            [$email, $username]
        );

        if ($existing !== null) {
            if (strtolower((string) $existing['email']) === $email) {
                echo "<span class='error'>Email Address Already Exists!</span>";
            } else {
                echo "<span class='error'>Username Already Exists!</span>";
            }
            return;
        }

        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        $inserted = $this->db->insert(
            'INSERT INTO tbl_user (name, username, password, email, role, status) VALUES (?, ?, ?, ?, ?, ?)',
            [$name, $username, $passwordHash, $email, 'student', 0]
        );

        if ($inserted) {
            echo "<span class='success'>Registration Successful! You can now log in.</span>";
        } else {
            echo "<span class='error'>Error.. Not Registered!</span>";
        }
    }

    public function userLogin(string $email, string $password): void
    {
        $email = strtolower($this->fm->validation($email));

        if ($email === '' || $password === '') {
            echo 'empty';
            return;
        }

        $value = $this->db->selectOne(
            'SELECT userid, name, username, password, email, role, status FROM tbl_user WHERE LOWER(email) = LOWER(?) LIMIT 1',
            [$email]
        );

        if ($value === null || !password_verify($password, (string) $value['password'])) {
            echo 'error';
            return;
        }

        if ((int) $value['status'] === 1) {
            echo 'disable';
            return;
        }

        Session::regenerate();
        Session::set('login', true);
        Session::set('userid', (int) $value['userid']);
        Session::set('username', (string) $value['username']);
        Session::set('name', (string) $value['name']);
        Session::set('email', (string) $value['email']);
        Session::set('userRole', (string) ($value['role'] ?? 'student'));
        session_write_close();
        echo 'success';
    }

    public function getUserData(int $userid): ?array
    {
        return $this->db->selectOne(
            'SELECT userid, name, username, email, role, status, created_at FROM tbl_user WHERE userid = ? LIMIT 1',
            [$userid]
        );
    }

    public function updateUserData(int $userid, array $data): string
    {
        $name = $this->fm->validation($data['name'] ?? '');
        $username = $this->fm->validation($data['username'] ?? '');
        $email = strtolower($this->fm->validation($data['email'] ?? ''));

        if ($name === '' || $username === '' || $email === '') {
            return "<span class='error'>Fields must not be empty!</span>";
        }
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return "<span class='error'>Invalid Email Address!</span>";
        }

        $conflict = $this->db->selectOne(
            'SELECT userid FROM tbl_user WHERE (LOWER(email) = LOWER(?) OR LOWER(username) = LOWER(?)) AND userid != ? LIMIT 1',
            [$email, $username, $userid]
        );
        if ($conflict !== null) {
            return "<span class='error'>Email or Username already in use by another account!</span>";
        }

        $updated = $this->db->update(
            'UPDATE tbl_user SET name = ?, username = ?, email = ? WHERE userid = ?',
            [$name, $username, $email, $userid]
        );

        if ($updated) {
            Session::set('name', $name);
            Session::set('username', $username);
            Session::set('email', $email);
            return "<span class='success'>User Data Updated!</span>";
        }

        return "<span class='error'>User Data Not Updated!</span>";
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAllUser(?string $search = null): array
    {
        $term = trim((string) ($search ?? ''));
        if ($term !== '') {
            $like = '%' . $term . '%';
            return $this->db->select(
                'SELECT userid, name, username, email, role, status, created_at
                 FROM tbl_user
                 WHERE name LIKE ? OR username LIKE ? OR email LIKE ?
                 ORDER BY userid DESC',
                [$like, $like, $like]
            );
        }

        return $this->db->select(
            'SELECT userid, name, username, email, role, status, created_at FROM tbl_user ORDER BY userid DESC'
        );
    }

    public function disableUser(int $userid): string
    {
        $updated = $this->db->update(
            'UPDATE tbl_user SET status = 1 WHERE userid = ?',
            [$userid]
        );
        return $updated
            ? "<span class='success'>User Disabled!</span>"
            : "<span class='error'>User Not Disabled!</span>";
    }

    public function enableUser(int $userid): string
    {
        $updated = $this->db->update(
            'UPDATE tbl_user SET status = 0 WHERE userid = ?',
            [$userid]
        );
        return $updated
            ? "<span class='success'>User Enabled!</span>"
            : "<span class='error'>User Not Enabled!</span>";
    }

    public function deleteUser(int $userid): string
    {
        $this->db->batch([
            ['sql' => 'DELETE FROM tbl_exam_results WHERE userid = ?', 'params' => [$userid]],
            ['sql' => 'DELETE FROM tbl_user WHERE userid = ?', 'params' => [$userid]],
        ]);
        return "<span class='success'>User Removed!</span>";
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getUserResults(int $userid): array
    {
        return $this->db->select(
            'SELECT resultId, score, total_questions, percentage, submitted_at
             FROM tbl_exam_results
             WHERE userid = ?
             ORDER BY submitted_at DESC, resultId DESC
             LIMIT 10',
            [$userid]
        );
    }
}

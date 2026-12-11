<?php
declare(strict_types=1);

class AuthController
{
    public function __construct(private PDO $db) {}

    public function login(string $username, string $password): bool
    {
        $q = $this->db->prepare(
            "SELECT id_pengguna,nama,username,password,role,status
             FROM pengguna WHERE username = :username LIMIT 1"
        );
        $q->execute([':username' => trim($username)]);
        $user = $q->fetch();

        if (!$user || $user['status'] !== 'aktif' || !password_verify($password, (string)$user['password'])) {
            return false;
        }

        Auth::login($user);
        return true;
    }

    public function administratorExists(): bool
    {
        return (int)$this->db->query(
            "SELECT COUNT(*) FROM pengguna WHERE role = 'administrator'"
        )->fetchColumn() > 0;
    }

    public function createFirstAdministrator(string $nama, string $username, string $password): array
    {
        $nama = trim($nama);
        $username = trim($username);

        if ($nama === '' || mb_strlen($nama) > 100) {
            return ['sukses' => false, 'pesan' => 'Nama wajib diisi (maksimal 100 karakter).'];
        }
        if (!preg_match('/^[a-zA-Z0-9._-]{4,50}$/', $username)) {
            return ['sukses' => false, 'pesan' => 'Username harus 4–50 karakter: huruf, angka, titik, garis bawah, atau strip.'];
        }
        if (strlen($password) < 10) {
            return ['sukses' => false, 'pesan' => 'Password minimal 10 karakter.'];
        }

        try {
            $this->db->beginTransaction();
            $exists = (int)$this->db->query(
                "SELECT COUNT(*) FROM pengguna WHERE role = 'administrator' FOR UPDATE"
            )->fetchColumn();
            if ($exists > 0) {
                $this->db->rollBack();
                return ['sukses' => false, 'pesan' => 'Administrator sudah dibuat. Silakan login.'];
            }

            $q = $this->db->prepare(
                "INSERT INTO pengguna(nama,username,password,role,status)
                 VALUES(:nama,:username,:password,'administrator','aktif')"
            );
            $q->execute([
                ':nama' => $nama,
                ':username' => $username,
                ':password' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            $this->db->commit();
            return ['sukses' => true, 'pesan' => 'Akun administrator berhasil dibuat. Silakan login.'];
        } catch (PDOException $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            if ($e->getCode() === '23000') {
                return ['sukses' => false, 'pesan' => 'Username sudah digunakan.'];
            }
            throw $e;
        }
    }
}

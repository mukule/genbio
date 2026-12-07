<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $useTimestamps = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';

    protected $allowedFields = [
        'uuid',
        'first_name',
        'last_name',
        'email',
        'password',
        'role',
        'is_active',
        'reset_token',
        'reset_token_expiry',
        'email_verified_at',
        'remember_token',
        'last_login'
    ];

    protected $beforeInsert = ['addUuid', 'setDefaultRole', 'hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    // =========================
    // UUID
    // =========================
    protected function addUuid(array $data)
    {
        if (empty($data['data']['uuid'])) {
            $data['data']['uuid'] = $this->generateUuid();
        }
        return $data;
    }

    protected function generateUuid(): string
    {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff)
        );
    }

    // =========================
    // DEFAULT ROLE
    // =========================
    protected function setDefaultRole(array $data)
    {
        if (empty($data['data']['role'])) {
            $data['data']['role'] = 'user';
        }
        return $data;
    }

    // =========================
    // PASSWORD HASHING
    // =========================
    protected function hashPassword(array $data)
    {
        if (!isset($data['data']['password'])) {
            return $data;
        }

        if (!password_get_info($data['data']['password'])['algo']) {
            $data['data']['password'] = password_hash(
                $data['data']['password'],
                PASSWORD_DEFAULT
            );
        }

        return $data;
    }

    // =========================
    // LOGIN CHECK
    // =========================
    public function verifyLogin(string $email, string $password)
    {
        $user = $this->where('email', $email)->first();

        if (!$user) {
            return null;
        }

        if (!password_verify($password, $user['password'])) {
            return null;
        }

        if (isset($user['is_active']) && $user['is_active'] != 1) {
            return 'inactive';
        }

        return $user;
    }

    // =========================
    // FULL NAME
    // =========================
    public function getFullName(int $userId): ?string
    {
        $user = $this->find($userId);

        return $user
            ? trim($user['first_name'] . ' ' . $user['last_name'])
            : null;
    }

    // =========================
    // UPDATE USER NAME (CLEAN)
    // =========================
    public function updateUserName(int $userId, string $firstName, string $lastName): bool
    {
        return $this->update($userId, [
            'first_name' => $firstName,
            'last_name'  => $lastName
        ]);
    }

    // =========================
    // FIND BY EMAIL
    // =========================
    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }

    // =========================
    // FIND BY EMAIL + NATIONAL ID
    // =========================
    public function findByEmailAndNationalId(string $email, string $nationalId): ?array
    {
        return $this->db->table($this->table)
            ->select('users.*')
            ->join('user_details', 'user_details.user_id = users.id', 'left')
            ->where('users.email', $email)
            ->where('user_details.national_id', $nationalId)
            ->get()
            ->getRowArray();
    }

    // =========================
    // USER STATUS
    // =========================
    public function setUserStatus(int $userId, bool $active): bool
    {
        return (bool) $this->update($userId, [
            'is_active' => $active ? 1 : 0
        ]);
    }

    // =========================
    // COUNT USERS
    // =========================
    public function countUsers(): int
    {
        return $this->countAllResults();
    }

    // =========================
    // PAGINATED USERS
    // =========================
    public function getUsersPaginated($filters = [], $perPage = 15)
    {
        $builder = $this->builder();

        if (!empty($filters['search'])) {
            $builder->groupStart()
                ->like('first_name', $filters['search'])
                ->orLike('last_name', $filters['search'])
                ->orLike('email', $filters['search'])
            ->groupEnd();
        }

        if (!empty($filters['role'])) {
            $builder->where('role', $filters['role']);
        }

        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $builder->where('is_active', $filters['is_active']);
        }

        $builder->orderBy('id', 'DESC');

        return [
            'users' => $this->paginate($perPage),
            'pager' => $this->pager
        ];
    }

    // =========================
    // TOGGLE STATUS
    // =========================
    public function toggleStatus(int $userId): bool
    {
        $user = $this->find($userId);

        if (!$user) {
            return false;
        }

        return $this->update($userId, [
            'is_active' => $user['is_active'] ? 0 : 1
        ]);
    }

    // =========================
    // SET ROLE
    // =========================
    public function setRole(int $userId, string $role): bool
    {
        if (!in_array($role, ['user', 'admin'])) {
            return false;
        }

        return $this->update($userId, [
            'role' => $role
        ]);
    }
}
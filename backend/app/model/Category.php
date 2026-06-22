<?php

namespace app\model;

use think\Model;

class Category extends Model
{
    protected $name = 'categories';

    protected $convertNameToCamel = false;

    const F_id = 'id';
    const F_name = 'name';
    const F_sort = 'sort';
    const F_is_enabled = 'is_enabled';
    const F_created_at = 'created_at';
    const F_updated_at = 'updated_at';

    const ENABLED_yes = 1;
    const ENABLED_no = 0;

    protected $schema = [
        self::F_id => 'int',
        self::F_name => 'string',
        self::F_sort => 'int',
        self::F_is_enabled => 'tinyint',
        self::F_created_at => 'int',
        self::F_updated_at => 'int',
    ];

    public static function getInstance(): Category
    {
        static $instance;
        return $instance ?: $instance = new self();
    }

    public function listEnabled(): array
    {
        return $this->where(self::F_is_enabled, self::ENABLED_yes)
            ->order(self::F_sort . ' asc, ' . self::F_id . ' asc')
            ->select()
            ->toArray();
    }

    public function getById(int $id): array
    {
        if ($id <= 0) {
            return [];
        }

        $row = $this->where(self::F_id, $id)->find();
        return $row ? $row->toArray() : [];
    }

    public function getEnabledById(int $id): array
    {
        if ($id <= 0) {
            return [];
        }

        $row = $this->where([
            self::F_id => $id,
            self::F_is_enabled => self::ENABLED_yes,
        ])->find();

        return $row ? $row->toArray() : [];
    }

    public function insertNew(array $data): int
    {
        if (!$data) {
            return 0;
        }

        $now = time();
        $data[self::F_created_at] = $data[self::F_created_at] ?? $now;
        $data[self::F_updated_at] = $data[self::F_updated_at] ?? $now;

        return (int)$this->insertGetId($data);
    }

    public function updateById(int $id, array $data): bool
    {
        if ($id <= 0 || !$data) {
            return false;
        }

        $data[self::F_updated_at] = $data[self::F_updated_at] ?? time();

        return $this->where(self::F_id, $id)->save($data) !== false;
    }

    public function deleteById(int $id): bool
    {
        if ($id <= 0) {
            return false;
        }

        return $this->where(self::F_id, $id)->delete() !== false;
    }
}

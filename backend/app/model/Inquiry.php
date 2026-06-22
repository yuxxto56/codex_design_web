<?php

namespace app\model;

use think\Model;

class Inquiry extends Model
{
    protected $name = 'inquiries';

    protected $convertNameToCamel = false;

    const F_id = 'id';
    const F_name = 'name';
    const F_contact = 'contact';
    const F_message = 'message';
    const F_status = 'status';
    const F_created_at = 'created_at';
    const F_updated_at = 'updated_at';

    const STATUS_new = 1;
    const STATUS_processed = 2;
    const STATUS_closed = 3;

    protected $schema = [
        self::F_id => 'int',
        self::F_name => 'string',
        self::F_contact => 'string',
        self::F_message => 'string',
        self::F_status => 'tinyint',
        self::F_created_at => 'int',
        self::F_updated_at => 'int',
    ];

    public static function getInstance(): Inquiry
    {
        static $instance;
        return $instance ?: $instance = new self();
    }

    public function insertNew(array $data): int
    {
        if (!$data) {
            return 0;
        }

        $now = time();
        $data[self::F_status] = $data[self::F_status] ?? self::STATUS_new;
        $data[self::F_created_at] = $data[self::F_created_at] ?? $now;
        $data[self::F_updated_at] = $data[self::F_updated_at] ?? $now;

        return (int)$this->insertGetId($data);
    }
}

<?php

namespace app\model;

use think\Model;

class PhotoInteraction extends Model
{
    protected $name = 'photo_interactions';

    protected $convertNameToCamel = false;

    const F_id = 'id';
    const F_photo_id = 'photo_id';
    const F_visitor_id = 'visitor_id';
    const F_type = 'type';
    const F_created_at = 'created_at';

    const TYPE_like = 1;
    const TYPE_favorite = 2;

    protected $schema = [
        self::F_id => 'int',
        self::F_photo_id => 'int',
        self::F_visitor_id => 'string',
        self::F_type => 'tinyint',
        self::F_created_at => 'int',
    ];

    public static function getInstance(): PhotoInteraction
    {
        static $instance;
        return $instance ?: $instance = new self();
    }

    public function getByVisitorPhotoAndType(string $visitorId, int $photoId, int $type): ?PhotoInteraction
    {
        if ($visitorId === '' || $photoId <= 0 || !$this->isValidType($type)) {
            return null;
        }

        return $this->where([
            self::F_photo_id => $photoId,
            self::F_visitor_id => $visitorId,
            self::F_type => $type,
        ])->find();
    }

    public function insertNew(array $data): int
    {
        if (!$data) {
            return 0;
        }

        $data[self::F_created_at] = $data[self::F_created_at] ?? time();

        return (int)$this->insertGetId($data);
    }

    public function listByVisitorAndPhotoIds(string $visitorId, array $photoIds): array
    {
        $photoIds = array_values(array_filter(array_map('intval', $photoIds)));
        if ($visitorId === '' || !$photoIds) {
            return [];
        }

        return $this->where(self::F_visitor_id, $visitorId)
            ->whereIn(self::F_photo_id, $photoIds)
            ->select()
            ->toArray();
    }

    public function isValidType(int $type): bool
    {
        return in_array($type, [self::TYPE_like, self::TYPE_favorite], true);
    }
}

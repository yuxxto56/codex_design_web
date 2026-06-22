<?php

namespace app\model;

use think\Model;

class Photo extends Model
{
    protected $name = 'photos';

    protected $convertNameToCamel = false;

    const F_id = 'id';
    const F_category_id = 'category_id';
    const F_title = 'title';
    const F_description = 'description';
    const F_image_url = 'image_url';
    const F_location = 'location';
    const F_shot_at = 'shot_at';
    const F_camera = 'camera';
    const F_keywords = 'keywords';
    const F_like_count = 'like_count';
    const F_favorite_count = 'favorite_count';
    const F_sort = 'sort';
    const F_status = 'status';
    const F_created_at = 'created_at';
    const F_updated_at = 'updated_at';

    const STATUS_published = 1;
    const STATUS_draft = 0;

    protected $schema = [
        self::F_id => 'int',
        self::F_category_id => 'int',
        self::F_title => 'string',
        self::F_description => 'string',
        self::F_image_url => 'string',
        self::F_location => 'string',
        self::F_shot_at => 'int',
        self::F_camera => 'string',
        self::F_keywords => 'string',
        self::F_like_count => 'int',
        self::F_favorite_count => 'int',
        self::F_sort => 'int',
        self::F_status => 'tinyint',
        self::F_created_at => 'int',
        self::F_updated_at => 'int',
    ];

    public static function getInstance(): Photo
    {
        static $instance;
        return $instance ?: $instance = new self();
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function listPublished(array $params): array
    {
        $query = $this->basePublishedQuery($this->listPublishedField());

        if (($params['category_id'] ?? null) !== null) {
            $query->where('p.' . self::F_category_id, (int)$params['category_id']);
        }
        if (($params['keyword'] ?? '') !== '') {
            $keyword = (string)$params['keyword'];
            $query->where(function ($q) use ($keyword) {
                $q->whereLike('p.' . self::F_title . '|p.' . self::F_description . '|p.' . self::F_location . '|p.' . self::F_camera . '|p.' . self::F_keywords, '%' . $keyword . '%');
            });
        }

        $page = max(1, (int)($params['page'] ?? 1));
        $pageSize = max(1, (int)($params['page_size'] ?? 9));
        $total = (clone $query)->removeOption('order')->count();
        $list = $query->page($page, $pageSize)->select()->toArray();

        return [
            'list' => $list,
            'total' => $total,
            'page' => $page,
            'page_size' => $pageSize,
        ];
    }

    public function getPublishedDetailById(int $id): array
    {
        if ($id <= 0) {
            return [];
        }

        $row = $this->basePublishedQuery($this->detailPublishedField())
            ->where('p.' . self::F_id, $id)
            ->find();

        return $row ? $row->toArray() : [];
    }

    public function getPublishedById(int $id): array
    {
        if ($id <= 0) {
            return [];
        }

        $row = $this->where([
            self::F_id => $id,
            self::F_status => self::STATUS_published,
        ])->find();

        return $row ? $row->toArray() : [];
    }

    public function getById(int $id): array
    {
        if ($id <= 0) {
            return [];
        }

        $row = $this->where(self::F_id, $id)->find();
        return $row ? $row->toArray() : [];
    }

    public function getByIdForUpdate(int $id): ?Photo
    {
        if ($id <= 0) {
            return null;
        }

        return $this->where(self::F_id, $id)->lock(true)->find();
    }

    public function hasByCategoryId(int $categoryId): bool
    {
        if ($categoryId <= 0) {
            return false;
        }

        return $this->where(self::F_category_id, $categoryId)->count() > 0;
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

    private function basePublishedQuery(string $field)
    {
        return $this->alias('p')
            ->leftJoin('categories c', 'p.' . self::F_category_id . ' = c.' . Category::F_id)
            ->where('p.' . self::F_status, self::STATUS_published)
            ->field($field)
            ->order('p.' . self::F_sort . ' asc, p.' . self::F_id . ' desc');
    }

    private function listPublishedField(): string
    {
        return implode(',', [
            'p.' . self::F_id,
            'p.' . self::F_category_id,
            'p.' . self::F_title,
            'p.' . self::F_image_url,
            'p.' . self::F_like_count,
            'p.' . self::F_favorite_count,
            'p.' . self::F_sort,
            'p.' . self::F_status,
            'c.' . Category::F_name . ' as category_name',
        ]);
    }

    private function detailPublishedField(): string
    {
        return implode(',', [
            'p.' . self::F_id,
            'p.' . self::F_category_id,
            'p.' . self::F_title,
            'p.' . self::F_description,
            'p.' . self::F_image_url,
            'p.' . self::F_location,
            'p.' . self::F_shot_at,
            'p.' . self::F_camera,
            'p.' . self::F_keywords,
            'p.' . self::F_like_count,
            'p.' . self::F_favorite_count,
            'p.' . self::F_sort,
            'p.' . self::F_status,
            'p.' . self::F_created_at,
            'p.' . self::F_updated_at,
            'c.' . Category::F_name . ' as category_name',
        ]);
    }
}

<?php

namespace app\model;

use think\Model;

class News extends Model
{
    protected $name = 'news';

    protected $convertNameToCamel = false;

    const F_id = 'id';
    const F_title = 'title';
    const F_summary = 'summary';
    const F_content = 'content';
    const F_cover_url = 'cover_url';
    const F_source = 'source';
    const F_published_at = 'published_at';
    const F_sort = 'sort';
    const F_status = 'status';
    const F_created_at = 'created_at';
    const F_updated_at = 'updated_at';

    const STATUS_published = 1;
    const STATUS_draft = 0;

    protected $schema = [
        self::F_id => 'int',
        self::F_title => 'string',
        self::F_summary => 'string',
        self::F_content => 'string',
        self::F_cover_url => 'string',
        self::F_source => 'string',
        self::F_published_at => 'int',
        self::F_sort => 'int',
        self::F_status => 'tinyint',
        self::F_created_at => 'int',
        self::F_updated_at => 'int',
    ];

    public static function getInstance(): News
    {
        static $instance;
        return $instance ?: $instance = new self();
    }

    public function listPublished(array $params): array
    {
        $query = $this->where(self::F_status, self::STATUS_published)
            ->field($this->listPublishedField())
            ->order(self::F_sort . ' asc, ' . self::F_published_at . ' desc, ' . self::F_id . ' desc');

        if (($params['keyword'] ?? '') !== '') {
            $keyword = (string)$params['keyword'];
            $query->where(function ($q) use ($keyword) {
                $q->whereLike(self::F_title . '|' . self::F_summary . '|' . self::F_content . '|' . self::F_source, '%' . $keyword . '%');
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

        $row = $this->where([
            self::F_id => $id,
            self::F_status => self::STATUS_published,
        ])->field($this->detailPublishedField())->find();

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

    private function listPublishedField(): string
    {
        return implode(',', [
            self::F_id,
            self::F_title,
            self::F_summary,
            self::F_cover_url,
            self::F_source,
            self::F_published_at,
            self::F_sort,
            self::F_status,
        ]);
    }

    private function detailPublishedField(): string
    {
        return implode(',', [
            self::F_id,
            self::F_title,
            self::F_summary,
            self::F_content,
            self::F_cover_url,
            self::F_source,
            self::F_published_at,
            self::F_sort,
            self::F_status,
            self::F_created_at,
            self::F_updated_at,
        ]);
    }
}

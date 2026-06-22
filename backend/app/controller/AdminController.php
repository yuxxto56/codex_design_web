<?php

namespace app\controller;

use app\constant\ErrorCode;
use app\exception\BusinessException;
use app\logic\AdminPortfolioLogic;
use app\model\News;
use Throwable;
use think\facade\Env;
use think\facade\Request;

class AdminController extends BaseController
{
    private AdminPortfolioLogic $logic;

    public function __construct()
    {
        $this->logic = new AdminPortfolioLogic();
    }

    public function upload()
    {
        if (!$this->authorized()) {
            return $this->error(ErrorCode::ADMIN_UNAUTHORIZED);
        }

        $file = Request::file('file');
        if (!$file) {
            return $this->error(ErrorCode::UPLOAD_FILE_REQUIRED);
        }

        try {
            validate(['file' => 'fileSize:5242880|fileExt:jpg,jpeg,png,webp|fileMime:image/jpeg,image/png,image/webp'])->check(['file' => $file]);
        } catch (Throwable $e) {
            return $this->error(ErrorCode::UPLOAD_FILE_INVALID);
        }

        return $this->success($this->logic->uploadPhotoFile($file));
    }

    public function createCategory()
    {
        if (!$this->authorized()) {
            return $this->error(ErrorCode::ADMIN_UNAUTHORIZED);
        }

        return $this->runBusiness(function () {
            return $this->logic->createCategory($this->categoryPayload());
        });
    }

    public function updateCategory()
    {
        if (!$this->authorized()) {
            return $this->error(ErrorCode::ADMIN_UNAUTHORIZED);
        }

        return $this->runBusiness(function () {
            return $this->logic->updateCategory($this->requirePostInt('id', ErrorCode::CATEGORY_NOT_FOUND), $this->categoryPayload());
        });
    }

    public function deleteCategory()
    {
        if (!$this->authorized()) {
            return $this->error(ErrorCode::ADMIN_UNAUTHORIZED);
        }

        return $this->runBusiness(function () {
            return $this->logic->deleteCategory($this->requirePostInt('id', ErrorCode::CATEGORY_NOT_FOUND));
        });
    }

    public function createPhoto()
    {
        if (!$this->authorized()) {
            return $this->error(ErrorCode::ADMIN_UNAUTHORIZED);
        }

        return $this->runBusiness(function () {
            return $this->logic->createPhoto($this->photoPayload());
        });
    }

    public function updatePhoto()
    {
        if (!$this->authorized()) {
            return $this->error(ErrorCode::ADMIN_UNAUTHORIZED);
        }

        return $this->runBusiness(function () {
            return $this->logic->updatePhoto($this->requirePostInt('id', ErrorCode::PHOTO_NOT_FOUND), $this->photoPayload());
        });
    }

    public function deletePhoto()
    {
        if (!$this->authorized()) {
            return $this->error(ErrorCode::ADMIN_UNAUTHORIZED);
        }

        return $this->runBusiness(function () {
            return $this->logic->deletePhoto($this->requirePostInt('id', ErrorCode::PHOTO_NOT_FOUND));
        });
    }

    public function createNews()
    {
        if (!$this->authorized()) {
            return $this->error(ErrorCode::ADMIN_UNAUTHORIZED);
        }

        return $this->runBusiness(function () {
            return $this->logic->createNews($this->newsPayload());
        });
    }

    public function updateNews()
    {
        if (!$this->authorized()) {
            return $this->error(ErrorCode::ADMIN_UNAUTHORIZED);
        }

        return $this->runBusiness(function () {
            return $this->logic->updateNews($this->requirePostInt('id', ErrorCode::NEWS_NOT_FOUND), $this->newsPayload());
        });
    }

    public function deleteNews()
    {
        if (!$this->authorized()) {
            return $this->error(ErrorCode::ADMIN_UNAUTHORIZED);
        }

        return $this->runBusiness(function () {
            return $this->logic->deleteNews($this->requirePostInt('id', ErrorCode::NEWS_NOT_FOUND));
        });
    }

    private function authorized(): bool
    {
        $token = Env::get('admin.token', 'change-me');
        return Request::header('X-Admin-Token') === $token;
    }

    private function categoryPayload(): array
    {
        return [
            'name' => $this->requirePostString('name', ErrorCode::CATEGORY_NAME_REQUIRED),
            'sort' => $this->optionalPostInt('sort', 100),
            'is_enabled' => $this->optionalPostInt('is_enabled', 1),
        ];
    }

    private function photoPayload(): array
    {
        return [
            'category_id' => $this->requirePostInt('category_id', ErrorCode::PHOTO_CATEGORY_REQUIRED),
            'title' => $this->requirePostString('title', ErrorCode::PHOTO_TITLE_REQUIRED),
            'description' => $this->postString('description'),
            'image_url' => $this->requirePostString('image_url', ErrorCode::PHOTO_IMAGE_REQUIRED),
            'location' => $this->postString('location'),
            'shot_at' => $this->normalizeTimestamp($this->postString('shot_at', '0')),
            'camera' => $this->postString('camera'),
            'keywords' => $this->postString('keywords'),
            'sort' => $this->optionalPostInt('sort', 100),
            'status' => $this->optionalPostInt('status', 1),
            'updated_at' => time(),
        ];
    }

    private function newsPayload(): array
    {
        return [
            News::F_title => $this->requirePostString('title', ErrorCode::NEWS_TITLE_REQUIRED),
            News::F_summary => $this->postString('summary'),
            News::F_content => $this->requirePostString('content', ErrorCode::NEWS_CONTENT_REQUIRED),
            News::F_cover_url => $this->postString('cover_url'),
            News::F_source => $this->postString('source', '留白影像'),
            News::F_published_at => $this->normalizeTimestamp($this->postString('published_at', '0')),
            News::F_sort => $this->optionalPostInt('sort', 100),
            News::F_status => $this->optionalPostInt('status', News::STATUS_published),
            News::F_updated_at => time(),
        ];
    }

    private function normalizeTimestamp($value): int
    {
        if ($value === null || $value === '') {
            return 0;
        }
        if (is_numeric($value)) {
            return max(0, (int)$value);
        }

        $timestamp = strtotime((string)$value);
        return $timestamp === false ? 0 : $timestamp;
    }
}

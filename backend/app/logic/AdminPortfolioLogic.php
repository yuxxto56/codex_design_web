<?php

namespace app\logic;

use app\constant\ErrorCode;
use app\exception\BusinessException;
use app\model\Category;
use app\model\News;
use app\model\Photo;
use think\facade\Filesystem;

class AdminPortfolioLogic
{
    public function uploadPhotoFile($file): array
    {
        $saveName = Filesystem::disk('public')->putFile('uploads', $file);
        return ['url' => '/storage/' . str_replace('\\', '/', $saveName)];
    }

    public function createCategory(array $payload): array
    {
        $id = Category::getInstance()->insertNew($payload);
        return ['id' => $id];
    }

    public function updateCategory(int $id, array $payload): bool
    {
        $categoryModel = Category::getInstance();
        if (!$categoryModel->getById($id)) {
            throw new BusinessException(ErrorCode::CATEGORY_NOT_FOUND);
        }

        return $categoryModel->updateById($id, $payload);
    }

    public function deleteCategory(int $id): bool
    {
        $categoryModel = Category::getInstance();
        if (!$categoryModel->getById($id)) {
            throw new BusinessException(ErrorCode::CATEGORY_NOT_FOUND);
        }
        if (Photo::getInstance()->hasByCategoryId($id)) {
            throw new BusinessException(ErrorCode::CATEGORY_HAS_PHOTOS);
        }

        return $categoryModel->deleteById($id);
    }

    public function createPhoto(array $payload): array
    {
        if (!Category::getInstance()->getEnabledById((int)($payload[Photo::F_category_id] ?? 0))) {
            throw new BusinessException(ErrorCode::CATEGORY_DISABLED);
        }

        $id = Photo::getInstance()->insertNew($payload);
        return ['id' => $id];
    }

    public function updatePhoto(int $id, array $payload): bool
    {
        $photoModel = Photo::getInstance();
        if (!$photoModel->getById($id)) {
            throw new BusinessException(ErrorCode::PHOTO_NOT_FOUND);
        }
        if (!Category::getInstance()->getEnabledById((int)($payload[Photo::F_category_id] ?? 0))) {
            throw new BusinessException(ErrorCode::CATEGORY_DISABLED);
        }

        return $photoModel->updateById($id, $payload);
    }

    public function deletePhoto(int $id): bool
    {
        $photoModel = Photo::getInstance();
        if (!$photoModel->getById($id)) {
            throw new BusinessException(ErrorCode::PHOTO_NOT_FOUND);
        }

        return $photoModel->deleteById($id);
    }

    public function createNews(array $payload): array
    {
        $id = News::getInstance()->insertNew($payload);
        return ['id' => $id];
    }

    public function updateNews(int $id, array $payload): bool
    {
        $newsModel = News::getInstance();
        if (!$newsModel->getById($id)) {
            throw new BusinessException(ErrorCode::NEWS_NOT_FOUND);
        }

        return $newsModel->updateById($id, $payload);
    }

    public function deleteNews(int $id): bool
    {
        $newsModel = News::getInstance();
        if (!$newsModel->getById($id)) {
            throw new BusinessException(ErrorCode::NEWS_NOT_FOUND);
        }

        return $newsModel->deleteById($id);
    }
}

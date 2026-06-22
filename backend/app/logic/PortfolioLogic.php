<?php

namespace app\logic;

use app\constant\ErrorCode;
use app\exception\BusinessException;
use app\model\Category;
use app\model\Inquiry;
use app\model\News;
use app\model\Photo;
use app\model\PhotoInteraction;
use app\service\InteractionCounter;
use think\facade\Db;

class PortfolioLogic
{
    public function listCategories(): array
    {
        return Category::getInstance()->listEnabled();
    }

    public function normalizePhotoListParams(array $input): array
    {
        $categoryId = $input['category_id'] ?? null;

        return [
            'page' => max(1, (int)($input['page'] ?? 1)),
            'page_size' => min(30, max(1, (int)($input['page_size'] ?? 9))),
            'category_id' => ($categoryId === null || $categoryId === '') ? null : (int)$categoryId,
            'keyword' => trim((string)($input['keyword'] ?? '')),
            'visitor_id' => trim((string)($input['visitor_id'] ?? '')),
        ];
    }

    public function listPhotos(array $input): array
    {
        $params = $this->normalizePhotoListParams($input);
        if ($params['category_id'] !== null && !Category::getInstance()->getEnabledById($params['category_id'])) {
            return [
                'list' => [],
                'total' => 0,
                'page' => $params['page'],
                'page_size' => $params['page_size'],
            ];
        }

        $result = Photo::getInstance()->listPublished($params);

        return [
            'list' => $this->attachInteractionState($result['list'], $params['visitor_id']),
            'total' => $result['total'],
            'page' => $result['page'],
            'page_size' => $result['page_size'],
        ];
    }

    public function normalizeNewsListParams(array $input): array
    {
        return [
            'page' => max(1, (int)($input['page'] ?? 1)),
            'page_size' => min(30, max(1, (int)($input['page_size'] ?? 9))),
            'keyword' => trim((string)($input['keyword'] ?? '')),
        ];
    }

    public function listNews(array $input): array
    {
        return News::getInstance()->listPublished($this->normalizeNewsListParams($input));
    }

    public function getNewsDetail(int $id): array
    {
        if ($id <= 0) {
            throw new BusinessException(ErrorCode::NEWS_NOT_FOUND);
        }

        $news = News::getInstance()->getPublishedDetailById($id);
        if (!$news) {
            throw new BusinessException(ErrorCode::NEWS_NOT_FOUND);
        }

        return $news;
    }

    public function getPhoto(int $id, string $visitorId = ''): array
    {
        if ($id <= 0) {
            throw new BusinessException(ErrorCode::PHOTO_NOT_FOUND);
        }

        $photo = Photo::getInstance()->getPublishedDetailById($id);
        if (!$photo) {
            throw new BusinessException(ErrorCode::PHOTO_NOT_FOUND);
        }

        return $this->attachInteractionState([$photo], trim($visitorId))[0];
    }

    public function toggleInteraction(int $photoId, string $type, string $visitorId): array
    {
        $visitorId = trim($visitorId);
        if ($visitorId === '') {
            throw new BusinessException(ErrorCode::VISITOR_ID_REQUIRED);
        }
        if ($photoId <= 0) {
            throw new BusinessException(ErrorCode::PHOTO_NOT_FOUND);
        }

        $typeCode = $this->interactionTypeCode($type);
        if (!PhotoInteraction::getInstance()->isValidType($typeCode)) {
            throw new BusinessException(ErrorCode::INTERACTION_TYPE_INVALID);
        }

        if (!Photo::getInstance()->getPublishedById($photoId)) {
            throw new BusinessException(ErrorCode::PHOTO_NOT_FOUND);
        }

        $counterField = $typeCode === PhotoInteraction::TYPE_like ? Photo::F_like_count : Photo::F_favorite_count;
        $result = null;

        Db::transaction(function () use ($photoId, $typeCode, $visitorId, $counterField, &$result) {
            $interactionModel = PhotoInteraction::getInstance();
            $photoModel = Photo::getInstance();
            $interaction = $interactionModel->getByVisitorPhotoAndType($visitorId, $photoId, $typeCode);
            $photo = $photoModel->getByIdForUpdate($photoId);
            if (!$photo) {
                throw new BusinessException(ErrorCode::PHOTO_NOT_FOUND);
            }

            $counter = new InteractionCounter();
            $result = $counter->toggle([
                'count' => (int)$photo[$counterField],
                'exists' => (bool)$interaction,
            ]);

            if ($interaction) {
                $interaction->delete();
            } else {
                $interactionModel->insertNew([
                    PhotoInteraction::F_photo_id => $photoId,
                    PhotoInteraction::F_visitor_id => $visitorId,
                    PhotoInteraction::F_type => $typeCode,
                    PhotoInteraction::F_created_at => time(),
                ]);
            }

            $photo[$counterField] = $result['count'];
            $photo->save();
        });

        if (!$result) {
            throw new BusinessException(ErrorCode::PHOTO_NOT_FOUND);
        }

        return $result;
    }

    public function interactionTypeCode(string $type): int
    {
        return $type === 'favorite' ? PhotoInteraction::TYPE_favorite : PhotoInteraction::TYPE_like;
    }

    public function createInquiry(array $payload): array
    {
        $name = trim((string)($payload['name'] ?? ''));
        $contact = trim((string)($payload['contact'] ?? ''));
        $message = trim((string)($payload['message'] ?? ''));
        if ($name === '' || $contact === '' || $message === '') {
            throw new BusinessException(ErrorCode::INQUIRY_REQUIRED);
        }

        $id = Inquiry::getInstance()->insertNew([
            Inquiry::F_name => $name,
            Inquiry::F_contact => $contact,
            Inquiry::F_message => $message,
            Inquiry::F_status => Inquiry::STATUS_new,
            Inquiry::F_created_at => time(),
            Inquiry::F_updated_at => time(),
        ]);

        return ['id' => $id];
    }

    public function attachInteractionState(array $photos, string $visitorId): array
    {
        if ($visitorId === '' || empty($photos)) {
            return array_map(function ($photo) {
                $photo['is_liked'] = false;
                $photo['is_favorited'] = false;
                return $photo;
            }, $photos);
        }

        $ids = array_column($photos, Photo::F_id);
        $interactions = PhotoInteraction::getInstance()->listByVisitorAndPhotoIds($visitorId, $ids);
        $map = [];
        foreach ($interactions as $item) {
            $typeName = (int)$item[PhotoInteraction::F_type] === PhotoInteraction::TYPE_favorite ? 'favorite' : 'like';
            $map[$item[PhotoInteraction::F_photo_id]][$typeName] = true;
        }

        return array_map(function ($photo) use ($map) {
            $photo['is_liked'] = !empty($map[$photo[Photo::F_id]]['like']);
            $photo['is_favorited'] = !empty($map[$photo[Photo::F_id]]['favorite']);
            return $photo;
        }, $photos);
    }
}

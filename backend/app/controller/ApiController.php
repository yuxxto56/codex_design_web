<?php

namespace app\controller;

use app\constant\ErrorCode;
use app\logic\PortfolioLogic;

class ApiController extends BaseController
{
    private PortfolioLogic $logic;

    public function __construct()
    {
        $this->logic = new PortfolioLogic();
    }

    public function categories()
    {
        return $this->success($this->logic->listCategories());
    }

    public function photos()
    {
        return $this->success($this->logic->listPhotos([
            'category_id' => $this->getString('category_id'),
            'keyword' => $this->getString('keyword'),
            'page' => $this->getInt('page', 1),
            'page_size' => $this->getInt('page_size', 9),
            'visitor_id' => $this->getString('visitor_id'),
        ]));
    }

    public function photo()
    {
        return $this->runBusiness(function () {
            return $this->logic->getPhoto($this->requireGetInt('id', ErrorCode::PHOTO_NOT_FOUND), $this->getString('visitor_id'));
        });
    }

    public function news()
    {
        return $this->success($this->logic->listNews([
            'keyword' => $this->getString('keyword'),
            'page' => $this->getInt('page', 1),
            'page_size' => $this->getInt('page_size', 9),
        ]));
    }

    public function newsDetail()
    {
        return $this->runBusiness(function () {
            return $this->logic->getNewsDetail($this->requireGetInt('id', ErrorCode::NEWS_NOT_FOUND));
        });
    }

    public function like()
    {
        return $this->toggleInteraction('like');
    }

    public function favorite()
    {
        return $this->toggleInteraction('favorite');
    }

    public function inquiry()
    {
        return $this->runBusiness(function () {
            return $this->logic->createInquiry([
                'name' => $this->requirePostString('name', ErrorCode::INQUIRY_REQUIRED),
                'contact' => $this->requirePostString('contact', ErrorCode::INQUIRY_REQUIRED),
                'message' => $this->requirePostString('message', ErrorCode::INQUIRY_REQUIRED),
            ]);
        });
    }

    private function toggleInteraction(string $type)
    {
        return $this->runBusiness(function () use ($type) {
            return $this->logic->toggleInteraction(
                $this->requirePostInt('photo_id', ErrorCode::PHOTO_NOT_FOUND),
                $type,
                $this->requirePostString('visitor_id', ErrorCode::VISITOR_ID_REQUIRED)
            );
        });
    }
}

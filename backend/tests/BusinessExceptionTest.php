<?php

namespace tests;

use app\constant\ErrorCode;
use app\exception\BusinessException;
use app\logic\PortfolioLogic;
use PHPUnit\Framework\TestCase;

class BusinessExceptionTest extends TestCase
{
    public function testErrorCodeCanResolveMessageByCode(): void
    {
        $this->assertSame('作品不存在', ErrorCode::msg(ErrorCode::PHOTO_NOT_FOUND));
    }

    public function testErrorCodeReturnsDefaultMessageForUnknownCode(): void
    {
        $this->assertSame('业务处理失败', ErrorCode::msg(999999));
    }

    public function testBusinessExceptionUsesMessageFromErrorCode(): void
    {
        $exception = new BusinessException(ErrorCode::VISITOR_ID_REQUIRED);

        $this->assertSame(ErrorCode::VISITOR_ID_REQUIRED, $exception->getCode());
        $this->assertSame('visitor_id 不能为空', $exception->getMessage());
    }

    public function testGetPhotoThrowsWhenPhotoIdIsInvalid(): void
    {
        $this->expectException(BusinessException::class);
        $this->expectExceptionCode(ErrorCode::PHOTO_NOT_FOUND);

        (new PortfolioLogic())->getPhoto(0);
    }

    public function testToggleInteractionThrowsWhenVisitorIdIsMissing(): void
    {
        $this->expectException(BusinessException::class);
        $this->expectExceptionCode(ErrorCode::VISITOR_ID_REQUIRED);

        (new PortfolioLogic())->toggleInteraction(1, 'like', '');
    }

    public function testCreateInquiryThrowsWhenRequiredPayloadIsMissing(): void
    {
        $this->expectException(BusinessException::class);
        $this->expectExceptionCode(ErrorCode::INQUIRY_REQUIRED);

        (new PortfolioLogic())->createInquiry([
            'name' => '',
            'contact' => 'contact',
            'message' => 'message',
        ]);
    }
}

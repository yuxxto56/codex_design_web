<?php

namespace app\constant;

class ErrorCode
{
    const ADMIN_UNAUTHORIZED = 40101;

    const PHOTO_NOT_FOUND = 40401;
    const CATEGORY_NOT_FOUND = 40402;
    const NEWS_NOT_FOUND = 40403;

    const CATEGORY_HAS_PHOTOS = 40901;

    const VISITOR_ID_REQUIRED = 42201;
    const CATEGORY_DISABLED = 42202;
    const INQUIRY_REQUIRED = 42203;
    const INTERACTION_TYPE_INVALID = 42204;
    const UPLOAD_FILE_REQUIRED = 42205;
    const CATEGORY_NAME_REQUIRED = 42206;
    const PHOTO_TITLE_REQUIRED = 42207;
    const PHOTO_IMAGE_REQUIRED = 42208;
    const PHOTO_CATEGORY_REQUIRED = 42209;
    const NEWS_TITLE_REQUIRED = 42210;
    const NEWS_CONTENT_REQUIRED = 42211;

    const UPLOAD_FILE_INVALID = 43001;

    const MAP = [
        self::ADMIN_UNAUTHORIZED => '未授权',
        self::PHOTO_NOT_FOUND => '作品不存在',
        self::CATEGORY_NOT_FOUND => '分类不存在',
        self::NEWS_NOT_FOUND => '资讯不存在',
        self::CATEGORY_HAS_PHOTOS => '分类仍有关联作品',
        self::VISITOR_ID_REQUIRED => 'visitor_id 不能为空',
        self::CATEGORY_DISABLED => '分类不存在或未启用',
        self::INQUIRY_REQUIRED => '咨询内容不能为空',
        self::INTERACTION_TYPE_INVALID => '互动类型不正确',
        self::UPLOAD_FILE_REQUIRED => '请上传文件',
        self::CATEGORY_NAME_REQUIRED => '分类名称不能为空',
        self::PHOTO_TITLE_REQUIRED => '作品标题不能为空',
        self::PHOTO_IMAGE_REQUIRED => '图片地址不能为空',
        self::PHOTO_CATEGORY_REQUIRED => '分类不能为空',
        self::NEWS_TITLE_REQUIRED => '资讯标题不能为空',
        self::NEWS_CONTENT_REQUIRED => '资讯内容不能为空',
        self::UPLOAD_FILE_INVALID => '上传文件不合法',
    ];

    public static function msg(int $code): string
    {
        return self::MAP[$code] ?? '业务处理失败';
    }
}

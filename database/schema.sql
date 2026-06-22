CREATE DATABASE IF NOT EXISTS photo_portfolio DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE photo_portfolio;

CREATE TABLE categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT '分类ID',
  name VARCHAR(80) NOT NULL COMMENT '分类名称',
  sort INT NOT NULL DEFAULT 100 COMMENT '排序值，数值越小越靠前',
  is_enabled TINYINT(1) NOT NULL DEFAULT 1 COMMENT '启用状态：1启用，0禁用',
  created_at INT(10) NOT NULL DEFAULT 0 COMMENT '创建时间，Unix秒级时间戳，默认0',
  updated_at INT(10) NOT NULL DEFAULT 0 COMMENT '更新时间，Unix秒级时间戳，默认0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='摄影作品分类表';

CREATE TABLE photos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT '作品ID',
  category_id INT UNSIGNED NOT NULL COMMENT '分类ID，关联categories.id',
  title VARCHAR(160) NOT NULL COMMENT '作品标题',
  description TEXT COMMENT '作品描述',
  image_url VARCHAR(500) NOT NULL COMMENT '作品图片访问地址',
  location VARCHAR(160) DEFAULT '' COMMENT '拍摄地点',
  shot_at INT(10) NOT NULL DEFAULT 0 COMMENT '拍摄时间，Unix秒级时间戳，默认0',
  camera VARCHAR(160) DEFAULT '' COMMENT '拍摄器材',
  keywords VARCHAR(500) DEFAULT '' COMMENT '搜索关键词，空格分隔',
  like_count INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '点赞数量',
  favorite_count INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '收藏数量',
  sort INT NOT NULL DEFAULT 100 COMMENT '排序值，数值越小越靠前',
  status TINYINT(1) NOT NULL DEFAULT 1 COMMENT '发布状态：1发布，0下架',
  created_at INT(10) NOT NULL DEFAULT 0 COMMENT '创建时间，Unix秒级时间戳，默认0',
  updated_at INT(10) NOT NULL DEFAULT 0 COMMENT '更新时间，Unix秒级时间戳，默认0',
  INDEX idx_category_status (category_id, status),
  INDEX idx_photo_title (title),
  INDEX idx_photo_location (location),
  CONSTRAINT fk_photos_category FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='摄影作品表';

CREATE TABLE photo_interactions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT '互动记录ID',
  photo_id INT UNSIGNED NOT NULL COMMENT '作品ID，关联photos.id',
  visitor_id VARCHAR(120) NOT NULL COMMENT '游客本地标识',
  type TINYINT(1) NOT NULL DEFAULT 1 COMMENT '互动类型：1点赞，2收藏',
  created_at INT(10) NOT NULL DEFAULT 0 COMMENT '创建时间，Unix秒级时间戳，默认0',
  UNIQUE KEY uniq_interaction (photo_id, visitor_id, type),
  INDEX idx_visitor (visitor_id),
  CONSTRAINT fk_interactions_photo FOREIGN KEY (photo_id) REFERENCES photos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='游客作品互动表';

CREATE TABLE inquiries (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT '咨询ID',
  name VARCHAR(80) NOT NULL COMMENT '咨询人姓名',
  contact VARCHAR(160) NOT NULL COMMENT '联系方式',
  message TEXT NOT NULL COMMENT '咨询内容',
  status TINYINT(1) NOT NULL DEFAULT 1 COMMENT '处理状态：1新咨询，2已处理，3已关闭',
  created_at INT(10) NOT NULL DEFAULT 0 COMMENT '创建时间，Unix秒级时间戳，默认0',
  updated_at INT(10) NOT NULL DEFAULT 0 COMMENT '更新时间，Unix秒级时间戳，默认0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='合作咨询表';

CREATE TABLE news (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT '资讯ID',
  title VARCHAR(180) NOT NULL COMMENT '资讯标题',
  summary VARCHAR(500) DEFAULT '' COMMENT '资讯摘要，用于列表页简短展示',
  content TEXT NOT NULL COMMENT '资讯正文内容',
  cover_url VARCHAR(500) DEFAULT '' COMMENT '资讯封面图片访问地址',
  source VARCHAR(120) DEFAULT '' COMMENT '资讯来源或发布主体',
  published_at INT(10) NOT NULL DEFAULT 0 COMMENT '发布时间，Unix秒级时间戳，默认0',
  sort INT NOT NULL DEFAULT 100 COMMENT '排序值，数值越小越靠前',
  status TINYINT(1) NOT NULL DEFAULT 1 COMMENT '发布状态：1发布，0草稿',
  created_at INT(10) NOT NULL DEFAULT 0 COMMENT '创建时间，Unix秒级时间戳，默认0',
  updated_at INT(10) NOT NULL DEFAULT 0 COMMENT '更新时间，Unix秒级时间戳，默认0',
  INDEX idx_news_status_sort (status, sort),
  INDEX idx_news_published_at (published_at),
  INDEX idx_news_title (title)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='新闻资讯表';

CREATE TABLE settings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT '配置ID',
  `key` VARCHAR(100) NOT NULL UNIQUE COMMENT '配置键名',
  `value` TEXT COMMENT '配置值',
  created_at INT(10) NOT NULL DEFAULT 0 COMMENT '创建时间，Unix秒级时间戳，默认0',
  updated_at INT(10) NOT NULL DEFAULT 0 COMMENT '更新时间，Unix秒级时间戳，默认0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='站点配置表';

INSERT INTO categories (id, name, sort, is_enabled, created_at, updated_at) VALUES
  (1, '城市', 10, 1, 0, 0),
  (2, '人像', 20, 1, 0, 0),
  (3, '自然', 30, 1, 0, 0),
  (4, '空间', 40, 1, 0, 0);

INSERT INTO photos (category_id, title, description, image_url, location, shot_at, camera, keywords, like_count, favorite_count, sort, status, created_at, updated_at) VALUES
  (1, '雨后街角', '玻璃幕墙与湿润路面互相反射，城市在低声呼吸。', 'https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=1200&q=85', '上海', 1744905600, 'Leica Q2', '城市 夜色 街道 反射', 12, 5, 10, 1, 0, 0),
  (2, '窗边肖像', '自然光从左侧进入，人物的沉默成为画面中心。', 'https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?auto=format&fit=crop&w=1200&q=85', '杭州', 1746201600, 'Sony A7R V', '人像 自然光 窗边', 18, 9, 20, 1, 0, 0),
  (3, '远山晨雾', '雾气在山脊间缓慢移动，光线只保留必要的层次。', 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=85', '川西', 1749657600, 'Nikon Z8', '自然 山 雾 光', 24, 13, 30, 1, 0, 0),
  (4, '白色展厅', '空间用阴影划分区域，安静地展示材料与比例。', 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1200&q=85', '北京', 1743091200, 'Canon R5', '空间 建筑 展厅 白色', 9, 6, 40, 1, 0, 0),
  (1, '清晨天桥', '第一班车经过桥下，栏杆线条把街区切成冷静的几何。', 'https://images.unsplash.com/photo-1518005020951-eccb494ad742?auto=format&fit=crop&w=1200&q=85', '广州', 1743523200, 'Fujifilm X-T5', '城市 天桥 清晨 几何', 16, 7, 50, 1, 0, 0),
  (2, '侧光练习', '柔和侧光落在面部轮廓上，留下克制而清晰的情绪。', 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=1200&q=85', '成都', 1743782400, 'Canon R6 Mark II', '人像 侧光 情绪 肖像', 21, 11, 60, 1, 0, 0),
  (3, '海岸低云', '潮水退去后，低云把海面和天空压成同一种灰。', 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=85', '舟山', 1744041600, 'Sony A7C II', '自然 海岸 云 海面', 14, 8, 70, 1, 0, 0),
  (4, '木质书房', '木纹、书脊和下午光共同形成温暖的静物秩序。', 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1200&q=85', '苏州', 1744300800, 'Leica SL2', '空间 室内 木质 书房', 10, 4, 80, 1, 0, 0),
  (1, '雨夜橱窗', '霓虹被雨水打散，行人只留下短暂的剪影。', 'https://images.unsplash.com/photo-1493246507139-91e8fad9978e?auto=format&fit=crop&w=1200&q=85', '重庆', 1744560000, 'Ricoh GR III', '城市 雨夜 橱窗 霓虹', 27, 12, 90, 1, 0, 0),
  (2, '午后黑白', '去掉颜色后，眼神和手势成为叙事的主要线索。', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=1200&q=85', '南京', 1744819200, 'Nikon Zf', '人像 黑白 午后 纪实', 19, 10, 100, 1, 0, 0),
  (3, '林间细雨', '雨落在树叶之间，整个画面保持轻微的潮湿感。', 'https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1200&q=85', '莫干山', 1745078400, 'Fujifilm GFX 50S II', '自然 森林 雨 绿色', 23, 15, 110, 1, 0, 0),
  (4, '灰调楼梯', '楼梯扶手在墙面上投下细线，空间显得更安静。', 'https://images.unsplash.com/photo-1518005020951-eccb494ad742?auto=format&fit=crop&w=1200&q=85', '深圳', 1745337600, 'Canon R5', '空间 楼梯 建筑 灰调', 11, 7, 120, 1, 0, 0),
  (1, '旧城立面', '褪色墙面和新生植物并置，记录时间在城市里的缝隙。', 'https://images.unsplash.com/photo-1480714378408-67cf0d13bc1f?auto=format&fit=crop&w=1200&q=85', '厦门', 1745596800, 'Sony A7R IV', '城市 旧城 立面 植物', 17, 6, 130, 1, 0, 0),
  (2, '低声对话', '人物之间的距离很近，画面却保留足够的留白。', 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=1200&q=85', '武汉', 1745856000, 'Leica M11', '人像 对话 留白 情绪', 22, 14, 140, 1, 0, 0),
  (3, '雪线之上', '白色覆盖了大部分细节，只剩山体边缘保留重量。', 'https://images.unsplash.com/photo-1454496522488-7a8e488e8606?auto=format&fit=crop&w=1200&q=85', '阿坝', 1746115200, 'Nikon Z8', '自然 雪山 白色 山脉', 31, 18, 150, 1, 0, 0),
  (4, '清水混凝土', '粗粝表面与柔和天光相遇，让建筑显出轻盈的一面。', 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1200&q=85', '上海', 1746374400, 'Hasselblad X2D', '空间 建筑 混凝土 天光', 13, 9, 160, 1, 0, 0);

INSERT INTO news (title, summary, content, cover_url, source, published_at, sort, status, created_at, updated_at) VALUES
  ('春季城市影像计划启动', '留白影像将围绕城市街区、清晨光线与建筑立面展开新一季拍摄。', '本季城市影像计划关注生活尺度里的城市秩序。我们会记录街角、立面、天桥、橱窗和雨后路面，让空间本身成为叙事的一部分。', 'https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=1400&q=85', '留白影像', 1743091200, 10, 1, 0, 0),
  ('自然光人像拍摄开放预约', '以窗边、侧光和低饱和背景为主的人像拍摄服务开放预约。', '自然光人像拍摄强调人物状态和环境之间的关系。我们会减少过度摆拍，让表情、姿态和光线自然发生。', 'https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?auto=format&fit=crop&w=1400&q=85', '留白影像', 1743350400, 20, 1, 0, 0),
  ('山野系列完成第一阶段整理', '自然与旅行系列完成第一阶段选片，重点呈现雾、雪线与林间细雨。', '山野系列不是风景明信片，而是关于缓慢观看。我们保留低对比、潮湿空气和远处层次，让画面有更长的停留时间。', 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1400&q=85', '留白影像', 1743609600, 30, 1, 0, 0),
  ('空间摄影样片库更新', '新增展厅、书房、楼梯和清水混凝土空间样片。', '空间摄影会在比例、材质和自然光之间寻找秩序。样片库更新后，客户可以更直观看到不同空间类型的影像表达。', 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1400&q=85', '留白影像', 1743868800, 40, 1, 0, 0),
  ('合作拍摄流程说明更新', '从需求沟通、风格确认到交付周期，合作流程说明已更新。', '为了让拍摄前期更清晰，我们整理了合作流程。每个项目都会先确认用途、视觉参考、拍摄地点和交付格式，再进入排期。', 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1400&q=85', '留白影像', 1744128000, 50, 1, 0, 0),
  ('黑白纪实小辑上线', '午后黑白、人群边缘和低声对话构成新的纪实小辑。', '黑白并不是简单去色，而是压缩信息之后重新分配注意力。新的纪实小辑保留了人物之间安静的距离。', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=1400&q=85', '留白影像', 1744387200, 60, 1, 0, 0),
  ('雨夜城市专题筹备中', '围绕雨夜橱窗、霓虹反射和街道剪影的新专题进入筹备。', '雨夜城市专题会使用更克制的色彩和更长的等待。我们希望在不喧闹的画面里，保留城市夜晚的呼吸。', 'https://images.unsplash.com/photo-1493246507139-91e8fad9978e?auto=format&fit=crop&w=1400&q=85', '留白影像', 1744646400, 70, 1, 0, 0),
  ('品牌空间拍摄案例发布', '近期完成一组品牌展厅和办公空间拍摄，案例已开放浏览。', '本次品牌空间拍摄关注材质、陈列和动线，尽量减少装饰化表达，让空间逻辑本身被看见。', 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1400&q=85', '留白影像', 1744905600, 80, 1, 0, 0),
  ('夏季外景档期提醒', '夏季外景拍摄建议提前两周沟通档期和天气备选方案。', '夏季外景受光照、天气和场地影响较大。建议提前确认拍摄时间段，并准备雨天或室内备选方案。', 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1400&q=85', '留白影像', 1745164800, 90, 1, 0, 0),
  ('影像后期交付规范调整', '交付文件将更明确区分精修图、预览图和社交媒体版本。', '新的交付规范会提供更清晰的命名和尺寸说明，方便客户用于网站、印刷和社交媒体发布。', 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1400&q=85', '留白影像', 1745424000, 100, 1, 0, 0),
  ('个人作品集拍摄建议', '为个人创作者准备的作品集拍摄建议已整理完成。', '个人作品集拍摄更需要明确气质和用途。我们建议先确认职业方向、使用场景和个人偏好的视觉边界。', 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=1400&q=85', '留白影像', 1745683200, 110, 1, 0, 0),
  ('长期影像合作开放咨询', '适合品牌、空间与个人创作者的长期影像合作开放咨询。', '长期影像合作会围绕季度内容、视觉一致性和素材沉淀展开。我们更关注稳定、耐看的表达，而不是一次性的视觉热闹。', 'https://images.unsplash.com/photo-1480714378408-67cf0d13bc1f?auto=format&fit=crop&w=1400&q=85', '留白影像', 1745942400, 120, 1, 0, 0);

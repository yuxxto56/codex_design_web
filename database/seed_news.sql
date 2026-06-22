USE photo_portfolio;

CREATE TABLE IF NOT EXISTS news (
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

INSERT INTO news (id, title, summary, content, cover_url, source, published_at, sort, status, created_at, updated_at) VALUES
  (1, '春季城市影像计划启动', '留白影像将围绕城市街区、清晨光线与建筑立面展开新一季拍摄。', '本季城市影像计划关注生活尺度里的城市秩序。我们会记录街角、立面、天桥、橱窗和雨后路面，让空间本身成为叙事的一部分。', 'https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=1400&q=85', '留白影像', 1743091200, 10, 1, 0, 0),
  (2, '自然光人像拍摄开放预约', '以窗边、侧光和低饱和背景为主的人像拍摄服务开放预约。', '自然光人像拍摄强调人物状态和环境之间的关系。我们会减少过度摆拍，让表情、姿态和光线自然发生。', 'https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?auto=format&fit=crop&w=1400&q=85', '留白影像', 1743350400, 20, 1, 0, 0),
  (3, '山野系列完成第一阶段整理', '自然与旅行系列完成第一阶段选片，重点呈现雾、雪线与林间细雨。', '山野系列不是风景明信片，而是关于缓慢观看。我们保留低对比、潮湿空气和远处层次，让画面有更长的停留时间。', 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1400&q=85', '留白影像', 1743609600, 30, 1, 0, 0),
  (4, '空间摄影样片库更新', '新增展厅、书房、楼梯和清水混凝土空间样片。', '空间摄影会在比例、材质和自然光之间寻找秩序。样片库更新后，客户可以更直观看到不同空间类型的影像表达。', 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1400&q=85', '留白影像', 1743868800, 40, 1, 0, 0),
  (5, '合作拍摄流程说明更新', '从需求沟通、风格确认到交付周期，合作流程说明已更新。', '为了让拍摄前期更清晰，我们整理了合作流程。每个项目都会先确认用途、视觉参考、拍摄地点和交付格式，再进入排期。', 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1400&q=85', '留白影像', 1744128000, 50, 1, 0, 0),
  (6, '黑白纪实小辑上线', '午后黑白、人群边缘和低声对话构成新的纪实小辑。', '黑白并不是简单去色，而是压缩信息之后重新分配注意力。新的纪实小辑保留了人物之间安静的距离。', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=1400&q=85', '留白影像', 1744387200, 60, 1, 0, 0),
  (7, '雨夜城市专题筹备中', '围绕雨夜橱窗、霓虹反射和街道剪影的新专题进入筹备。', '雨夜城市专题会使用更克制的色彩和更长的等待。我们希望在不喧闹的画面里，保留城市夜晚的呼吸。', 'https://images.unsplash.com/photo-1493246507139-91e8fad9978e?auto=format&fit=crop&w=1400&q=85', '留白影像', 1744646400, 70, 1, 0, 0),
  (8, '品牌空间拍摄案例发布', '近期完成一组品牌展厅和办公空间拍摄，案例已开放浏览。', '本次品牌空间拍摄关注材质、陈列和动线，尽量减少装饰化表达，让空间逻辑本身被看见。', 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1400&q=85', '留白影像', 1744905600, 80, 1, 0, 0),
  (9, '夏季外景档期提醒', '夏季外景拍摄建议提前两周沟通档期和天气备选方案。', '夏季外景受光照、天气和场地影响较大。建议提前确认拍摄时间段，并准备雨天或室内备选方案。', 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1400&q=85', '留白影像', 1745164800, 90, 1, 0, 0),
  (10, '影像后期交付规范调整', '交付文件将更明确区分精修图、预览图和社交媒体版本。', '新的交付规范会提供更清晰的命名和尺寸说明，方便客户用于网站、印刷和社交媒体发布。', 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1400&q=85', '留白影像', 1745424000, 100, 1, 0, 0),
  (11, '个人作品集拍摄建议', '为个人创作者准备的作品集拍摄建议已整理完成。', '个人作品集拍摄更需要明确气质和用途。我们建议先确认职业方向、使用场景和个人偏好的视觉边界。', 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=1400&q=85', '留白影像', 1745683200, 110, 1, 0, 0),
  (12, '长期影像合作开放咨询', '适合品牌、空间与个人创作者的长期影像合作开放咨询。', '长期影像合作会围绕季度内容、视觉一致性和素材沉淀展开。我们更关注稳定、耐看的表达，而不是一次性的视觉热闹。', 'https://images.unsplash.com/photo-1480714378408-67cf0d13bc1f?auto=format&fit=crop&w=1400&q=85', '留白影像', 1745942400, 120, 1, 0, 0)
ON DUPLICATE KEY UPDATE id = id;

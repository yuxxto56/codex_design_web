USE photo_portfolio;

INSERT INTO photos (id, category_id, title, description, image_url, location, shot_at, camera, keywords, like_count, favorite_count, sort, status, created_at, updated_at) VALUES
  (5, 1, '清晨天桥', '第一班车经过桥下，栏杆线条把街区切成冷静的几何。', 'https://images.unsplash.com/photo-1518005020951-eccb494ad742?auto=format&fit=crop&w=1200&q=85', '广州', 1743523200, 'Fujifilm X-T5', '城市 天桥 清晨 几何', 16, 7, 50, 1, 0, 0),
  (6, 2, '侧光练习', '柔和侧光落在面部轮廓上，留下克制而清晰的情绪。', 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=1200&q=85', '成都', 1743782400, 'Canon R6 Mark II', '人像 侧光 情绪 肖像', 21, 11, 60, 1, 0, 0),
  (7, 3, '海岸低云', '潮水退去后，低云把海面和天空压成同一种灰。', 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=85', '舟山', 1744041600, 'Sony A7C II', '自然 海岸 云 海面', 14, 8, 70, 1, 0, 0),
  (8, 4, '木质书房', '木纹、书脊和下午光共同形成温暖的静物秩序。', 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1200&q=85', '苏州', 1744300800, 'Leica SL2', '空间 室内 木质 书房', 10, 4, 80, 1, 0, 0),
  (9, 1, '雨夜橱窗', '霓虹被雨水打散，行人只留下短暂的剪影。', 'https://images.unsplash.com/photo-1493246507139-91e8fad9978e?auto=format&fit=crop&w=1200&q=85', '重庆', 1744560000, 'Ricoh GR III', '城市 雨夜 橱窗 霓虹', 27, 12, 90, 1, 0, 0),
  (10, 2, '午后黑白', '去掉颜色后，眼神和手势成为叙事的主要线索。', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=1200&q=85', '南京', 1744819200, 'Nikon Zf', '人像 黑白 午后 纪实', 19, 10, 100, 1, 0, 0),
  (11, 3, '林间细雨', '雨落在树叶之间，整个画面保持轻微的潮湿感。', 'https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1200&q=85', '莫干山', 1745078400, 'Fujifilm GFX 50S II', '自然 森林 雨 绿色', 23, 15, 110, 1, 0, 0),
  (12, 4, '灰调楼梯', '楼梯扶手在墙面上投下细线，空间显得更安静。', 'https://images.unsplash.com/photo-1518005020951-eccb494ad742?auto=format&fit=crop&w=1200&q=85', '深圳', 1745337600, 'Canon R5', '空间 楼梯 建筑 灰调', 11, 7, 120, 1, 0, 0),
  (13, 1, '旧城立面', '褪色墙面和新生植物并置，记录时间在城市里的缝隙。', 'https://images.unsplash.com/photo-1480714378408-67cf0d13bc1f?auto=format&fit=crop&w=1200&q=85', '厦门', 1745596800, 'Sony A7R IV', '城市 旧城 立面 植物', 17, 6, 130, 1, 0, 0),
  (14, 2, '低声对话', '人物之间的距离很近，画面却保留足够的留白。', 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=1200&q=85', '武汉', 1745856000, 'Leica M11', '人像 对话 留白 情绪', 22, 14, 140, 1, 0, 0),
  (15, 3, '雪线之上', '白色覆盖了大部分细节，只剩山体边缘保留重量。', 'https://images.unsplash.com/photo-1454496522488-7a8e488e8606?auto=format&fit=crop&w=1200&q=85', '阿坝', 1746115200, 'Nikon Z8', '自然 雪山 白色 山脉', 31, 18, 150, 1, 0, 0),
  (16, 4, '清水混凝土', '粗粝表面与柔和天光相遇，让建筑显出轻盈的一面。', 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1200&q=85', '上海', 1746374400, 'Hasselblad X2D', '空间 建筑 混凝土 天光', 13, 9, 160, 1, 0, 0)
ON DUPLICATE KEY UPDATE id = id;

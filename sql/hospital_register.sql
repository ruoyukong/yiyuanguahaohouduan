CREATE DATABASE IF NOT EXISTS `hospital_register` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `hospital_register`;

-- 医院表
CREATE TABLE `hospital` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '医院ID',
  `name` varchar(100) NOT NULL COMMENT '医院名称',
  `level` varchar(20) NOT NULL COMMENT '医院等级（三甲/二甲等）',
  `address` varchar(255) NOT NULL COMMENT '医院地址',
  `logo` varchar(255) DEFAULT '' COMMENT '医院Logo图片URL',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='医院列表';

-- 科室表
CREATE TABLE `department` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '科室ID',
  `hospital_id` int(11) NOT NULL COMMENT '关联医院ID',
  `name` varchar(50) NOT NULL COMMENT '科室名称',
  `intro` varchar(255) DEFAULT '' COMMENT '科室简介',
  PRIMARY KEY (`id`),
  KEY `idx_hospital` (`hospital_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='科室列表';

-- 医生表
CREATE TABLE `doctor` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '医生ID',
  `dept_id` int(11) NOT NULL COMMENT '关联科室ID',
  `name` varchar(50) NOT NULL COMMENT '医生姓名',
  `title` varchar(50) DEFAULT '' COMMENT '医生职称（主任医师/主治医师等）',
  `avatar` varchar(255) DEFAULT '' COMMENT '医生头像URL',
  `good_at` varchar(255) DEFAULT '' COMMENT '擅长领域',
  PRIMARY KEY (`id`),
  KEY `idx_dept` (`dept_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='医生列表';

-- 号源排班表
CREATE TABLE `schedule` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '排班ID',
  `doctor_id` int(11) NOT NULL COMMENT '关联医生ID',
  `date` date NOT NULL COMMENT '排班日期',
  `time_slot` varchar(20) NOT NULL COMMENT '时间段（上午/下午/晚上）',
  `total` int(11) NOT NULL DEFAULT 20 COMMENT '总号源数',
  `used` int(11) NOT NULL DEFAULT 0 COMMENT '已预约数',
  PRIMARY KEY (`id`),
  KEY `idx_doctor_date` (`doctor_id`,`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='号源排班';

-- 预约订单表
CREATE TABLE `register_order` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '订单ID',
  `user_openid` varchar(100) NOT NULL COMMENT '用户微信openid',
  `schedule_id` int(11) NOT NULL COMMENT '关联排班ID',
  `patient_name` varchar(50) NOT NULL COMMENT '就诊人姓名',
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '订单状态（0-待支付，1-已支付，2-已取消）',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  PRIMARY KEY (`id`),
  KEY `idx_openid` (`user_openid`),
  KEY `idx_schedule` (`schedule_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='预约订单表';

-- 插入测试数据
INSERT INTO `hospital` (`name`, `level`, `address`, `logo`) VALUES 
('XX市第一人民医院', '三甲', 'XX市XX区XX路100号', 'https://example.com/logo1.png'),
('XX市中医院', '三甲', 'XX市XX区XX路200号', 'https://example.com/logo2.png');

INSERT INTO `department` (`hospital_id`, `name`, `intro`) VALUES 
(1, '内科', '负责常见内科疾病诊疗'),
(1, '外科', '负责外科手术及相关疾病'),
(2, '中医科', '传统中医诊疗及调理');

INSERT INTO `doctor` (`dept_id`, `name`, `title`, `avatar`, `good_at`) VALUES 
(1, '张三', '主任医师', 'https://example.com/avatar1.png', '擅长高血压、糖尿病诊疗'),
(1, '李四', '主治医师', 'https://example.com/avatar2.png', '擅长心血管疾病诊疗'),
(3, '王五', '副主任医师', 'https://example.com/avatar3.png', '擅长中医针灸、调理');

INSERT INTO `schedule` (`doctor_id`, `date`, `time_slot`, `total`) VALUES 
(1, CURDATE(), '上午', 20),
(1, CURDATE(), '下午', 15),
(3, CURDATE(), '上午', 10),
(3, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '下午', 8);

COMMIT;
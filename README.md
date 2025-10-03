# WeRace - 赛车社交平台

一个基于PHP和MySQL的赛车爱好者社交平台，提供车队管理、赛事参与、社区交流等功能。

## 🚀 项目特色

- **车队管理**: 创建和管理赛车队伍
- **赛事系统**: 参与各类赛车比赛
- **社交功能**: 发布动态、互动交流
- **个人中心**: 管理个人信息和爱车
- **现代UI**: 采用Noto Serif SC字体，提供优雅的阅读体验

## 📁 项目结构

```
WeRace/
├── php/                    # 主要应用代码
│   ├── *.php              # 各功能页面和逻辑
│   ├── scss/              # 样式文件 (已优化路径)
│   ├── image/             # 图片资源
│   ├── icon/              # 图标资源
│   ├── video/             # 视频资源
│   └── jquery-3.5.1/     # JavaScript库
├── sql/                   # 数据库文件
│   └── werace.sql         # 数据库建表脚本
├── .idea/                 # IDE配置文件
└── 软件工程实践报告.*      # 项目文档
```

## 🛠️ 环境要求

- **PHP**: 7.4+ (推荐 8.0+)
- **MySQL**: 5.7+ 或 MariaDB 10.2+
- **Web服务器**: Apache/Nginx 或 PHP内置服务器

## 📦 快速开始

### 1. 克隆项目
```bash
git clone <repository-url>
cd WeRace
```

### 2. 数据库配置
```bash
# 导入数据库
mysql -u your_username -p < sql/werace.sql

# 修改数据库连接配置
# 编辑 php/conn.php 文件，更新数据库连接参数
```

### 3. 启动开发服务器
```bash
# 使用PHP内置服务器
php -S localhost:8000 -t php

# 访问应用
# 打开浏览器访问: http://localhost:8000
```

### 4. 主要页面
- **首页**: `home.php`
- **用户登录**: `logIn.php`
- **用户注册**: `signUp.php`
- **个人中心**: `account.php`
- **我的爱车**: `mycar.php`
- **车队管理**: `myteam.php`
- **赛事中心**: `races.php`
- **社区交流**: `socialCommunity.php`

## 🎨 最近更新

### v2025.10 - 字体和路径优化
- ✨ 统一更新所有页面字体为 `Noto Serif SC`，提升阅读体验
- 🔧 优化CSS文件路径结构，解决资源加载问题
- 📁 重新组织静态资源目录结构
- 🎯 改进开发服务器配置

## 📖 功能模块

### 用户系统
- 用户注册/登录
- 个人信息管理
- 头像上传

### 车辆管理
- 添加/编辑爱车信息
- 车辆图片展示
- 车辆参数管理

### 车队功能
- 创建车队
- 加入/退出车队
- 车队成员管理

### 赛事系统
- 查看赛事信息
- 报名参赛
- 赛事结果查看

### 社交功能
- 发布动态
- 点赞评论
- 用户互动

## 🔧 开发说明

### 数据库配置
编辑 `php/conn.php` 文件，修改以下参数：
```php
$servername = "localhost";
$username = "your_username";
$password = "your_password";
$dbname = "werace";
```

### 样式开发
- SCSS源文件位于 `php/scss/`
- 编译后的CSS文件同目录
- 使用Sass进行样式开发

### 字体配置
项目已统一使用 Google Fonts 的 `Noto Serif SC` 字体：
```html
<link href="https://fonts.googleapis.com/css2?family=Noto+Serif+SC:wght@200..900&display=swap" rel="stylesheet">
```

## 📚 文档

详细的功能实现和系统设计请参考：
- 📄 `软件工程2204_课程实践报告_徐友友_黄奕锐.pdf`
- 📄 `软件工程2204_课程实践报告_徐友友_黄奕锐.docx`


## 📄 许可证

本项目仅用于学习和研究目的。

---

**开发团队**: 徐友友, 黄奕锐  
**最后更新**: 2025年10月  
**项目状态**: 积极维护中
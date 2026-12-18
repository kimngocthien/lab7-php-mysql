# LAB 7 - WEBSITE QUẢN LÝ CÔNG VIỆC NHÓM

## 1. Giới thiệu
Website quản lý công việc nhóm được xây dựng bằng PHP và MySQL.
Hệ thống hỗ trợ quản lý thành viên, phân công công việc và theo dõi tiến độ.

## 2. Chức năng chính
- Thêm, sửa, xóa thành viên.
- Thêm, sửa, xóa công việc.
- Phân công công việc cho thành viên.
- Quản lý trạng thái công việc:
  + Chưa làm
  + Đang làm
  + Hoàn thành
- Hiển thị công việc quá hạn.
- Lọc công việc theo trạng thái.

## 3. Công nghệ sử dụng
- PHP
- MySQL
- HTML
- CSS
- PDO
- Apache
- Git và GitHub
- Ubuntu Server

## 4. Cấu trúc thư mục
\`\`\`
lab7/
├── config/
│   ├── config.example.php
│   └── config.local.php
├── database/
│   └── schema.sql
├── deploy/
│   └── team-project.conf
├── public/
│   ├── index.php
│   └── assets/
│       └── style.css
├── src/
│   └── bootstrap.php
├── .gitignore
└── README.md
\`\`\`

## 5. Cài đặt cơ sở dữ liệu
Import file database/schema.sql vào MySQL để tạo database team_project và các bảng members, tasks.

## 6. Cấu hình kết nối
Sao chép config/config.example.php thành config/config.local.php và cập nhật thông tin kết nối MySQL phù hợp với máy chủ.

Không đưa file config.local.php lên GitHub vì file chứa mật khẩu cơ sở dữ liệu.

## 7. Chạy dự án
Đặt thư mục dự án trong thư mục web của Apache.

Truy cập:
http://localhost/lab7/public/

## 8. Phiên bản
Version 1.0.0

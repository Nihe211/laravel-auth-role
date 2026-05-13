# 👥 Hệ thống Quản lý Nhân sự (Employee Management System)

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white) ![Bootstrap](https://img.shields.io/badge/Bootstrap_5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white) ![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)

Một ứng dụng web quản lý tài khoản nhân sự chú trọng vào hệ thống Xác thực (Authentication), Phân quyền (Authorization) và Trải nghiệm người dùng (UX). Dự án được phát triển theo mô hình MVC sử dụng **Laravel** kết hợp giao diện **Bootstrap 5** theo phong cách Glassmorphism hiện đại.


👤 **Sinh viên thực hiện:** Nguyễn Thanh Hiển - K2022 - Khoa Hệ thống Thông tin (UIT)

---

## ✨ Tính năng nổi bật

Dự án tập trung xử lý luồng phân quyền và bảo mật tài khoản người dùng:

* **🔐 Phân quyền Role-based Access Control (RBAC):** 
    * Chuyển hướng luồng người dùng thông minh: Admin vào thẳng trang Quản trị, Nhân viên vào trang Hồ sơ cá nhân.
* **👨‍💼 Khu vực Quản trị viên (Admin):**
    * Quản lý vòng đời tài khoản nhân viên (CRUD: Create, Read, Update, Delete).
    * **Bảo mật thao tác:** Xây dựng cơ chế chặn gắt gao (Backend Gate & Form Request) ngăn chặn việc Admin vô tình hoặc cố ý tự giáng quyền (demote) của chính mình hay các Admin khác.
* **👤 Khu vực Nhân viên (Employee):**
    * Xem và chỉnh sửa thông tin cá nhân.
    * Giới hạn quyền hạn: Chỉ Admin mới được phép đổi địa chỉ Email (định danh), nhân viên chỉ được đổi Tên và Mật khẩu.
    * Tự động đăng xuất (force logout) và yêu cầu đăng nhập lại khi người dùng đổi mật khẩu thành công.
* **🎨 Giao diện & UX Hiện đại:**
    * Áp dụng phong cách **Glassmorphism** (kính mờ) với dải màu Gradient "Sky" tương phản cao.
    * Hệ thống thông báo (Alert) tự động mờ dần và đóng lại sau 3 giây không gây cản trở tầm nhìn, sử dụng Vanilla JavaScript kết hợp Bootstrap.
* **🛠️ Tính năng đang hoàn thiện:** 
    * Khôi phục mật khẩu (Reset Password) qua Email. 

---

## 💻 Công nghệ sử dụng

* **Backend:** PHP 8.x, Laravel Framework (Routing, Middleware, Gate, Blade Template).
* **Frontend:** HTML5, CSS3, Bootstrap 5 (CDN), JS thuần (DOM Manipulation).
* **Database:** MySQL.
* **Architecture:** MVC (Model - View - Controller).

---

## 🚀 Hướng dẫn cài đặt tại Local

Nếu bạn muốn chạy thử dự án này trên máy tính cá nhân, hãy làm theo các bước sau:

**1. Clone dự án về máy:**
```bash
git clone https://github.com/Nihe211/laravel-auth-role.git
cd ten-repo-cua-ban
```
**2. Cài đặt các thư viện PHP:**

```bash
composer install
```
**3. Cấu hình môi trường (Database):**

Copy file .env.example thành file .env:

```bash
cp .env.example .env
Mở file .env lên và điền thông tin Database ở máy bạn (ví dụ dùng XAMPP):

Đoạn mã
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=employee_db
DB_USERNAME=root
DB_PASSWORD=
```
**4. Khởi tạo Key bảo mật và Tạo bảng Database:**

```bash
php artisan key:generate
php artisan migrate
```
**5. Chạy server Laravel:**

```bash
php artisan serve
Truy cập vào http://127.0.0.1:8000 trên trình duyệt để sử dụng hệ thống.
```
---
## 📂 Cấu trúc dự án (Core)
Những file xử lý logic cốt lõi của dự án nằm tại:

* **Controllers:**

    * app/Http/Controllers/AuthController.php (Xử lý Đăng nhập, Đăng ký, Đăng xuất và điều hướng Role).
    
    * app/Http/Controllers/UserController.php (Quản lý CRUD tài khoản cho Admin).
    
    * app/Http/Controllers/ProfileController.php (Xử lý cập nhật thông tin cá nhân cho Nhân viên).

* **Middleware/Providers:** app/Providers/AppServiceProvider.php (Định nghĩa Gate phân quyền).

* **Views:** Nằm trong resources/views/ được chia gọn gàng thành các module admin, auth, profile và layouts (chứa CSS tổng và script giao diện).

---

## 📬 Liên hệ và Kết nối

Tôi là **Nguyễn Thanh Hiển**, một lập trình viên tập trung vào phát triển Web (Full-stack) với niềm đam mê xây dựng các hệ thống tối ưu và trải nghiệm người dùng mượt mà. Dự án này là một phần trong hành trình phát triển kỹ năng và xây dựng Portfolio cá nhân của tôi.

* **Vị trí mong muốn:** Full-stack Web Developer / Backend Developer (Laravel)
* **Kỹ năng chính:** PHP (Laravel), JavaScript, MySQL, Docker.
* **Email:** [thanhhien211@example.com](mailto:thanhhien211@example.com)
* **GitHub:** [github.com/thanh-hien211](https://github.com/thanh-hien211)
---
*© 2026 Nguyễn Thanh Hiển.*

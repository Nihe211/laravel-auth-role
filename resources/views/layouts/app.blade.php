<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ Thống Quản Lý</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="/">Trang Chủ</a>

            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <!-- Kiểm tra nếu người dùng CHƯA đăng nhập -->
                    @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Đăng nhập</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Đăng ký</a>
                    </li>
                    @endguest

                    <!-- Kiểm tra nếu người dùng ĐÃ đăng nhập -->
                    @auth
                    <!-- Nếu là Admin thì hiện menu Quản lý -->
                    @if(auth()->user()->role === 'admin')
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('users.index') }}">Quản lý Nhân sự</a>
                    </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('profile.edit', auth()->user()->id) }}">
                            Chào, {{ auth()->user()->name }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link">Đăng xuất</button>
                        </form>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Hiển thị thông báo (nếu có) -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show auto-close-alert shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show auto-close-alert shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <!-- Nội dung của các trang con sẽ được nhúng vào đây -->
        @yield('content')
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Nhúng JS của Bootstrap (Bạn đã có sẵn dòng này) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- THÊM ĐOẠN SCRIPT NÀY VÀO TRƯỚC THẺ </body> -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Cài đặt thời gian tự tắt là 3000 mili-giây (3 giây)
            setTimeout(function() {
                // Tìm tất cả các thông báo có class 'auto-close-alert'
                let alertElements = document.querySelectorAll('.auto-close-alert');

                alertElements.forEach(function(alertNode) {
                    // Dùng API của Bootstrap để đóng mượt mà (có hiệu ứng fade mờ dần)
                    let alert = new bootstrap.Alert(alertNode);
                    alert.close();
                });
            }, 3000); // Bạn có thể đổi số 3000 thành 5000 nếu muốn để 5 giây
        });
    </script>
</body>

</html>
</body>

</html>
@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-8 text-center">

        <h1 class="display-4 fw-bold mb-4">Xin chào! 👋</h1>
        <p class="lead text-muted mb-5">Chào mừng bạn đến với hệ thống của chúng tôi.</p>

        <!-- Nếu chưa đăng nhập sẽ hiện 2 nút này -->
        @guest
        <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-4 me-2">Đăng nhập</a>
        <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg px-4">Đăng ký</a>
        @endguest

        <!-- Nếu đã đăng nhập sẽ hiện thông báo này -->
        @auth
        <div class="alert alert-success d-inline-block">
            Bạn đang đăng nhập với tư cách: <strong>{{ auth()->user()->name }}</strong>
        </div>
        <br>
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('users.index') }}" class="btn btn-success mt-3">Vào trang Quản lý</a>
        @else
        <a href="{{ route('dashboard') }}" class="btn btn-primary mt-3">Vào trang làm việc</a>
        @endif
        @endauth

    </div>
</div>
@endsection
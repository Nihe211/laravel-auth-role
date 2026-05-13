@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Đăng nhập hệ thống</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <!-- Token bảo mật bắt buộc của Laravel -->

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                            name="email" value="{{ old('email') }}" required>
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Mật khẩu</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>
                    <!-- THÊM ĐOẠN NÀY -->
                    <div class="mt-3 d-flex justify-content-between text-muted small">
                        <a href="#" class="text-decoration-none">Quên mật khẩu?</a>
                        <span>Chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký</a></span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
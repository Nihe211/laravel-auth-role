@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white text-center py-3">
                <h5 class="mb-0">Thông Tin Cá Nhân</h5>
            </div>
            <div class="card-body text-center pt-4 pb-4">
                <!-- Avatar giả lập -->
                <div class="mb-3">
                    <span class="display-1">👤</span>
                </div>

                <h3 class="fw-bold">{{ auth()->user()->name }}</h3>
                <p class="text-muted mb-2">Email: {{ auth()->user()->email }}</p>
                <p class="mb-4">
                    Vai trò: <span class="badge bg-secondary">Nhân viên</span>
                </p>

                <!-- Các nút hành động -->
                <div class="d-flex justify-content-center gap-3">
                    <!-- Nút Chỉnh sửa -->
                    <a href="{{ route('profile.edit', auth()->user()->id) }}" class="btn btn-warning px-4">
                        Chỉnh sửa thông tin
                    </a>

                    <!-- Nút Đăng xuất -->
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger px-4">Đăng xuất</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
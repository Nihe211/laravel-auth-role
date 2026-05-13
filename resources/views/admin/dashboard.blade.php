@extends('layouts.app')

@section('content')
<div class="row mt-4">
    <div class="col-md-12 mb-4">
        <h2 class="fw-bold">Tổng quan Quản trị (Admin Dashboard)</h2>
        <p class="text-muted">Xin chào sếp <strong>{{ auth()->user()->name }}</strong>! Chúc sếp một ngày làm việc hiệu
            quả.</p>
    </div>
</div>

<div class="row">
    <!-- Card Quản lý Nhân sự -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 border-start border-primary border-4 h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="fs-1 text-primary me-3">👥</div>
                    <h5 class="card-title fw-bold mb-0">Quản lý Nhân sự</h5>
                </div>
                <p class="card-text text-muted small">
                    Thêm mới, chỉnh sửa thông tin, phân quyền và xóa tài khoản của nhân viên trong hệ thống.
                </p>
                <a href="{{ route('users.index') }}" class="btn btn-primary mt-2">
                    Đi tới danh sách &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Card Thống kê nhanh (Giao diện mẫu) -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 border-start border-success border-4 h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="fs-1 text-success me-3">📊</div>
                    <h5 class="card-title fw-bold mb-0">Thống kê hệ thống</h5>
                </div>
                <p class="card-text text-muted small">
                    Tổng số lượng tài khoản đang hoạt động:
                    <span class="badge bg-success fs-6">{{ \App\Models\User::count() }} tài khoản</span>
                </p>
                <button class="btn btn-outline-success mt-2" disabled>
                    Tính năng đang cập nhật
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
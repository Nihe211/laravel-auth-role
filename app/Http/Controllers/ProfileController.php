<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use App\Models\User;

class ProfileController extends Controller
{
    //
    public function edit($id)
    {
        // 1. Tìm user theo ID
        $user = User::findOrFail($id);

        // 2. Kiểm tra quyền (Gate) xem có được phép sửa không
        Gate::authorize('edit-profile', $user->id);

        // 3. Trả về view kèm data
        return view('profile.edit', compact('user'));
    }
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Kiểm tra quyền (Gate)
        Gate::authorize('edit-profile', $user->id);

        // 1. Các rule mặc định ai cũng phải có
        $rules = [
            'name' => 'required|string|max:255',
            'password' => 'nullable|string|min:6|confirmed',
        ];



        $request->validate($rules);

        // Cập nhật tên
        $user->name = $request->name;



        // 3. Xử lý đổi mật khẩu và cắm cờ (flag) nhận biết
        $isPasswordChanged = false;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
            $isPasswordChanged = true; // Đánh dấu là đã đổi mật khẩu
        }

        $user->save();

        // 4. Nếu có đổi mật khẩu -> Ép đăng xuất và bắt đăng nhập lại
        if ($isPasswordChanged) {
            \Illuminate\Support\Facades\Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // Trả về trang đăng nhập kèm thông báo
            return redirect()->route('login')->with('success', 'Đổi mật khẩu thành công. Vui lòng đăng nhập lại với mật khẩu mới!');
        }

        // Nếu chỉ đổi tên/email bình thường -> Trả về trang cũ
        return redirect()->route('dashboard')->with('success', 'Cập nhật thông tin thành công!');
    }
}

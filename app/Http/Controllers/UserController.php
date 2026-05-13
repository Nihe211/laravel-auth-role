<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $users = User::paginate(10);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,employee',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('users.index')->with('success', 'Người dùng đã được tạo thành công');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $user = User::findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        // --- BƯỚC CHẶN NGHIÊM NGẶT ---
        // Nếu user bị sửa đang là admin MÀ request gửi lên cố tình chứa role khác 'admin'
        if ($user->role === 'admin' && $request->has('role') && $request->role !== 'admin') {
            // Trả về kèm theo lỗi để hiển thị dưới ô input
            return back()->withErrors(['role' => 'Hành động trái phép: Không thể giáng cấp Quản trị viên!'])->withInput();

            // Hoặc nếu bạn muốn chặn gắt hơn (văng ra màn hình lỗi 403 luôn):
            // abort(403, 'Hành động trái phép: Không thể giáng cấp Quản trị viên!');
        }

        // 1. Khởi tạo mảng rules cố định cho name, email, password
        $rules = [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id) // Bỏ qua email của user đang sửa
            ],
            'password' => 'nullable|string|min:6|confirmed',
        ];

        // 2. CHỈ validate trường role nếu người bị sửa KHÔNG PHẢI là admin
        if ($user->role !== 'admin') {
            $rules['role'] = 'required|in:admin,employee';
        }

        $request->validate($rules);

        $user->name = $request->name;
        $user->email = $request->email;

        // 3. Cập nhật role (Lúc này đã hoàn toàn an toàn do đã có bước chặn ở trên)
        if ($user->role !== 'admin' && $request->has('role')) {
            $user->role = $request->role;
        }

        // Nếu có nhập password mới thì cập nhật
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'Cập nhật thông tin thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $user = User::findOrFail($id);

        // Nâng cao: Chặn Admin tự xóa chính tài khoản của mình đang đăng nhập
        if (Auth::id() === $user->id) {
            return back()->with('error', 'Bạn không thể tự xóa tài khoản của chính mình!');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Đã xóa người dùng thành công!');
    }
}

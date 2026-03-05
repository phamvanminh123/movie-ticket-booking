@extends('admin.layout')
@section('title', 'Quản lý Người dùng')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-people me-2"></i>Danh Sách Thành Viên</h5>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Tên</th>
                    <th>Email</th>
                    <th>Vai Trò</th>
                    <th>Ngày Gia Nhập</th>
                    <th>Hành Động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $user->name ?? 'Khách hàng ẩn danh' }}</div>
                        <small class="text-muted">ID: #{{ $user->id }}</small>
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <form action="{{ route('admin.users.updateRole', $user->id) }}" method="POST">
                            @csrf
                            <select name="role" onchange="this.form.submit()" class="form-select form-select-sm {{ $user->role == 'admin' ? 'text-danger fw-bold' : '' }}">
                                <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>Khách hàng (User)</option>
                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Quản trị (Admin)</option>
                            </select>
                        </form>
                    </td>
                    <td>{{ $user->created_at ? $user->created_at->format('d/m/Y') : 'Không xác định' }}</td>
                    <td>
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Sếp có chắc muốn XÓA vĩnh viễn người dùng này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
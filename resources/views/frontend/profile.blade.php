@extends('frontend.layout')
@section('title', 'Tài Khoản Của Tôi')

@section('content')
<div class="container mb-5">
    <h2 class="fw-bold text-white mb-4"><span class="text-primary">|</span> TÀI KHOẢN CỦA TÔI</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card bg-dark border-secondary p-4 h-100">
                <h5 class="text-white fw-bold border-bottom border-secondary pb-3 mb-4">Thông tin cá nhân</h5>
                <form action="{{ route('user.profile.update') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-secondary fw-bold">Họ và Tên</label>
                        <input type="text" name="name" class="form-control bg-light" value="{{ Auth::user()->name }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-secondary fw-bold">Email (Không thể thay đổi)</label>
                        <input type="email" class="form-control bg-secondary text-white" value="{{ Auth::user()->email }}" disabled>
                    </div>
                    <button type="submit" class="btn btn-primary fw-bold px-4">LƯU THÔNG TIN</button>
                </form>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card bg-dark border-secondary p-4 h-100">
                <h5 class="text-white fw-bold border-bottom border-secondary pb-3 mb-4">Đổi mật khẩu</h5>
                <form action="{{ route('user.password.update') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-secondary fw-bold">Mật khẩu hiện tại</label>
                        <input type="password" name="current_password" class="form-control bg-light" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary fw-bold">Mật khẩu mới</label>
                        <input type="password" name="new_password" class="form-control bg-light" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-secondary fw-bold">Nhập lại mật khẩu mới</label>
                        <input type="password" name="new_password_confirmation" class="form-control bg-light" required>
                    </div>
                    <button type="submit" class="btn btn-danger fw-bold px-4">ĐỔI MẬT KHẨU</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
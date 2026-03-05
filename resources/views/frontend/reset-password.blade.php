@extends('frontend.layout')
@section('title', 'Đặt Lại Mật Khẩu')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card bg-dark border-secondary p-4 mt-5">
            <h4 class="text-white fw-bold mb-4 text-center">ĐẶT LẠI MẬT KHẨU</h4>
            @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
            @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
            
            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="mb-3">
                    <label class="form-label text-secondary">Email</label>
                    <input type="email" name="email" class="form-control bg-light" value="{{ $email }}" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary">Mật khẩu mới</label>
                    <input type="password" name="password" class="form-control bg-light" required>
                </div>
                <div class="mb-4">
                    <label class="form-label text-secondary">Nhập lại mật khẩu mới</label>
                    <input type="password" name="password_confirmation" class="form-control bg-light" required>
                </div>
                <button type="submit" class="btn btn-danger w-100 fw-bold">XÁC NHẬN ĐỔI MẬT KHẨU</button>
            </form>
        </div>
    </div>
</div>
@endsection
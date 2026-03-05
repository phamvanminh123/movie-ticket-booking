@extends('frontend.layout')
@section('title', 'Hỗ trợ khách hàng')

@section('content')
<div class="row justify-content-center my-5">
    <div class="col-md-7">
        <h2 class="fw-bold text-white mb-4 text-center"><span class="text-primary">|</span> TRUNG TÂM HỖ TRỢ</h2>
        
        <div class="card bg-dark border-secondary p-4 shadow">
            @if(session('success'))
                <div class="alert alert-success py-3 fw-bold"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
            @endif

            <p class="text-secondary mb-4 text-center">Bạn đang gặp vấn đề? Hãy để lại thông tin, chúng tôi sẽ hỗ trợ bạn ngay lập tức!</p>

            <form action="{{ route('contact.submit') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Họ và tên</label>
                        <input type="text" name="name" class="form-control bg-light" required value="{{ Auth::check() ? Auth::user()->name : '' }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Email liên hệ</label>
                        <input type="email" name="email" class="form-control bg-light" required value="{{ Auth::check() ? Auth::user()->email : '' }}">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Chủ đề cần hỗ trợ</label>
                    <select name="subject" class="form-select bg-light" required>
                        <option value="">-- Chọn chủ đề --</option>
                        <option value="Lỗi đặt vé">Lỗi đặt vé, thanh toán</option>
                        <option value="Tài khoản">Vấn đề tài khoản (Quên mật khẩu, đổi tên...)</option>
                        <option value="Góp ý">Góp ý, khiếu nại dịch vụ</option>
                        <option value="Khác">Các vấn đề khác</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="form-label text-secondary small fw-bold">Nội dung chi tiết</label>
                    <textarea name="message" class="form-control bg-light" rows="5" placeholder="Vui lòng mô tả chi tiết vấn đề của bạn..." required></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 fw-bold py-2 fs-5"><i class="bi bi-send-fill me-2"></i>GỬI YÊU CẦU HỖ TRỢ</button>
            </form>
        </div>
    </div>
</div>
@endsection
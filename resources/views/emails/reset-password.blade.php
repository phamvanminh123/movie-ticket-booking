<div style="font-family: Arial, sans-serif; background-color: #f4f7f6; padding: 20px;">
    <div style="max-width: 500px; margin: 0 auto; background: #fff; border-radius: 10px; padding: 20px; text-align: center;">
        <h2 style="color: #3b82f6;">CINE TICKET</h2>
        <p>Bạn đã yêu cầu đặt lại mật khẩu cho tài khoản liên kết với email này.</p>
        <p>Vui lòng click vào nút bên dưới để tiến hành đổi mật khẩu mới:</p>
        
        <a href="{{ route('password.reset', $token) }}?email={{ urlencode($email) }}" 
           style="display: inline-block; padding: 12px 25px; margin: 20px 0; background-color: #dc3545; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;">
            ĐẶT LẠI MẬT KHẨU
        </a>
        
        <p style="color: #888; font-size: 13px;">Nếu bạn không yêu cầu đổi mật khẩu, vui lòng bỏ qua email này.</p>
    </div>
</div>
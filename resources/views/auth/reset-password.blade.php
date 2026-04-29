<x-guest-layout>
    <div style="width:100%; max-width:420px; position:relative; z-index:10;">

        <div style="text-align:center; margin-bottom:32px;">
            <div
                style="width:40px; height:40px; border-radius:12px; background:linear-gradient(135deg,#7c6dfa,#e879f9); display:flex; align-items:center; justify-content:center; font-size:14px; font-weight:800; color:#fff; margin:0 auto 8px;">
                AI</div>
            <p style="font-size:18px; font-weight:700; color:#f0f0f5;">Reset Password</p>
            <p style="color:#6b6b80; font-size:13px; margin-top:4px;">Enter your new password below.</p>
        </div>

        <div style="background:#0f0f14; border:1px solid rgba(255,255,255,0.07); border-radius:20px; padding:36px;">
            <form method="POST" action="{{ route('password.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div style="margin-bottom:18px;">
                    <label
                        style="display:block; font-size:13px; font-weight:600; color:#a0a0b0; margin-bottom:8px;">Email</label>
                    <input type="email" name="email" value="{{ old('email', $request->email) }}" required
                        style="width:100%; background:#07070a; border:1px solid rgba(255,255,255,0.08); border-radius:10px; padding:12px 16px; font-size:14px; color:#f0f0f5; outline:none;"
                        placeholder="you@example.com">
                    @error('email')
                        <p style="color:#f87171; font-size:12px; margin-top:6px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom:18px;">
                    <label style="display:block; font-size:13px; font-weight:600; color:#a0a0b0; margin-bottom:8px;">New
                        Password</label>
                    <input type="password" name="password" required autocomplete="new-password"
                        style="width:100%; background:#07070a; border:1px solid rgba(255,255,255,0.08); border-radius:10px; padding:12px 16px; font-size:14px; color:#f0f0f5; outline:none;"
                        onfocus="this.style.borderColor='rgba(124,109,250,0.5)'"
                        onblur="this.style.borderColor='rgba(255,255,255,0.08)'" placeholder="New password">
                    @error('password')
                        <p style="color:#f87171; font-size:12px; margin-top:6px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom:24px;">
                    <label
                        style="display:block; font-size:13px; font-weight:600; color:#a0a0b0; margin-bottom:8px;">Confirm
                        Password</label>
                    <input type="password" name="password_confirmation" required autocomplete="new-password"
                        style="width:100%; background:#07070a; border:1px solid rgba(255,255,255,0.08); border-radius:10px; padding:12px 16px; font-size:14px; color:#f0f0f5; outline:none;"
                        onfocus="this.style.borderColor='rgba(124,109,250,0.5)'"
                        onblur="this.style.borderColor='rgba(255,255,255,0.08)'" placeholder="Confirm new password">
                    @error('password_confirmation')
                        <p style="color:#f87171; font-size:12px; margin-top:6px;">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    style="width:100%; background:linear-gradient(135deg,#7c6dfa,#e879f9); color:#fff; font-size:15px; font-weight:700; padding:14px; border-radius:12px; border:none; cursor:pointer; box-shadow:0 4px 20px rgba(124,109,250,0.35);">
                    Reset Password →
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>

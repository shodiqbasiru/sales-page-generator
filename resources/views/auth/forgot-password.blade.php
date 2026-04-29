<x-guest-layout>
    <div style="width:100%; max-width:420px; position:relative; z-index:10;">

        <div style="text-align:center; margin-bottom:32px;">
            <a href="/"
                style="display:inline-flex; align-items:center; gap:10px; text-decoration:none; justify-content:center;">
                <div
                    style="width:40px; height:40px; border-radius:12px; background:linear-gradient(135deg,#6366f1,#a855f7); display:flex; align-items:center; justify-content:center; font-size:14px; font-weight:800; color:#fff; box-shadow:0 4px 12px rgba(99,102,241,0.3);">
                    AI</div>
                <span style="font-size:18px; font-weight:800; color:#1a1a2e;">SalesGen AI</span>
            </a>
            <p style="color:#6b7280; font-size:13px; margin-top:8px;">Enter your email to receive a reset link.</p>
        </div>

        <div
            style="background:#ffffff; border:1px solid #e5e7eb; border-radius:20px; padding:36px; box-shadow:0 4px 24px rgba(0,0,0,0.06);">
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div style="margin-bottom:24px;">
                    <label
                        style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:8px;">Email
                        Address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        style="width:100%; background:#f9fafb; border:1.5px solid #e5e7eb; border-radius:10px; padding:12px 16px; font-size:14px; color:#1a1a2e; outline:none; transition:border-color 0.2s, box-shadow 0.2s; font-family:inherit;"
                        onfocus="this.style.borderColor='#6366f1'; this.style.boxShadow='0 0 0 3px rgba(99,102,241,0.1)'"
                        onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'"
                        placeholder="you@example.com">
                    @error('email')
                        <p style="color:#ef4444; font-size:12px; margin-top:6px;">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    style="width:100%; background:linear-gradient(135deg,#6366f1,#a855f7); color:#fff; font-size:15px; font-weight:700; padding:14px; border-radius:12px; border:none; cursor:pointer; box-shadow:0 4px 16px rgba(99,102,241,0.35); font-family:inherit;">
                    <i data-lucide="send" class="w-4 h-4"></i>

                    Send Reset Link
                </button>
            </form>
        </div>

        <p style="text-align:center; margin-top:20px; font-size:13px; color:#6b7280;">
            Remember your password?
            <a href="{{ route('login') }}"
                style="color:#6366f1; font-weight:700; text-decoration:none; margin-left:4px;">Sign in →</a>
        </p>
    </div>
</x-guest-layout>

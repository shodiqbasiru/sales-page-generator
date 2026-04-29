<x-guest-layout>
    <div style="width:100%; max-width:420px; position:relative; z-index:10; text-align:center;">

        <div
            style="width:64px; height:64px; border-radius:20px; background:linear-gradient(135deg,#7c6dfa,#e879f9); display:flex; align-items:center; justify-content:center; font-size:28px; margin:0 auto 24px;">
            📧</div>
        <h2 style="font-size:22px; font-weight:800; color:#f0f0f5; margin-bottom:10px;">Verify your email</h2>
        <p style="font-size:13px; color:#6b6b80; line-height:1.7; margin-bottom:28px;">
            Thanks for signing up! Please check your inbox and click the verification link we sent you.
        </p>

        @if (session('status') == 'verification-link-sent')
            <div
                style="background:rgba(34,197,94,0.1); border:1px solid rgba(34,197,94,0.2); color:#86efac; font-size:13px; padding:12px 16px; border-radius:10px; margin-bottom:20px;">
                ✅ A new verification link has been sent to your email.
            </div>
        @endif

        <div
            style="background:#0f0f14; border:1px solid rgba(255,255,255,0.07); border-radius:20px; padding:28px; display:flex; flex-direction:column; gap:12px;">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit"
                    style="width:100%; background:linear-gradient(135deg,#7c6dfa,#e879f9); color:#fff; font-size:14px; font-weight:700; padding:13px; border-radius:12px; border:none; cursor:pointer; box-shadow:0 4px 20px rgba(124,109,250,0.35);">
                    Resend Verification Email
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    style="width:100%; background:transparent; color:#6b6b80; font-size:13px; font-weight:500; padding:10px; border-radius:12px; border:1px solid rgba(255,255,255,0.07); cursor:pointer;">
                    Log Out
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>

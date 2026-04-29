<x-guest-layout>
    <div style="width:100%; max-width:420px; position:relative; z-index:10;">

        {{-- Logo --}}
        <div style="text-align:center; margin-bottom:32px;">
            <a href="/"
                style="display:inline-flex; align-items:center; gap:10px; text-decoration:none; justify-content:center;">
                <div
                    style="width:40px; height:40px; border-radius:12px; background:linear-gradient(135deg,#6366f1,#a855f7); display:flex; align-items:center; justify-content:center; font-size:14px; font-weight:800; color:#fff; box-shadow:0 4px 12px rgba(99,102,241,0.3);">
                    AI</div>
                <span style="font-size:18px; font-weight:800; color:#1a1a2e;">SalesGen AI</span>
            </a>
            <p style="color:#6b7280; font-size:13px; margin-top:8px;">Create your free account and start generating.</p>
        </div>

        {{-- Card --}}
        <div
            style="background:#ffffff; border:1px solid #e5e7eb; border-radius:20px; padding:36px; box-shadow:0 4px 24px rgba(0,0,0,0.06);">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Name --}}
                <div style="margin-bottom:18px;">
                    <label
                        style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:8px;">Full
                        Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                        autocomplete="name"
                        style="width:100%; background:#f9fafb; border:1.5px solid #e5e7eb; border-radius:10px; padding:12px 16px; font-size:14px; color:#1a1a2e; outline:none; transition:border-color 0.2s, box-shadow 0.2s; font-family:inherit;"
                        onfocus="this.style.borderColor='#6366f1'; this.style.boxShadow='0 0 0 3px rgba(99,102,241,0.1)'"
                        onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'" placeholder="John Doe">
                    @error('name')
                        <p style="color:#ef4444; font-size:12px; margin-top:6px;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div style="margin-bottom:18px;">
                    <label
                        style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:8px;">Email
                        Address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required
                        autocomplete="username"
                        style="width:100%; background:#f9fafb; border:1.5px solid #e5e7eb; border-radius:10px; padding:12px 16px; font-size:14px; color:#1a1a2e; outline:none; transition:border-color 0.2s, box-shadow 0.2s; font-family:inherit;"
                        onfocus="this.style.borderColor='#6366f1'; this.style.boxShadow='0 0 0 3px rgba(99,102,241,0.1)'"
                        onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'"
                        placeholder="you@example.com">
                    @error('email')
                        <p style="color:#ef4444; font-size:12px; margin-top:6px;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div style="margin-bottom:18px;">
                    <label
                        style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:8px;">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                        style="width:100%; background:#f9fafb; border:1.5px solid #e5e7eb; border-radius:10px; padding:12px 16px; font-size:14px; color:#1a1a2e; outline:none; transition:border-color 0.2s, box-shadow 0.2s; font-family:inherit;"
                        onfocus="this.style.borderColor='#6366f1'; this.style.boxShadow='0 0 0 3px rgba(99,102,241,0.1)'"
                        onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'"
                        placeholder="Min. 8 characters">
                    @error('password')
                        <p style="color:#ef4444; font-size:12px; margin-top:6px;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div style="margin-bottom:24px;">
                    <label
                        style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:8px;">Confirm
                        Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                        autocomplete="new-password"
                        style="width:100%; background:#f9fafb; border:1.5px solid #e5e7eb; border-radius:10px; padding:12px 16px; font-size:14px; color:#1a1a2e; outline:none; transition:border-color 0.2s, box-shadow 0.2s; font-family:inherit;"
                        onfocus="this.style.borderColor='#6366f1'; this.style.boxShadow='0 0 0 3px rgba(99,102,241,0.1)'"
                        onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'"
                        placeholder="Repeat your password">
                    @error('password_confirmation')
                        <p style="color:#ef4444; font-size:12px; margin-top:6px;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit --}}
                <button type="submit"
                    style="width:100%; 
                     display:flex;
                    justify-content:center;
                    align-items:center;
                    gap: 4px;
                    background:linear-gradient(135deg,#6366f1,#a855f7); color:#fff; font-size:15px; font-weight:700; padding:14px; border-radius:12px; border:none; cursor:pointer; transition:opacity 0.2s, transform 0.2s; box-shadow:0 4px 16px rgba(99,102,241,0.35); font-family:inherit;"
                    onmouseover="this.style.opacity='0.9'; this.style.transform='translateY(-1px)'"
                    onmouseout="this.style.opacity='1'; this.style.transform='translateY(0)'">
                    <i data-lucide="user-plus" class="w-4 h-4"></i>

                    Create Account
                </button>
            </form>
        </div>

        {{-- Login Link --}}
        <p style="text-align:center; margin-top:20px; font-size:13px; color:#6b7280;">
            Already have an account?
            <a href="{{ route('login') }}"
                style="color:#6366f1; font-weight:700; text-decoration:none; margin-left:4px;">Sign in →</a>
        </p>

    </div>
</x-guest-layout>

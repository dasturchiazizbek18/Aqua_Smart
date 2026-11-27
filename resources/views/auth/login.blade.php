<x-guest-layout>
    <div style="margin-block-end:1.25rem;">
        <div class="section-tag" style="margin-block-end:0.45rem;">Admin boshqaruv paneli</div>
        <h1 id="login-heading" style="margin:0;font-size:1.55rem;font-weight:800;color:var(--aqua-navy);letter-spacing:-0.02em;">
            Tizimga kirish
        </h1>
    </div>

    @if (session('status'))
        <div class="admin-flash" role="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" aria-labelledby="login-heading">
        @csrf

        <div class="form-field">
            <label class="form-label" for="email">Email manzil <span aria-hidden="true">*</span></label>
            <span id="email-hint" class="field-hint">Masalan: admin@aquasmart.uz</span>
            <input
                id="email"
                type="email"
                name="email"
                class="form-input"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                autocorrect="off"
                autocapitalize="none"
                spellcheck="false"
                enterkeyhint="next"
                aria-describedby="email-hint"
                data-error="email-client-error"
            >
            <div id="email-client-error" class="field-error">To'g'ri email manzilini kiriting (masalan: admin@aquasmart.uz).</div>
            @error('email')
                <div class="server-error" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-field">
            <label class="form-label" for="password">Parol <span aria-hidden="true">*</span></label>
            <div class="password-wrap">
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-input"
                    required
                    autocomplete="current-password"
                    enterkeyhint="done"
                    data-error="password-client-error"
                >
                <button
                    type="button"
                    class="password-toggle"
                    data-toggle-password="password"
                    aria-pressed="false"
                    aria-describedby="password-toggle-hint"
                >
                    Ko'rish
                </button>
            </div>
            <span id="password-toggle-hint" class="visually-hidden">Diqqat: tugma bosilganda parol ekranda ko'rinadi.</span>
            <div id="password-client-error" class="field-error">Parolni kiriting.</div>
            @error('password')
                <div class="server-error" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-field" style="display:flex;align-items:center;justify-content:space-between;gap:0.75rem;">
            <label for="remember_me" style="display:inline-flex;align-items:center;gap:0.5rem;font-size:0.86rem;color:var(--text-secondary);cursor:pointer;">
                <input id="remember_me" type="checkbox" name="remember" style="accent-color:var(--aqua-blue);inline-size:1rem;block-size:1rem;">
                <span>Meni eslab qol</span>
            </label>
        </div>

        <button type="submit" class="btn-primary" style="inline-size:100%;">
            Admin panelga kirish
        </button>

        <div class="demo-cred-box">
            <div style="color:var(--aqua-blue-deep);font-weight:700;margin-block-end:0.25rem;">TAQDIMOT ADMIN KIRISH</div>
            <div>Email: <strong style="color:var(--aqua-navy);">admin@aquasmart.uz</strong></div>
            <div>Parol: <strong style="color:var(--aqua-navy);">aqua2026</strong></div>
        </div>
    </form>
</x-guest-layout>

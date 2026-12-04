@extends('layouts.auth')
@section('title', 'Verify & Reset Password')

@section('form')

    {{-- Brand header --}}
    <div class="form-brand">
        <div class="form-brand-icon green"><i class="fa-solid fa-lock-open"></i></div>
        <div>
            <div class="form-heading">Verify &amp; Reset</div>
            <div class="form-subtitle">Enter the 6-digit code sent to your email, then set a new password.</div>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    {{-- Form --}}
    <form action="{{ route('password.update') }}" method="POST" id="resetForm">
        @csrf
        <input type="hidden" name="email" value="{{ $email }}">

        {{-- 6-digit code --}}
        <div class="form-group">
            <label class="form-label" for="code">
                6-Digit Verification Code
                <span style="font-weight:500; color:var(--muted); font-size:11px; margin-left:6px;">
                    (sent to {{ $email }})
                </span>
            </label>
            <input
                type="text"
                id="code"
                name="code"
                class="code-input"
                maxlength="6"
                placeholder="000000"
                required
                autofocus
                autocomplete="one-time-code"
                inputmode="numeric"
                pattern="[0-9]*"
            >
            @error('code')
                <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
            @enderror
        </div>

        {{-- New password --}}
        <div class="form-group">
            <label class="form-label" for="password">New Password <span class="req">*</span></label>
            <div class="input-wrap">
                <i class="fa-solid fa-lock input-icon"></i>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-input {{ $errors->has('password') ? 'is-error' : '' }}"
                    placeholder="Minimum 8 characters"
                    required
                    autocomplete="new-password"
                >
                <button type="button" class="toggle-btn" onclick="togglePwd('password', this)" title="Show/hide">
                    <i class="fa-regular fa-eye"></i>
                </button>
            </div>
            @error('password')
                <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
            @enderror
        </div>

        {{-- Confirm password --}}
        <div class="form-group">
            <label class="form-label" for="password_confirmation">Confirm New Password <span class="req">*</span></label>
            <div class="input-wrap">
                <i class="fa-solid fa-shield-halved input-icon"></i>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-input"
                    placeholder="Re-enter new password"
                    required
                    autocomplete="new-password"
                >
                <button type="button" class="toggle-btn" onclick="togglePwd('password_confirmation', this)" title="Show/hide">
                    <i class="fa-regular fa-eye"></i>
                </button>
            </div>
        </div>

        {{-- Password checklist --}}
        <div class="rule-list">
            <div class="rule-item invalid" id="ruleLen">
                <i class="fa-solid fa-circle-xmark"></i> Minimum 8 characters
            </div>
            <div class="rule-item invalid" id="ruleMatch">
                <i class="fa-solid fa-circle-xmark"></i> Passwords match
            </div>
        </div>

        <button type="submit" class="btn btn-green" onclick="startLoading(this)">
            <span class="spinner"></span>
            <span class="btn-label">Verify Code &amp; Reset Password</span>
            <i class="fa-solid fa-check"></i>
        </button>
    </form>

    <a href="{{ route('password.request') }}" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Request a new code
    </a>

@endsection

@push('scripts')
<script>
    function togglePwd(id, btn) {
        const input = document.getElementById(id);
        const icon  = btn.querySelector('i');
        const show  = input.type === 'password';
        input.type  = show ? 'text' : 'password';
        icon.className = show ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
    }

    function startLoading(btn) {
        setTimeout(() => { btn.classList.add('loading'); btn.disabled = true; }, 50);
    }

    window.addEventListener('pageshow', () => {
        document.querySelectorAll('.btn').forEach(b => { b.classList.remove('loading'); b.disabled = false; });
    });

    // Real-time validation
    const pwd  = document.getElementById('password');
    const conf = document.getElementById('password_confirmation');
    const rLen = document.getElementById('ruleLen');
    const rMch = document.getElementById('ruleMatch');

    function setRule(el, valid) {
        el.classList.toggle('valid', valid);
        el.classList.toggle('invalid', !valid);
        el.querySelector('i').className = valid ? 'fa-solid fa-circle-check' : 'fa-solid fa-circle-xmark';
    }

    function validate() {
        setRule(rLen,  pwd.value.length >= 8);
        setRule(rMch,  pwd.value.length > 0 && pwd.value === conf.value);
    }

    pwd.addEventListener('input', validate);
    conf.addEventListener('input', validate);

    // Allow only digits in code field
    document.getElementById('code').addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '');
    });
</script>
@endpush

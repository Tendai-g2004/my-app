@extends('layouts.auth')
@section('title', 'Account Recovery')

@section('form')

    {{-- Brand header --}}
    <div class="form-brand">
        <div class="form-brand-icon amber"><i class="fa-solid fa-key"></i></div>
        <div>
            <div class="form-heading">Account Recovery</div>
            <div class="form-subtitle">Enter your email to receive a 6-digit verification code.</div>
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
    <form action="{{ route('password.email') }}" method="POST" id="recoveryForm">
        @csrf

        <div class="form-group">
            <label class="form-label" for="email">Administrator Email</label>
            <div class="input-wrap">
                <i class="fa-solid fa-envelope input-icon"></i>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-input no-right-icon {{ $errors->has('email') ? 'is-error' : '' }}"
                    value="{{ old('email', 'admin@smartgate.test') }}"
                    placeholder="admin@smartgate.test"
                    required
                    autofocus
                    autocomplete="email"
                >
            </div>
            @error('email')
                <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-amber" onclick="startLoading(this)">
            <span class="spinner"></span>
            <span class="btn-label">Send Verification Code</span>
            <i class="fa-solid fa-paper-plane"></i>
        </button>
    </form>

    <a href="{{ route('login') }}" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Return to Sign In
    </a>

@endsection

@push('scripts')
<script>
    function startLoading(btn) {
        setTimeout(() => { btn.classList.add('loading'); btn.disabled = true; }, 50);
    }
    window.addEventListener('pageshow', () => {
        document.querySelectorAll('.btn').forEach(b => { b.classList.remove('loading'); b.disabled = false; });
    });
</script>
@endpush

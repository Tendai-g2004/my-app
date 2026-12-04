@extends('layouts.app')

@section('title', 'Terms and Conditions')
@section('page-title', 'Terms and Conditions')

@push('styles')
<style>
    .terms-container {
        max-width: 980px;
        margin: 0 auto;
    }

    .terms-panel {
        background: #fafbfa;
        border: 1px solid #dde3e1;
        border-top: 2px solid #1f5e3b;
        border-radius: 9px;
        overflow: hidden;
    }

    .terms-panel-header {
        padding: 18px 24px;
        border-bottom: 1px solid #e5e9e7;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        background: #fafbfa;
    }

    .terms-panel-title {
        font-size: 16px;
        font-weight: 700;
        color: #26302f;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .terms-panel-title i {
        color: #1f5e3b;
    }

    .terms-meta-bar {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        font-size: 12px;
        color: #5c6a67;
    }

    .terms-version-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 20px;
        background: #e4efe8;
        color: #1f5e3b;
        font-size: 11px;
        font-weight: 700;
    }

    .terms-accepted-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 20px;
        background: #f6eed7;
        color: #8f6910;
        font-size: 11px;
        font-weight: 600;
    }

    .terms-panel-body {
        padding: 24px;
        background: #ffffff;
    }

    .terms-lead {
        font-size: 13.5px;
        color: #3c4844;
        line-height: 1.65;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid #edf0ee;
    }

    .terms-section {
        margin-bottom: 18px;
    }

    .terms-section:last-child {
        margin-bottom: 0;
    }

    .terms-section h4 {
        font-size: 14px;
        font-weight: 700;
        color: #26302f;
        margin-bottom: 6px;
    }

    .terms-section p {
        font-size: 13px;
        color: #5c6a67;
        line-height: 1.65;
    }
</style>
@endpush

@section('content')
<div class="terms-container">
    <div class="terms-panel">
        <div class="terms-panel-header">
            <div class="terms-panel-title">
                <i class="fa-solid fa-file-contract"></i>
                <span>SmartGate Terms and Conditions</span>
            </div>

            <div class="terms-meta-bar">
                <span class="terms-version-badge">
                    <i class="fa-solid fa-tag"></i>
                    Current Version: {{ $currentVersion }}
                </span>

                @if($user->terms_accepted_at)
                    <span class="terms-accepted-badge">
                        <i class="fa-solid fa-circle-check"></i>
                        Accepted v{{ $user->terms_version }} on {{ $user->terms_accepted_at->format('d M Y, H:i') }}
                    </span>
                @endif
            </div>
        </div>

        <div class="terms-panel-body">
            @include('terms._content')
        </div>
    </div>
</div>
@endsection

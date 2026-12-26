@extends('Backend.Layout.App')
@section('title', 'Access Restricted | Admin Panel')

@section('style')
<style>
    .security-page {
        min-height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: radial-gradient(circle at center, #0f2027, #000);
        color: #e5e5e5;
        border-radius: 12px;
        padding: 40px;
    }

    .security-box {
        max-width: 520px;
        text-align: center;
        background: rgba(0, 0, 0, 0.65);
        border: 1px solid rgba(0, 255, 135, 0.35);
        box-shadow: 0 0 25px rgba(0, 255, 135, 0.15);
        border-radius: 12px;
        padding: 35px;
    }

    .security-icon {
        font-size: 64px;
        color: #00ff87;
        margin-bottom: 15px;
        animation: pulse 2s infinite;
    }

    .security-title {
        font-size: 26px;
        font-weight: 700;
        color: #00ff87;
        letter-spacing: 1px;
    }

    .security-text {
        margin-top: 15px;
        font-size: 15px;
        line-height: 1.7;
        color: #cfcfcf;
    }

    .security-actions .btn {
        margin: 10px 5px 0;
        border-radius: 30px;
        padding: 10px 25px;
        font-weight: 600;
    }

    @keyframes pulse {
        0%   { box-shadow: 0 0 0 rgba(0,255,135,0.5); }
        50%  { box-shadow: 0 0 18px rgba(0,255,135,0.9); }
        100% { box-shadow: 0 0 0 rgba(0,255,135,0.5); }
    }
</style>
@endsection

@section('content')
<div class="security-page">
    <div class="security-box">

        <div class="security-icon">
            <i class="fas fa-user-secret"></i>
        </div>

        <div class="security-title">
            ACCESS DENIED
        </div>

        <div class="security-text">
            This role has <strong>full system privileges</strong> and is protected by
            core security policies.<br>
            Any modification attempt is <span style="color:#00ff87;">strictly prohibited</span>.
        </div>

        <div class="security-actions mt-4">
            <a href="{{ url()->previous() }}" class="btn btn-outline-success">
                <i class="fas fa-arrow-left"></i> Return
            </a>

           
        </div>

    </div>
</div>
@endsection

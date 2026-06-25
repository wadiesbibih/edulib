@extends('layout')

@section('title', __('messages.dashboard') . ' - EduLib')

@section('extra-css')
<style>
    .dashboard-header {
        background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
        color: white;
        padding: 2rem;
        border-radius: 8px;
        margin-bottom: 2rem;
    }

    .dashboard-header h1 {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .dashboard-header p {
        font-size: 1.1rem;
        opacity: 0.9;
    }

    .auth-buttons {
        display: flex;
        gap: 1.5rem;
        margin-top: 1.5rem;
        flex-wrap: wrap;
    }

    .auth-buttons .btn {
        padding: 1rem 2rem;
        font-size: 1.1rem;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .card {
        background-color: white;
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    }

    .card-icon {
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }

    .card-title {
        font-size: 1.2rem;
        font-weight: bold;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }

    .card-number {
        font-size: 2rem;
        color: #3498db;
        font-weight: bold;
    }

    .card-description {
        color: #7f8c8d;
        font-size: 0.9rem;
        margin-top: 0.5rem;
    }

    .quick-actions {
        background-color: white;
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }

    .quick-actions h2 {
        color: #2c3e50;
        margin-bottom: 1.5rem;
        font-size: 1.3rem;
    }

    .action-buttons {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1rem;
    }

    .action-buttons .btn {
        text-align: center;
        width: 100%;
    }

    .user-info {
        background-color: white;
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .user-info h2 {
        color: #2c3e50;
        margin-bottom: 1rem;
        font-size: 1.3rem;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid #ecf0f1;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-label {
        color: #7f8c8d;
        font-weight: 500;
    }

    .info-value {
        color: #2c3e50;
        font-weight: 600;
    }

    .login-prompt {
        text-align: center;
        color: #7f8c8d;
        font-size: 1.1rem;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="dashboard-header">
        @if(Auth::check())
            <h1>{{ __('messages.welcome') }}, {{ $user->name }}! 👋</h1>
            <p>{{ __('messages.manage_library') }}</p>
        @else
            <h1>{{ __('messages.welcome_to_edulib') }} 📚</h1>
            <p>{{ __('messages.library_management_system') }}</p>
            <div class="auth-buttons">
                <a href="/login" class="btn btn-primary">{{ __('messages.log_in') }}</a>
                <a href="/signup" class="btn btn-secondary" style="background-color: #e74c3c;">{{ __('messages.register') }}</a>
            </div>
        @endif
    </div>

    @if(Auth::check())
    <div class="dashboard-grid">
        <div class="card">
            <div class="card-icon">📖</div>
            <div class="card-title">{{ __('messages.books') }}</div>
            <div class="card-number">0</div>
            <div class="card-description">{{ __('messages.total_books') }}</div>
        </div>

        <div class="card">
            <div class="card-icon">📚</div>
            <div class="card-title">{{ __('messages.borrowed') }}</div>
            <div class="card-number">0</div>
            <div class="card-description">{{ __('messages.books_borrowed') }}</div>
        </div>

        <div class="card">
            <div class="card-icon">⏳</div>
            <div class="card-title">{{ __('messages.overdue') }}</div>
            <div class="card-number">0</div>
            <div class="card-description">{{ __('messages.overdue_books') }}</div>
        </div>

        <div class="card">
            <div class="card-icon">⭐</div>
            <div class="card-title">{{ __('messages.favorites') }}</div>
            <div class="card-number">0</div>
            <div class="card-description">{{ __('messages.favorite_books') }}</div>
        </div>
    </div>

    <div class="quick-actions">
        <h2>{{ __('messages.quick_actions') }}</h2>
        <div class="action-buttons">
            <a href="#" class="btn btn-primary">{{ __('messages.browse_books') }}</a>
            <a href="#" class="btn btn-primary">{{ __('messages.my_loans') }}</a>
            <a href="#" class="btn btn-primary">{{ __('messages.reservations') }}</a>
            <a href="#" class="btn btn-secondary">{{ __('messages.view_fines') }}</a>
        </div>
    </div>

    <div class="user-info">
        <h2>{{ __('messages.your_profile') }}</h2>
        <div class="info-item">
            <span class="info-label">{{ __('messages.full_name') }}:</span>
            <span class="info-value">{{ $user->name }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">{{ __('messages.email_address') }}:</span>
            <span class="info-value">{{ $user->email }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">{{ __('messages.member_since') }}:</span>
            <span class="info-value">{{ $user->created_at->format('M d, Y') }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">{{ __('messages.status') }}:</span>
            <span class="info-value">
                <span style="color: #27ae60; font-weight: bold;">✓ {{ __('messages.active') }}</span>
            </span>
        </div>
    </div>
    @else
        <div style="text-align: center; padding: 4rem 2rem;">
            <div style="background-color: white; border-radius: 8px; padding: 3rem; max-width: 600px; margin: 0 auto; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <p class="login-prompt">
                    {{ __('messages.click_buttons') }}
                </p>
                <p style="margin-top: 1rem; color: #95a5a6;">
                    {{ __('messages.sign_up_prompt') }}
                </p>
            </div>
        </div>
    @endif
</div>
@endsection

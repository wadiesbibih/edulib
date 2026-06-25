@extends('admin.layout')

@section('title', 'Admin Settings')
@section('page-title', 'Admin Settings')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="admin-card">
            <h5 class="mb-4"><i class="bi bi-gear"></i> System Settings</h5>

            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="mb-3">Application</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <small class="text-muted d-block">App Name</small>
                            <strong>{{ config('app.name') }}</strong>
                        </li>
                        <li class="mb-2">
                            <small class="text-muted d-block">Environment</small>
                            <strong><span class="badge bg-info">{{ config('app.env') }}</span></strong>
                        </li>
                        <li class="mb-2">
                            <small class="text-muted d-block">Debug Mode</small>
                            <strong>
                                @if (config('app.debug'))
                                    <span class="badge bg-warning">Enabled</span>
                                @else
                                    <span class="badge bg-success">Disabled</span>
                                @endif
                            </strong>
                        </li>
                    </ul>
                </div>

                <div class="col-md-6">
                    <h6 class="mb-3">Database</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <small class="text-muted d-block">Connection</small>
                            <strong>{{ config('database.default') }}</strong>
                        </li>
                        <li class="mb-2">
                            <small class="text-muted d-block">Users</small>
                            <strong>{{ \App\Models\User::count() }}</strong>
                        </li>
                        <li class="mb-2">
                            <small class="text-muted d-block">Database Size</small>
                            <strong>Calculating...</strong>
                        </li>
                    </ul>
                </div>
            </div>

            <hr>

            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="mb-3">Security</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <small class="text-muted d-block">HTTPS</small>
                            <strong>
                                <span class="badge bg-success">Required</span>
                            </strong>
                        </li>
                        <li class="mb-2">
                            <small class="text-muted d-block">Session Timeout</small>
                            <strong>{{ config('session.lifetime') }} minutes</strong>
                        </li>
                        <li class="mb-2">
                            <small class="text-muted d-block">Password Hashing</small>
                            <strong>{{ config('hashing.driver') }}</strong>
                        </li>
                    </ul>
                </div>

                <div class="col-md-6">
                    <h6 class="mb-3">Cache</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <small class="text-muted d-block">Driver</small>
                            <strong>{{ config('cache.default') }}</strong>
                        </li>
                        <li class="mb-2">
                            <small class="text-muted d-block">TTL</small>
                            <strong>{{ config('cache.stores.' . config('cache.default') . '.expire') }} seconds</strong>
                        </li>
                    </ul>
                </div>
            </div>

            <hr>

            <div class="mb-4">
                <h6 class="mb-3">Admin Actions</h6>
                <div class="btn-group">
                    <button type="button" class="btn btn-warning" onclick="if(confirm('Clear all cache?')) { location.href='#'; }">
                        <i class="bi bi-trash"></i> Clear Cache
                    </button>
                    <button type="button" class="btn btn-warning" onclick="if(confirm('Force log out all sessions?')) { location.href='#'; }">
                        <i class="bi bi-door-closed"></i> Log Out All Users
                    </button>
                    <button type="button" class="btn btn-danger" onclick="if(confirm('This will delete all logs. Are you sure?')) { location.href='#'; }">
                        <i class="bi bi-file-earmark-x"></i> Clear Logs
                    </button>
                </div>
            </div>

            <hr>

            <div class="alert alert-info" role="alert">
                <i class="bi bi-info-circle"></i>
                <strong>Note:</strong> For advanced settings, please contact the system administrator or edit the <code>.env</code> configuration file.
            </div>
        </div>
    </div>
</div>
@endsection

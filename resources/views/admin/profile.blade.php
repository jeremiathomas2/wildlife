@extends('admin.layout')

@section('title', 'My Profile')

@section('content')
@php
    $u = $currentUser;
    $initials = $u ? strtoupper(substr($u->name, 0, 2)) : 'AD';
    $roleLabel = $u ? $u->roleLabel() : 'Admin';
    $lastLogin = $u && $u->last_login_at ? $u->last_login_at->format('M j, Y g:i A') : 'Never';
    $pwChanged = $u && $u->password_changed_at ? $u->password_changed_at->format('M j, Y g:i A') : 'Not recorded';
    $joined = $u && $u->created_at ? $u->created_at->format('M j, Y') : '—';
@endphp
<div class="view active">
    <div class="view-head">
        <div>
            <h2>My Profile</h2>
            <p class="sub">Manage your account, security, and recent admin activity.</p>
        </div>
        <div class="view-actions">
            <a href="{{ route('admin.settings') }}" class="btn btn-soft">Site Settings</a>
            <button type="submit" form="profileForm" class="btn btn-primary">Save changes</button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert" style="background:var(--acacia-100);color:var(--acacia-600);padding:12px 16px;border-radius:var(--radius-md);margin-bottom:16px;display:flex;align-items:center;gap:10px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:20px;height:20px;"><path d="M20 6 9 17l-5-5"></path></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert" style="background:var(--danger-100);color:var(--danger);padding:12px 16px;border-radius:var(--radius-md);margin-bottom:16px;display:flex;align-items:center;gap:10px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:20px;height:20px;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="alert" style="background:var(--danger-100);color:var(--danger);padding:12px 16px;border-radius:var(--radius-md);margin-bottom:16px;">
            <ul style="margin:0;padding-left:20px;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="profile-grid">
        <div class="profile-side">
            <div class="panel">
                <div class="panel-body" style="text-align:center;">
                    <div class="profile-avatar">{{ $initials }}</div>
                    <h3 style="margin-top:14px;font-size:22px;">{{ $u->name ?? 'Admin User' }}</h3>
                    <p style="color:var(--ink-soft);font-size:13px;margin-top:4px;">{{ $u->email ?? '' }}</p>
                    <div style="display:flex;gap:8px;justify-content:center;flex-wrap:wrap;margin-top:14px;">
                        <span class="tag {{ $u ? (\App\Models\AdminUser::ROLE_TAGS[$u->role] ?? 'tag-grey') : 'tag-grey' }}">{{ $roleLabel }}</span>
                        <span class="tag {{ ($u && $u->is_active) ? 'tag-green' : 'tag-red' }}">{{ ($u && $u->is_active) ? 'Active' : 'Inactive' }}</span>
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head"><h3>Account overview</h3></div>
                <div class="panel-body">
                    <div class="profile-meta">
                        <div class="profile-meta-row"><span>Role</span><strong>{{ $roleLabel }}</strong></div>
                        <div class="profile-meta-row"><span>Joined</span><strong>{{ $joined }}</strong></div>
                        <div class="profile-meta-row"><span>Last login</span><strong>{{ $lastLogin }}</strong></div>
                        <div class="profile-meta-row"><span>Password changed</span><strong>{{ $pwChanged }}</strong></div>
                        <div class="profile-meta-row"><span>Login logs</span><strong>{{ $u->login_logs_count ?? 0 }}</strong></div>
                        <div class="profile-meta-row"><span>Activity logs</span><strong>{{ $u->activity_logs_count ?? 0 }}</strong></div>
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head"><h3>Security tips</h3></div>
                <div class="panel-body">
                    <ul class="profile-tips">
                        <li>Use a strong password with at least 8+ characters.</li>
                        <li>Change your password if you suspect unusual activity.</li>
                        <li>Review recent login history below for unknown devices/IPs.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="profile-main">
            <div class="panel">
                <div class="panel-head"><h3>Account Information</h3></div>
                <form id="profileForm" action="{{ route('admin.profile.update') }}" method="POST" class="panel-body">
                    @csrf
                    @method('PUT')
                    <div class="form-row">
                        <div class="field">
                            <label>Name</label>
                            <input type="text" name="name" value="{{ old('name', $u->name ?? '') }}" required>
                        </div>
                        <div class="field">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ $u->email ?? '' }}" required readonly style="background:var(--sand-100);cursor:not-allowed;">
                            <small style="color:var(--ink-soft);font-size:12px;">Email cannot be changed</small>
                        </div>
                    </div>

                    <div style="margin-top:24px;padding-top:24px;border-top:1px solid var(--line);">
                        <h4 style="margin-bottom:6px;font-size:16px;">Change Password</h4>
                        <p style="color:var(--ink-soft);margin-bottom:16px;font-size:13px;">Leave blank to keep your current password.</p>
                        <div class="field">
                            <label>Current Password</label>
                            <input type="password" name="current_password" autocomplete="current-password">
                        </div>
                        <div class="form-row">
                            <div class="field">
                                <label>New Password</label>
                                <input type="password" name="new_password" minlength="6" autocomplete="new-password">
                            </div>
                            <div class="field">
                                <label>Confirm New Password</label>
                                <input type="password" name="new_password_confirmation" minlength="6" autocomplete="new-password">
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="panel">
                <div class="panel-head"><h3>Recent login activity</h3><span class="panel-sub">Last 8 login attempts</span></div>
                <div class="table-scroll">
                    <table>
                        <thead><tr><th>Date</th><th>Status</th><th>IP</th><th>User agent</th></tr></thead>
                        <tbody>
                        @forelse($recentLogins as $log)
                            <tr>
                                <td>{{ $log->created_at ? $log->created_at->format('M j, Y g:i A') : '—' }}</td>
                                <td><span class="tag {{ $log->success ? 'tag-green' : 'tag-red' }}">{{ $log->success ? 'Success' : 'Failed' }}</span></td>
                                <td>{{ $log->ip_address ?? '—' }}</td>
                                <td style="max-width:320px;white-space:normal;color:var(--ink-soft);font-size:12px;">{{ \Illuminate\Support\Str::limit($log->user_agent ?? '—', 90) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center;color:var(--ink-soft);padding:22px;">No login activity recorded yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head"><h3>Recent admin activity</h3><span class="panel-sub">Last 8 actions</span></div>
                <div class="table-scroll">
                    <table>
                        <thead><tr><th>Date</th><th>Action</th><th>Entity</th><th>IP</th></tr></thead>
                        <tbody>
                        @forelse($recentActivity as $log)
                            <tr>
                                <td>{{ $log->created_at ? $log->created_at->format('M j, Y g:i A') : '—' }}</td>
                                <td class="cell-title">{{ $log->action ?? '—' }}</td>
                                <td>{{ $log->entity_type ? $log->entity_type . ($log->entity_id ? ' #'.$log->entity_id : '') : '—' }}</td>
                                <td>{{ $log->ip_address ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center;color:var(--ink-soft);padding:22px;">No admin activity recorded yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.profile-grid{display:grid;grid-template-columns:320px 1fr;gap:20px;align-items:start;}
.profile-avatar{width:88px;height:88px;border-radius:24px;margin:0 auto;background:linear-gradient(155deg,var(--terracotta-600),var(--gold-500));display:flex;align-items:center;justify-content:center;color:#fff;font-size:30px;font-weight:800;box-shadow:var(--shadow-md);}
.profile-meta{display:flex;flex-direction:column;gap:0;}
.profile-meta-row{display:flex;justify-content:space-between;gap:12px;padding:10px 0;border-bottom:1px solid var(--line);font-size:13px;}
.profile-meta-row:last-child{border-bottom:none;padding-bottom:0;}
.profile-meta-row span{color:var(--ink-soft);}
.profile-meta-row strong{color:var(--coffee-900);text-align:right;}
.profile-tips{margin:0;padding-left:18px;color:var(--ink-soft);font-size:13px;line-height:1.7;}
.profile-main,.profile-side{display:flex;flex-direction:column;gap:20px;}
@media (max-width:1000px){.profile-grid{grid-template-columns:1fr;}}
</style>
@endpush

@if(session('success'))
<script>toast(@json(session('success')), 'success');</script>
@endif
@if(session('error'))
<script>toast(@json(session('error')), 'error');</script>
@endif
@endsection
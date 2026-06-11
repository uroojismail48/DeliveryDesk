@extends('layouts.user')
 
@section('title', 'My Profile')
 
@section('breadcrumb')
    <li class="breadcrumb-item active">My Profile</li>
@endsection
 
@push('styles')
<style>
    .profile-grid {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 16px;
        align-items: start;
    }
    @media (max-width: 820px) {
        .profile-grid { grid-template-columns: 1fr; }
    }
 
    
    .pro-panel {
        background: #161616;
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 16px;
        overflow: hidden;
    }
    .pro-panel-head {
        padding: 14px 20px;
        border-bottom: 1px solid rgba(255,255,255,0.06);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .pro-panel-head-icon {
        width: 32px; height: 32px;
        background: rgba(249,115,22,0.12);
        border: 1px solid rgba(249,115,22,0.2);
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        color: #f97316;
        font-size: 15px;
        flex-shrink: 0;
    }
    .pro-panel-title {
        font-family: 'Syne', sans-serif;
        font-size: 14px;
        font-weight: 600;
        color: #f0f0f0;
        margin: 0;
    }
    .pro-panel-body { padding: 20px; }
 
   
    .avatar-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        padding: 28px 20px;
    }
    .avatar-ring {
        position: relative;
        width: 110px; height: 110px;
    }
    .avatar-ring img,
    .avatar-initials {
        width: 110px; height: 110px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid rgba(249,115,22,0.35);
        display: flex; align-items: center; justify-content: center;
    }
    .avatar-initials {
        background: rgba(249,115,22,0.12);
        font-family: 'Syne', sans-serif;
        font-size: 36px;
        font-weight: 700;
        color: #f97316;
    }
    .avatar-online {
        position: absolute;
        bottom: 6px; right: 6px;
        width: 14px; height: 14px;
        background: #4ade80;
        border-radius: 50%;
        border: 2px solid #161616;
    }
    .avatar-name {
        font-family: 'Syne', sans-serif;
        font-size: 16px;
        font-weight: 600;
        color: #f0f0f0;
        text-align: center;
    }
    .avatar-email {
        font-size: 12px;
        color: #555;
        text-align: center;
        margin-top: -6px;
    }
    .avatar-divider {
        width: 100%;
        border: none;
        border-top: 1px solid rgba(255,255,255,0.06);
        margin: 4px 0;
    }
 
    
    .info-row {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 0;
        border-bottom: 1px solid rgba(255,255,255,0.04);
    }
    .info-row:last-child { border-bottom: none; }
    .info-row-icon {
        width: 30px; height: 30px;
        border-radius: 7px;
        background: #1a1a1a;
        border: 1px solid rgba(255,255,255,0.06);
        display: flex; align-items: center; justify-content: center;
        color: #555;
        font-size: 14px;
        flex-shrink: 0;
    }
    .info-row-label { font-size: 10px; color: #555; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 1px; }
    .info-row-val   { font-size: 12px; color: #888; }
 

    .field-group { margin-bottom: 16px; }
    .field-group:last-of-type { margin-bottom: 0; }
 
    .field-label {
        display: block;
        font-size: 11px;
        font-weight: 500;
        color: #555;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 7px;
    }
 
    .field-input {
        width: 100%;
        background: #1a1a1a;
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 8px;
        padding: 10px 14px;
        color: #f0f0f0;
        font-family: 'DM Sans', sans-serif;
        font-size: 13.5px;
        transition: border-color .2s, box-shadow .2s;
        outline: none;
    }
    .field-input:focus {
        border-color: rgba(249,115,22,0.5);
        box-shadow: 0 0 0 3px rgba(249,115,22,0.08);
    }
    .field-input::placeholder { color: #444; }
    .field-input[type="file"] {
        padding: 8px 14px;
        color: #555;
        cursor: pointer;
    }
    .field-input[type="file"]::-webkit-file-upload-button {
        background: rgba(249,115,22,0.12);
        border: 1px solid rgba(249,115,22,0.25);
        color: #f97316;
        border-radius: 5px;
        padding: 4px 12px;
        font-size: 12px;
        font-family: 'DM Sans', sans-serif;
        cursor: pointer;
        margin-right: 10px;
    }
 
    .field-2col {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }
    @media (max-width: 540px) { .field-2col { grid-template-columns: 1fr; } }
 
   
    .btn-update {
        background: #f97316;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 22px;
        font-size: 13px;
        font-weight: 500;
        font-family: 'DM Sans', sans-serif;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: background .2s, transform .15s;
    }
    .btn-update:hover { background: #ea580c; transform: translateY(-1px); }
    .btn-update:active { transform: scale(0.98); }
 
    .btn-password {
        background: transparent;
        color: #f97316;
        border: 1px solid rgba(249,115,22,0.35);
        border-radius: 8px;
        padding: 10px 22px;
        font-size: 13px;
        font-weight: 500;
        font-family: 'DM Sans', sans-serif;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: background .2s, border-color .2s;
    }
    .btn-password:hover {
        background: rgba(249,115,22,0.08);
        border-color: #f97316;
    }

    .field-error { font-size: 11px; color: #f87171; margin-top: 5px; }
 
    
    .flash-success {
        background: rgba(74,222,128,0.08);
        border: 1px solid rgba(74,222,128,0.2);
        color: #4ade80;
        border-radius: 10px;
        padding: 11px 16px;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
    }
    .flash-error {
        background: rgba(248,113,113,0.08);
        border: 1px solid rgba(248,113,113,0.2);
        color: #f87171;
        border-radius: 10px;
        padding: 11px 16px;
        font-size: 13px;
        display: flex;
        align-items: flex-start;
        gap: 8px;
        margin-bottom: 20px;
    }
    .flash-error ul { margin: 0; padding-left: 16px; }
 
   
    .section-divider {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 24px 0 20px;
    }
    .section-divider-line {
        flex: 1;
        height: 1px;
        background: rgba(255,255,255,0.06);
    }
    .section-divider-label {
        font-size: 11px;
        color: #555;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        white-space: nowrap;
    }
</style>
@endpush
 
@section('content')
 

@if(session('success'))
<div class="flash-success">
    <i class="bi bi-check-circle-fill"></i>
    {{ session('success') }}
</div>
@endif
 
@if($errors->any())
<div class="flash-error">
    <i class="bi bi-exclamation-triangle-fill" style="flex-shrink:0;margin-top:1px"></i>
    <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif
 
<div class="profile-grid">
 
  
    <div class="pro-panel">
        <div class="avatar-card">
            <div class="avatar-ring">
                @if($user->profile_photo)
                    <img src="{{ asset('storage/'.$user->profile_photo) }}" alt="{{ $user->name }}">
                @else
                    <div class="avatar-initials">
                        {{ strtoupper(substr($user->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', $user->name)[1] ?? 'U', 0, 1)) }}
                    </div>
                @endif
                <div class="avatar-online"></div>
            </div>
            <div class="avatar-name">{{ $user->name }}</div>
            <div class="avatar-email">{{ $user->email }}</div>
 
            <hr class="avatar-divider">
 
            <div style="width:100%">
                <div class="info-row">
                    <div class="info-row-icon"><i class="bi bi-telephone"></i></div>
                    <div>
                        <div class="info-row-label">Phone</div>
                        <div class="info-row-val">{{ $user->phone ?? '—' }}</div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-row-icon"><i class="bi bi-credit-card-2-front"></i></div>
                    <div>
                        <div class="info-row-label">CNIC</div>
                        <div class="info-row-val">{{ $user->cnic ?? '—' }}</div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-row-icon"><i class="bi bi-geo-alt"></i></div>
                    <div>
                        <div class="info-row-label">City</div>
                        <div class="info-row-val">{{ $user->city ?? '—' }}</div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-row-icon"><i class="bi bi-house"></i></div>
                    <div>
                        <div class="info-row-label">Address</div>
                        <div class="info-row-val">{{ $user->address ?? '—' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:16px">
 
        
        <div class="pro-panel">
            <div class="pro-panel-head">
                <div class="pro-panel-head-icon"><i class="bi bi-person-gear"></i></div>
                <h6 class="pro-panel-title">Update Profile</h6>
            </div>
            <div class="pro-panel-body">
                <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
 
                    <div class="field-2col">
                        <div class="field-group">
                            <label class="field-label">Full Name</label>
                            <input type="text" name="name" class="field-input"
                                   value="{{ old('name', $user->name) }}" placeholder="Your full name">
                            @error('name')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="field-group">
                            <label class="field-label">Phone</label>
                            <input type="text" name="phone" class="field-input"
                                   value="{{ old('phone', $user->phone) }}" placeholder="+92 xxx xxxxxxx">
                            @error('phone')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
 
                    <div class="field-2col">
                        <div class="field-group">
                            <label class="field-label">CNIC</label>
                            <input type="text" name="cnic" class="field-input"
                                   value="{{ old('cnic', $user->cnic) }}" placeholder="xxxxx-xxxxxxx-x">
                            @error('cnic')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="field-group">
                            <label class="field-label">City</label>
                            <input type="text" name="city" class="field-input"
                                   value="{{ old('city', $user->city) }}" placeholder="Your city">
                            @error('city')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
 
                    <div class="field-group">
                        <label class="field-label">Address</label>
                        <input type="text" name="address" class="field-input"
                               value="{{ old('address', $user->address) }}" placeholder="Street address">
                        @error('address')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
 
                    <div class="field-group">
                        <label class="field-label">Profile Photo</label>
                        <input type="file" name="profile_photo" class="field-input" accept="image/*">
                        @error('profile_photo')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
 
                    <div style="margin-top:20px">
                        <button type="submit" class="btn-update">
                            <i class="bi bi-check-lg"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
 
       
        <div class="pro-panel">
            <div class="pro-panel-head">
                <div class="pro-panel-head-icon"><i class="bi bi-shield-lock"></i></div>
                <h6 class="pro-panel-title">Change Password</h6>
            </div>
            <div class="pro-panel-body">
                <form action="{{ route('user.profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')
 
                    <div class="field-group">
                        <label class="field-label">Current Password</label>
                        <input type="password" name="current_password" class="field-input"
                               placeholder="Enter current password">
                        @error('current_password')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
 
                    <div class="field-2col">
                        <div class="field-group">
                            <label class="field-label">New Password</label>
                            <input type="password" name="password" class="field-input"
                                   placeholder="Min. 8 characters">
                            @error('password')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="field-group">
                            <label class="field-label">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="field-input"
                                   placeholder="Repeat new password">
                        </div>
                    </div>
 
                    <div style="margin-top:20px">
                        <button type="submit" class="btn-password">
                            <i class="bi bi-lock"></i> Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
 
    </div>
</div>
 
@endsection
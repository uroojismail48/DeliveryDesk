
@extends('layouts.admin')
@section('title', 'Edit Branch')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.branches.index') }}">Branches</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection
 
@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.branches.index') }}"
       style="color:var(--text-2);text-decoration:none;font-size:0.875rem;">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
    <h5 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">Edit: {{ $branch->name }}</h5>
</div>
 
<div style="max-width:680px;">
    <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:14px;padding:32px;">
        <form action="{{ route('admin.branches.update', $branch->id) }}" method="POST">
            @csrf @method('PUT')
            @include('admin.AdminBranches.form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit"
                    style="background:var(--orange);color:#fff;border:none;padding:11px 28px;border-radius:9px;font-weight:600;font-size:0.9rem;cursor:pointer;">
                    <i class="bi bi-check-lg me-1"></i>Save Changes
                </button>
                <a href="{{ route('admin.branches.index') }}"
                   style="background:var(--bg-hover);color:var(--text-2);border:1px solid var(--border-2);padding:11px 20px;border-radius:9px;font-size:0.9rem;text-decoration:none;">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
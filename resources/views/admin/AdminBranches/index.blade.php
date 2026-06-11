@extends('layouts.admin')
 
@section('title', 'Branches')
 
@section('breadcrumb')
    <li class="breadcrumb-item active">Branches</li>
@endsection
 
@section('content')
 
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">Branch Management</h5>
        <p class="mb-0" style="font-size:0.82rem;color:var(--text-2);">{{ $branches->count() }} total branches</p>
    </div>
    <a href="{{ route('admin.branches.create') }}"
       style="background:var(--orange);color:#fff;padding:9px 20px;border-radius:9px;font-size:0.875rem;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:7px;transition:background .2s;"
       onmouseover="this.style.background='var(--orange-2)'" onmouseout="this.style.background='var(--orange)'">
        <i class="bi bi-plus-lg"></i> Add Branch
    </a>
</div>
 
{{-- Table --}}
<div style="background:var(--bg-card);border:1px solid var(--border);border-radius:14px;overflow:hidden;">
    <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="border-bottom:1px solid var(--border);">
                    @foreach(['Code','Name','City','Phone','Manager','Status','Actions'] as $h)
                    <th style="padding:12px 16px;font-size:11px;font-weight:600;color:var(--text-3);text-transform:uppercase;letter-spacing:0.06em;white-space:nowrap;">{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($branches as $branch)
                <tr style="border-bottom:1px solid var(--border);transition:background .15s;"
                    onmouseover="this.style.background='var(--bg-hover)'"
                    onmouseout="this.style.background='transparent'">
                    <td style="padding:13px 16px;">
                        <span style="font-family:'Syne',sans-serif;font-size:0.78rem;color:var(--orange);font-weight:600;">{{ $branch->branch_code }}</span>
                    </td>
                    <td style="padding:13px 16px;font-size:0.875rem;color:#f0f0f0;font-weight:500;">{{ $branch->name }}</td>
                    <td style="padding:13px 16px;font-size:0.85rem;color:var(--text-2);">
                        <i class="bi bi-geo-alt me-1" style="color:var(--orange);font-size:12px;"></i>{{ $branch->city }}
                    </td>
                    <td style="padding:13px 16px;font-size:0.85rem;color:var(--text-2);">{{ $branch->phone ?? '—' }}</td>
                    <td style="padding:13px 16px;font-size:0.85rem;color:var(--text-2);">{{ $branch->manager ?? '—' }}</td>
                    <td style="padding:13px 16px;">
                        <span style="font-size:0.7rem;font-weight:700;padding:3px 10px;border-radius:100px;
                            {{ $branch->status === 'active'
                                ? 'background:rgba(74,222,128,0.1);color:#4ade80;border:1px solid rgba(74,222,128,0.2);'
                                : 'background:rgba(248,113,113,0.1);color:#f87171;border:1px solid rgba(248,113,113,0.2);' }}">
                            {{ ucfirst($branch->status) }}
                        </span>
                    </td>
                    <td style="padding:13px 16px;">
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('admin.branches.edit', $branch->id) }}"
                               style="background:rgba(249,115,22,0.1);color:var(--orange);border:1px solid rgba(249,115,22,0.2);padding:5px 12px;border-radius:7px;font-size:0.78rem;text-decoration:none;transition:all .2s;"
                               onmouseover="this.style.background='rgba(249,115,22,0.2)'"
                               onmouseout="this.style.background='rgba(249,115,22,0.1)'">
                                <i class="bi bi-pencil me-1"></i>Edit
                            </a>
                            <form action="{{ route('admin.branches.destroy', $branch->id) }}" method="POST"
                                  onsubmit="return confirm('Delete {{ $branch->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    style="background:rgba(248,113,113,0.08);color:#f87171;border:1px solid rgba(248,113,113,0.2);padding:5px 12px;border-radius:7px;font-size:0.78rem;cursor:pointer;transition:all .2s;"
                                    onmouseover="this.style.background='rgba(248,113,113,0.15)'"
                                    onmouseout="this.style.background='rgba(248,113,113,0.08)'">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="padding:48px;text-align:center;color:var(--text-3);">
                        <i class="bi bi-building-slash" style="font-size:2rem;display:block;margin-bottom:8px;"></i>
                        No branches yet. <a href="{{ route('admin.branches.create') }}" style="color:var(--orange);">Add one</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
 
@endsection
 
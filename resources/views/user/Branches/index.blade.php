@extends('layouts.user')
 
@section('title', 'Branches')
 
@section('breadcrumb')
    <li class="breadcrumb-item active">Branches</li>
@endsection
 
@section('content')
 
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">Our Branches</h5>
        <p class="mb-0" style="font-size:0.82rem;color:var(--text-2);">Find a DeliveryDesk branch near you</p>
    </div>
</div>
 

<div class="mb-4">
    <input type="text" id="branchSearch" class="form-control"
        style="background:var(--bg-card);border:1px solid var(--border-2);color:#fff;border-radius:10px;max-width:360px;"
        placeholder="Search by city or branch name...">
</div>
 

<div class="row g-3" id="branchGrid">
    @forelse($branches as $branch)
    <div class="col-md-6 col-lg-4 branch-item"
         data-name="{{ strtolower($branch->name) }}"
         data-city="{{ strtolower($branch->city) }}">
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:14px;padding:24px;height:100%;transition:border-color .2s;"
             onmouseover="this.style.borderColor='rgba(249,115,22,0.3)'"
             onmouseout="this.style.borderColor='var(--border)'">
 
       
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div>
                    <div style="font-family:'Syne',sans-serif;font-size:1rem;font-weight:700;color:#f0f0f0;">
                        {{ $branch->name }}
                    </div>
                    <div style="font-size:0.78rem;color:var(--text-2);margin-top:2px;">
                        {{ $branch->branch_code }}
                    </div>
                </div>
                <span style="font-size:0.68rem;font-weight:700;letter-spacing:0.06em;padding:3px 10px;border-radius:100px;
                    {{ $branch->status === 'active'
                        ? 'background:rgba(74,222,128,0.1);color:#4ade80;border:1px solid rgba(74,222,128,0.2);'
                        : 'background:rgba(248,113,113,0.1);color:#f87171;border:1px solid rgba(248,113,113,0.2);' }}">
                    {{ ucfirst($branch->status) }}
                </span>
            </div>
 
            
            <div style="display:flex;flex-direction:column;gap:8px;">
                <div style="display:flex;align-items:flex-start;gap:8px;font-size:0.82rem;">
                    <i class="bi bi-geo-alt" style="color:var(--orange);margin-top:2px;flex-shrink:0;"></i>
                    <span style="color:var(--text-2);">{{ $branch->city }}@if($branch->address), {{ $branch->address }}@endif</span>
                </div>
                @if($branch->phone)
                <div style="display:flex;align-items:center;gap:8px;font-size:0.82rem;">
                    <i class="bi bi-telephone" style="color:var(--orange);flex-shrink:0;"></i>
                    <span style="color:var(--text-2);">{{ $branch->phone }}</span>
                </div>
                @endif
                @if($branch->email)
                <div style="display:flex;align-items:center;gap:8px;font-size:0.82rem;">
                    <i class="bi bi-envelope" style="color:var(--orange);flex-shrink:0;"></i>
                    <span style="color:var(--text-2);">{{ $branch->email }}</span>
                </div>
                @endif
                @if($branch->manager)
                <div style="display:flex;align-items:center;gap:8px;font-size:0.82rem;">
                    <i class="bi bi-person" style="color:var(--orange);flex-shrink:0;"></i>
                    <span style="color:var(--text-2);">{{ $branch->manager }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5" style="color:var(--text-2);">
        <i class="bi bi-building-slash" style="font-size:2.5rem;display:block;margin-bottom:12px;opacity:0.3;"></i>
        No branches found.
    </div>
    @endforelse
</div>
 
<div id="noResults" style="display:none;" class="text-center py-5">
    <i class="bi bi-search" style="font-size:2rem;display:block;margin-bottom:10px;color:var(--text-3);"></i>
    <p style="color:var(--text-2);font-size:0.9rem;">No branches match your search.</p>
</div>
 
@endsection
 
@push('scripts')
<script>
document.getElementById('branchSearch').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    const items = document.querySelectorAll('.branch-item');
    let visible = 0;
    items.forEach(item => {
        const match = item.dataset.name.includes(q) || item.dataset.city.includes(q);
        item.style.display = match ? '' : 'none';
        if (match) visible++;
    });
    document.getElementById('noResults').style.display = visible === 0 ? 'block' : 'none';
});
</script>
@endpush
 
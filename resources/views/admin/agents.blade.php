@extends('layouts.admin')

@section('title', 'Agent Management')

@section('breadcrumb')
    <li class="breadcrumb-item active">Agent Management</li>
@endsection

@section('content')

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">Agent Management</h5>
        <p class="mb-0" style="font-size:0.82rem;color:var(--text-2);">Create and manage delivery agents</p>
    </div>
</div>

<div class="row g-4">

   
    <div class="col-lg-4">

        {{-- Create Agent Form --}}
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:14px;overflow:hidden;margin-bottom:16px;">
            <div style="padding:14px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:8px;">
                <div style="width:28px;height:28px;background:var(--orange-dim);border-radius:7px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-person-plus-fill" style="color:var(--orange);font-size:13px;"></i>
                </div>
                <span style="font-family:'Syne',sans-serif;font-size:0.875rem;font-weight:700;">Create Agent</span>
            </div>
            <div style="padding:20px;">
           <form action="{{ route('admin.agent.store') }}" method="POST">
                    @csrf

                    <div style="margin-bottom:14px;">
                        <label style="font-size:0.7rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:var(--text-2);display:block;margin-bottom:7px;">Full Name</label>
                        <input type="text" name="name"
                            style="width:100%;background:var(--bg-input);border:1px solid var(--border);color:#fff;border-radius:9px;padding:10px 13px;font-size:0.875rem;font-family:'DM Sans',sans-serif;transition:border-color .2s;"
                            onfocus="this.style.borderColor='var(--orange)'" onblur="this.style.borderColor='var(--border)'"
                            placeholder="Agent name" value="{{ old('name') }}" required>
                        @error('name')<div style="font-size:0.75rem;color:#f87171;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div style="margin-bottom:14px;">
                        <label style="font-size:0.7rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:var(--text-2);display:block;margin-bottom:7px;">Phone</label>
                        <input type="text" name="phone"
                            style="width:100%;background:var(--bg-input);border:1px solid var(--border);color:#fff;border-radius:9px;padding:10px 13px;font-size:0.875rem;font-family:'DM Sans',sans-serif;transition:border-color .2s;"
                            onfocus="this.style.borderColor='var(--orange)'" onblur="this.style.borderColor='var(--border)'"
                            placeholder="+92 300 0000000" value="{{ old('phone') }}">
                    </div>

                    <div style="margin-bottom:14px;">
                        <label style="font-size:0.7rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:var(--text-2);display:block;margin-bottom:7px;">Email Address</label>
                        <input type="email" name="email"
                            style="width:100%;background:var(--bg-input);border:1px solid var(--border);color:#fff;border-radius:9px;padding:10px 13px;font-size:0.875rem;font-family:'DM Sans',sans-serif;transition:border-color .2s;"
                            onfocus="this.style.borderColor='var(--orange)'" onblur="this.style.borderColor='var(--border)'"
                            placeholder="agent@example.com" value="{{ old('email') }}" required>
                        @error('email')<div style="font-size:0.75rem;color:#f87171;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div style="margin-bottom:20px;">
                        <label style="font-size:0.7rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:var(--text-2);display:block;margin-bottom:7px;">Password</label>
                        <input type="password" name="password"
                            style="width:100%;background:var(--bg-input);border:1px solid var(--border);color:#fff;border-radius:9px;padding:10px 13px;font-size:0.875rem;font-family:'DM Sans',sans-serif;transition:border-color .2s;"
                            onfocus="this.style.borderColor='var(--orange)'" onblur="this.style.borderColor='var(--border)'"
                            placeholder="Min. 6 characters" required>
                        @error('password')<div style="font-size:0.75rem;color:#f87171;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit"
                        style="width:100%;background:var(--orange);color:#fff;border:none;padding:11px;border-radius:9px;font-family:'Syne',sans-serif;font-weight:700;font-size:0.875rem;cursor:pointer;transition:background .2s;display:flex;align-items:center;justify-content:center;gap:7px;"
                        onmouseover="this.style.background='var(--orange-2)'" onmouseout="this.style.background='var(--orange)'">
                        <i class="bi bi-plus-lg"></i> Create Agent
                    </button>
                </form>
            </div>
        </div>

        {{-- Stats Card --}}
        <div style="background:var(--orange-dim);border:1px solid rgba(249,115,22,0.2);border-radius:14px;padding:20px;text-align:center;">
            <div style="font-size:0.75rem;color:var(--orange);font-weight:700;letter-spacing:0.08em;text-transform:uppercase;margin-bottom:8px;">Total Agents</div>
            <div style="font-family:'Syne',sans-serif;font-size:2.5rem;font-weight:800;color:#f0f0f0;line-height:1;">{{ $agents->count() }}</div>
            <div style="font-size:0.78rem;color:var(--text-2);margin-top:4px;">Registered agents</div>
        </div>

    </div>

    {{-- ── RIGHT: Agents Table ── --}}
    <div class="col-lg-8">
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:14px;overflow:hidden;">

            {{-- Table Header --}}
            <div style="padding:14px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                <div style="display:flex;align-items:center;gap:8px;">
                    <div style="width:28px;height:28px;background:var(--orange-dim);border-radius:7px;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-people-fill" style="color:var(--orange);font-size:13px;"></i>
                    </div>
                    <span style="font-family:'Syne',sans-serif;font-size:0.875rem;font-weight:700;">Manage Agents</span>
                </div>
                <input type="text" id="agentSearch" placeholder="Search agents..."
                    style="background:var(--bg-input);border:1px solid var(--border);color:#fff;border-radius:8px;padding:7px 12px;font-size:0.82rem;width:200px;font-family:'DM Sans',sans-serif;"
                    onfocus="this.style.borderColor='var(--orange)'" onblur="this.style.borderColor='var(--border)'"
                    oninput="searchAgents(this.value)">
            </div>

            {{-- Table --}}
            <div style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;" id="agentsTable">
                    <thead>
                        <tr style="border-bottom:1px solid var(--border);">
                            @foreach(['#','Name','Phone','Email','Actions'] as $h)
                            <th style="padding:11px 16px;font-size:11px;font-weight:600;color:var(--text-3);text-transform:uppercase;letter-spacing:0.06em;white-space:nowrap;">{{ $h }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody id="agentRows">
                        @forelse($agents as $agent)
                        <tr class="agent-row"
                            data-name="{{ strtolower($agent->name) }}"
                            data-email="{{ strtolower($agent->email) }}"
                            style="border-bottom:1px solid var(--border);transition:background .15s;"
                            onmouseover="this.style.background='var(--bg-hover)'"
                            onmouseout="this.style.background='transparent'">

                            <td style="padding:12px 16px;font-size:0.82rem;color:var(--text-2);">{{ $agent->id }}</td>

                            <td style="padding:12px 16px;">
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <div style="width:34px;height:34px;border-radius:50%;background:var(--orange-dim);border:1px solid rgba(249,115,22,0.2);display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-size:0.82rem;font-weight:700;color:var(--orange);flex-shrink:0;">
                                        {{ strtoupper(substr($agent->name, 0, 1)) }}
                                    </div>
                                    <span style="font-size:0.875rem;color:#f0f0f0;font-weight:500;">{{ $agent->name }}</span>
                                </div>
                            </td>

                            <td style="padding:12px 16px;font-size:0.85rem;color:var(--text-2);">
                                {{ $agent->phone ?? '—' }}
                            </td>

                            <td style="padding:12px 16px;font-size:0.82rem;color:var(--text-2);">
                                {{ $agent->email }}
                            </td>

                            <td style="padding:12px 16px;">
                                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                    <a href="{{ route('admin.agent.customers', $agent->id) }}"
                                        style="background:rgba(74,222,128,0.08);color:#4ade80;border:1px solid rgba(74,222,128,0.2);padding:5px 11px;border-radius:7px;font-size:0.75rem;text-decoration:none;display:inline-flex;align-items:center;gap:4px;transition:background .2s;"
                                        onmouseover="this.style.background='rgba(74,222,128,0.15)'"
                                        onmouseout="this.style.background='rgba(74,222,128,0.08)'">
                                        <i class="bi bi-people"></i> Customers
                                    </a>
                                    <a href="{{ route('admin.agent.edit', $agent->id) }}"
                                        style="background:rgba(249,115,22,0.08);color:var(--orange);border:1px solid rgba(249,115,22,0.2);padding:5px 11px;border-radius:7px;font-size:0.75rem;text-decoration:none;display:inline-flex;align-items:center;gap:4px;transition:background .2s;"
                                        onmouseover="this.style.background='rgba(249,115,22,0.15)'"
                                        onmouseout="this.style.background='rgba(249,115,22,0.08)'">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.agent.delete', $agent->id) }}" method="POST"
                                          style="display:inline;" onsubmit="return confirm('Delete {{ $agent->name }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            style="background:rgba(248,113,113,0.08);color:#f87171;border:1px solid rgba(248,113,113,0.2);padding:5px 11px;border-radius:7px;font-size:0.75rem;cursor:pointer;display:inline-flex;align-items:center;gap:4px;transition:background .2s;font-family:'DM Sans',sans-serif;"
                                            onmouseover="this.style.background='rgba(248,113,113,0.15)'"
                                            onmouseout="this.style.background='rgba(248,113,113,0.08)'">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr id="emptyRow">
                            <td colspan="5" style="padding:48px;text-align:center;color:var(--text-3);">
                                <i class="bi bi-person-x" style="font-size:2rem;display:block;margin-bottom:8px;"></i>
                                No agents found. Create one to get started.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- No search results --}}
            <div id="noResults" style="display:none;padding:32px;text-align:center;color:var(--text-3);">
                <i class="bi bi-search" style="font-size:1.8rem;display:block;margin-bottom:8px;"></i>
                No agents match your search.
            </div>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
function searchAgents(q) {
    q = q.toLowerCase();
    const rows = document.querySelectorAll('.agent-row');
    let visible = 0;
    rows.forEach(row => {
        const match = row.dataset.name.includes(q) || row.dataset.email.includes(q);
        row.style.display = match ? '' : 'none';
        if (match) visible++;
    });
    document.getElementById('noResults').style.display = (visible === 0 && q) ? 'block' : 'none';
}
</script>
@endpush
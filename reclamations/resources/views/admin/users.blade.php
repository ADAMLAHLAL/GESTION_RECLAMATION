@extends('layouts.app')
@section('page-title', 'Gestion des Utilisateurs')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <p class="text-muted mb-0" style="font-size:0.875rem">{{ $users->total() }} utilisateur(s)</p>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Inscrit le</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td><span style="color:#94a3b8;font-size:0.8rem">{{ $user->id }}</span></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:32px;height:32px;border-radius:8px;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:0.75rem;flex-shrink:0">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <span style="font-weight:600;color:#0f172a">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td><span style="color:#64748b">{{ $user->email }}</span></td>
                    <td>
                        @php
                            $cls = ['client'=>'badge-client','agent'=>'badge-agent','admin'=>'badge-admin'];
                        @endphp
                        <span class="badge {{ $cls[$user->role] ?? 'badge-client' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td><span style="color:#94a3b8;font-size:0.82rem">{{ $user->created_at->format('d/m/Y') }}</span></td>
                    <td>
                        <form method="POST" action="{{ route('admin.users.role', $user) }}" class="d-flex gap-2">
                            @csrf @method('PATCH')
                            <select name="role" class="form-select form-select-sm w-auto">
                                <option value="client" {{ $user->role=='client'?'selected':'' }}>Client</option>
                                <option value="agent"  {{ $user->role=='agent'?'selected':'' }}>Agent</option>
                                <option value="admin"  {{ $user->role=='admin'?'selected':'' }}>Admin</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Changer</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $users->links() }}</div>
@endsection
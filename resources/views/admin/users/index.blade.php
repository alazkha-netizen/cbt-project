@extends('layouts.admin')

@section('title', 'Data Pengguna - Admin Wikrama Hotel')
@section('page-title', 'Data Pengguna')
@section('page-subtitle', 'Kelola akun tamu dan hak akses administrator')

@section('content')
<div class="space-y-6">

    <!-- Top Filter Bar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-3 flex-1">
            <div class="relative w-full sm:w-64">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama/email/no HP..."
                       class="w-full pl-9 pr-3 py-2 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-xs">
            </div>

            <select name="role" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-gray-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand-600">
                <option value="">Semua Role</option>
                <option value="admin" {{ $role == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="user" {{ $role == 'user' ? 'selected' : '' }}>User / Tamu</option>
            </select>

            @if($search || $role)
                <a href="{{ route('admin.users.index') }}" class="text-xs text-rose-600 font-bold hover:underline">
                    Reset
                </a>
            @endif
        </form>

        <span class="text-xs font-semibold text-slate-500">
            Total {{ $users->total() }} akun terdaftar
        </span>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-bold tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-6">Pengguna</th>
                        <th class="py-3.5 px-6">Nomor Telepon</th>
                        <th class="py-3.5 px-6 text-center">Hak Akses (Role)</th>
                        <th class="py-3.5 px-6 text-center">Jumlah Reservasi</th>
                        <th class="py-3.5 px-6">Bergabung Sejak</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $u)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-slate-100 font-bold text-slate-700 flex items-center justify-center text-xs">
                                        {{ strtoupper(substr($u->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900 text-sm">{{ $u->name }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $u->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-slate-600 font-mono">
                                {{ $u->phone ?: '-' }}
                            </td>
                            <td class="py-4 px-6 text-center">
                                @if($u->role === 'admin')
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <i class="fa-solid fa-crown text-[9px] mr-1"></i> Admin
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        <i class="fa-solid fa-user text-[9px] mr-1"></i> User / Tamu
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="font-bold text-slate-700">{{ $u->bookings_count }} Booking</span>
                            </td>
                            <td class="py-4 px-6 text-slate-500">
                                {{ $u->created_at ? $u->created_at->isoFormat('D MMMM Y') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                Tidak ada akun pengguna ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $users->links() }}
        </div>
    </div>

</div>
@endsection

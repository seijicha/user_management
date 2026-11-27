@extends('layouts.app')

@section('title', 'Registered Users')

@section('full_layout')
<div class="flex min-h-screen w-full flex-col md:flex-row">
    {{-- Left Sidebar --}}
    <aside class="flex w-full shrink-0 flex-col border-b border-slate-200 bg-white md:w-62 md:border-r md:border-b-0">
        <div class="flex h-[58px] items-center gap-3 border-b border-slate-100 px-4">
            <div class="flex h-8.5 w-8.5 shrink-0 items-center justify-center rounded-full border border-primary-border bg-primary-soft text-primary" aria-hidden="true">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <span class="text-[13px] font-bold text-primary">User Management</span>
        </div>

        <nav class="hidden flex-1 flex-col gap-4 px-3 py-3.5 md:flex" aria-label="Main navigation">
            <a href="{{ route('users.index') }}" class="flex items-center gap-2.5 rounded-lg bg-primary px-3.5 py-2.5 text-[13.5px] font-semibold text-white shadow-sm">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                <span>Registered Users</span>
            </a>
        </nav>
    </aside>

    {{-- Main Column --}}
    <div class="flex min-w-0 flex-1 flex-col">
        {{-- Top Primary Header Bar --}}
        <header class="flex h-[58px] items-center justify-between gap-4 bg-primary px-4 text-white md:px-7">
            <div class="text-[13px] font-semibold text-white">
                Registered Users
            </div>

            <div class="flex items-center gap-2.5">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex h-8.5 cursor-pointer items-center gap-1.5 rounded-lg border border-white/25 bg-white/15 px-3 text-[12.5px] font-semibold text-white transition hover:bg-white/25"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <polyline points="16 17 21 12 16 7"/>
                            <line x1="21" x2="9" y1="12" y2="12"/>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </header>

        {{-- Page Body --}}
        <main class="flex flex-col gap-5 px-4 py-5 md:px-7 md:py-7">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">Registered Users</h1>
                    <p class="mt-1 text-[13.5px] text-slate-500">
                        Welcome, {{ Auth::user()->name }}!
                    </p>
                </div>

                <div class="flex items-center gap-2.5">
                    <a
                        href="{{ route('users.index') }}"
                        class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-[13px] font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8"/>
                            <path d="M21 3v5h-5"/>
                        </svg>
                        <span>Refresh</span>
                    </a>
                </div>
            </div>

            {{-- Registered Users Panel --}}
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs" id="registered-users">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <h2 class="text-[15px] font-bold text-slate-900">List of Registered Users</h2>
                        <p class="mt-0.5 text-[12.5px] text-slate-500">Complete list of users registered in the system.</p>
                    </div>
                    <span class="whitespace-nowrap rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                        Page {{ $users->currentPage() }} of {{ $users->lastPage() }}
                    </span>
                </div>

                <div class="mt-2 w-full overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr class="border-b border-slate-200/80 text-[11px] font-semibold tracking-wider text-slate-500 uppercase">
                                <th class="px-3 py-3">ID</th>
                                <th class="px-3 py-3">Full Name</th>
                                <th class="px-3 py-3">Email Address</th>
                                <th class="px-3 py-3">Date Registered</th>
                                <th class="px-3 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-[13.5px] text-slate-700">
                            @forelse ($users as $user)
                                <tr class="transition hover:bg-slate-50">
                                    <td class="px-3 py-3.5 font-semibold text-slate-500 tabular-nums">#{{ $user->id }}</td>
                                    <td class="px-3 py-3.5 font-semibold text-slate-900">{{ $user->name }}</td>
                                    <td class="px-3 py-3.5 text-slate-600">{{ $user->email }}</td>
                                    <td class="px-3 py-3.5 whitespace-nowrap text-slate-500">{{ $user->created_at->format('M d, Y') }}</td>
                                    <td class="px-3 py-3.5">
                                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-[11.5px] font-semibold text-emerald-700">
                                            Active
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-3 py-7 text-center text-[13.5px] text-slate-500">
                                        No registered users found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-3.5">
                    <p class="text-[13px] text-slate-500">
                        Total users on this page: {{ $users->count() }}
                    </p>
                    <div>
                        {{ $users->links() }}
                    </div>
                </div>
            </section>
        </main>
    </div>
</div>
@endsection

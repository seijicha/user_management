@extends('layouts.app')

@section('title', 'Registered Users')
@section('body_class', 'dashboard-body')

@section('full_layout')
<div class="app-shell">
    {{-- Left Sidebar --}}
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-badge" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <div class="brand-text">
                <span class="brand-title">User Management</span>
            </div>
        </div>

        <nav class="sidebar-nav" aria-label="Main navigation">
            <a href="{{ route('users.index') }}" class="nav-primary-item active">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
    <div class="app-main">
        {{-- Top Emerald Header Bar --}}
        <header class="topbar">
            <div class="topbar-breadcrumb">
                <span class="crumb-current">Registered Users</span>
            </div>

            <div class="topbar-right">
                <form action="{{ route('logout') }}" method="POST" class="topbar-logout-form">
                    @csrf
                    <button type="submit" class="topbar-logout-btn">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
        <main class="main-content">
            <div class="page-header">
                <div>
                    <h1 class="page-title">Registered Users</h1>
                    <p class="page-subtitle">
                        Welcome, {{ Auth::user()->name }}!
                    </p>
                </div>

                <div class="page-actions">
                    <a href="{{ route('users.index') }}" class="btn-outline">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8"/>
                            <path d="M21 3v5h-5"/>
                        </svg>
                        <span>Refresh</span>
                    </a>
                </div>
            </div>

            {{-- Registered Users Panel --}}
            <section class="panel-card" id="registered-users">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">List of Registered Users</h2>
                        <p class="panel-subtitle">Complete list of users registered in the system.</p>
                    </div>
                    <span class="panel-pill">Page {{ $users->currentPage() }} of {{ $users->lastPage() }}</span>
                </div>

                <div class="table-responsive">
                    <table class="clean-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Full Name</th>
                                <th>Email Address</th>
                                <th>Date Registered</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td class="cell-id">#{{ $user->id }}</td>
                                    <td class="cell-name">{{ $user->name }}</td>
                                    <td class="cell-email">{{ $user->email }}</td>
                                    <td class="cell-date">{{ $user->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <span class="status-badge status-active">Active</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="cell-empty">
                                        No registered users found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="panel-footer">
                    <p class="total-users">
                        Total users on this page: {{ $users->count() }}
                    </p>
                    <div class="pagination">
                        {{ $users->links() }}
                    </div>
                </div>
            </section>
        </main>
    </div>
</div>
@endsection

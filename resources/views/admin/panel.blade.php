@extends('layouts.app')

@section('content')
<div class="admin-panel" style="max-width:1100px;margin:2rem auto;padding:2rem;background:#fff;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.08);">
    <nav style="margin-bottom:2rem;display:flex;gap:2rem;">
        <a href="{{ route('admin.orders') }}" style="font-weight:bold;color:#007bff;">Orders</a>
        <a href="{{ route('admin.contactMessages') }}" style="font-weight:bold;color:#007bff;">Contact Messages</a>
        <a href="{{ route('admin.products') }}" style="font-weight:bold;color:#007bff;">Products</a>
    </nav>
    @yield('admin_content')
</div>
@endsection

@extends('layouts.app')
@section('content')
<section class="container section narrow"><div class="section-heading"><div><span class="eyebrow">System alerts</span><h1>Notifications</h1></div><p class="muted">Opening this page marks notifications as read.</p></div><section class="panel notification-list">@forelse($notifications as $notification)<article class="notification"><span class="notification-dot {{ $notification->is_read ? 'read' : '' }}"></span><div><p>{{ $notification->message }}</p><small>{{ $notification->created_at->diffForHumans() }}</small></div></article>@empty<div class="empty-state compact"><p>You have no notifications yet.</p></div>@endforelse</section><div class="pagination">{{ $notifications->links() }}</div></section>
@endsection

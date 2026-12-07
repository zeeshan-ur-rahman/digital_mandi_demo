@extends('layouts.app')
@section('content')
    <section class="container section">
        <div class="section-heading">
            <div><span class="eyebrow">Administrator dashboard</span>
                <h1>Platform management</h1></div>
            <p class="muted">Approve or block accounts, monitor listings, and resolve complaints.</p></div>
        <div class="stat-grid">
            <div class="stat-card"><span>Total users</span><b>{{ $stats['users'] }}</b></div>
            <div class="stat-card"><span>Product listings</span><b>{{ $stats['products'] }}</b></div>
            <div class="stat-card"><span>Orders recorded</span><b>{{ $stats['orders'] }}</b></div>
            <div class="stat-card"><span>Open complaints</span><b>{{ $stats['openComplaints'] }}</b></div>
        </div>
        <section class="panel admin-section">
            <div class="panel-heading"><h2>Manage users</h2><span>{{ $users->total() }} account(s)</span></div>
            <div class="table-panel">
                <table>
                    <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>Location</th>
                        <th>Current status</th>
                        <th>Update</th>
                    </tr>
                    </thead>
                    <tbody>@foreach($users as $user)
                        <tr>
                            <td><b>{{ $user->full_name }}</b><small>{{ $user->email }}</small></td>
                            <td>{{ ucfirst($user->role) }}</td>
                            <td>{{ $user->city }}, {{ $user->province }}</td>
                            <td>
                                <span class="status {{ $user->account_status }}">{{ ucfirst($user->account_status) }}</span>
                            </td>
                            <td>
                                <form class="inline-form" method="POST" action="{{ route('admin.users.update', $user) }}">@csrf @method('PATCH')
                                    <select name="account_status">@foreach(['active','pending','suspended','blocked'] as $status)
                                            <option value="{{ $status }}" @selected($user->account_status === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach</select>
                                    <button>Save</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach</tbody>
                </table>
            </div>
            <div class="pagination">{{ $users->links() }}</div>
        </section>
        <section class="panel admin-section">
            <div class="panel-heading"><h2>Monitor product listings</h2><span>{{ $products->total() }} listing(s)</span>
            </div>
            <div class="table-panel">
                <table>
                    <thead>
                    <tr>
                        <th>Product</th>
                        <th>Farmer</th>
                        <th>Category</th>
                        <th>Stock</th>
                        <th>Listing status</th>
                        <th>Update</th>
                    </tr>
                    </thead>
                    <tbody>@foreach($products as $product)
                        <tr>
                            <td><b>{{ $product->product_name }}</b><small>{{ $product->location }}</small></td>
                            <td>{{ $product->farmerProfile->farm_name }}</td>
                            <td>{{ $product->category->category_name }}</td>
                            <td>{{ $product->quantity }} {{ $product->unit }}</td>
                            <td><span class="status {{ $product->status }}">{{ ucfirst($product->status) }}</span></td>
                            <td>
                                <form class="inline-form" method="POST" action="{{ route('admin.products.update', $product) }}">@csrf @method('PATCH')
                                    <select name="status">@foreach(['available','unavailable','blocked'] as $status)
                                            <option value="{{ $status }}" @selected($product->status === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach</select>
                                    <button>Save</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach</tbody>
                </table>
            </div>
            <div class="pagination">{{ $products->links() }}</div>
        </section>
        <section class="panel admin-section">
            <div class="panel-heading"><h2>Manage complaints & disputes</h2>
                <span>{{ $complaints->total() }} complaint(s)</span></div>@forelse($complaints as $complaint)
                <article class="complaint admin-complaint">
                    <div><b>#{{ $complaint->complaint_id }} · {{ $complaint->subject }}</b>
                        <p>From {{ $complaint->user->full_name }}: {{ $complaint->description }}</p></div>
                    <form method="POST" action="{{ route('admin.complaints.update', $complaint) }}">@csrf @method('PATCH')
                        <select name="status">@foreach(['open','in_review','resolved','rejected'] as $status)
                                <option value="{{ $status }}" @selected($complaint->status === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                            @endforeach
                        </select><input name="admin_note" value="{{ $complaint->admin_note }}" placeholder="Administrator note">
                        <button>Update</button>
                    </form>
                </article>
            @empty
                <p class="muted">There are no complaints to manage.</p>
            @endforelse
            <div class="pagination">{{ $complaints->links() }}</div>
        </section>
    </section>
@endsection

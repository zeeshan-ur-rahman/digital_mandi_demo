<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'stats' => [
                'users' => User::count(),
                'products' => Product::count(),
                'orders' => Order::count(),
                'openComplaints' => Complaint::whereIn('status', ['open', 'in_review'])->count(),
            ],
            'users' => User::latest('user_id')->paginate(10, ['*'], 'users_page'),
            'products' => Product::with(['category', 'farmerProfile.user'])->latest('product_id')->paginate(10, ['*'], 'products_page'),
            'complaints' => Complaint::with('user')->latest('complaint_id')->paginate(10, ['*'], 'complaints_page'),
        ]);
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate(['account_status' => ['required', 'in:pending,active,suspended,blocked']]);
        if ($user->user_id === $request->user()->user_id && $data['account_status'] !== 'active') {
            return back()->withErrors(['account_status' => 'You cannot suspend or block your own administrator account.']);
        }
        $user->update($data);
        Notification::create(['user_id' => $user->user_id, 'message' => 'Your account status is now '.ucfirst($data['account_status']).'.']);
        return back()->with('success', 'User account status updated.');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $data = $request->validate(['status' => ['required', 'in:available,unavailable,blocked']]);
        $product->load('farmerProfile.user');
        $product->update($data);
        Notification::create([
            'user_id' => $product->farmerProfile->user_id,
            'message' => 'Your product “'.$product->product_name.'” is now '.str_replace('_', ' ', $data['status']).'.',
        ]);
        return back()->with('success', 'Product listing status updated.');
    }

    public function updateComplaint(Request $request, Complaint $complaint)
    {
        $data = $request->validate([
            'status' => ['required', 'in:open,in_review,resolved,rejected'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);
        $complaint->update($data);
        Notification::create([
            'user_id' => $complaint->user_id,
            'message' => 'Your complaint #'.$complaint->complaint_id.' is now '.str_replace('_', ' ', $data['status']).'.',
        ]);
        return back()->with('success', 'Complaint updated and the user was notified.');
    }
}

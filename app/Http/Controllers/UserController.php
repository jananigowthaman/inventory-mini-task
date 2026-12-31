<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\BillingCounter;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $role = trim((string) $request->query('role', ''));

        $users = User::query()
            ->with('billingCounter')
            ->withCount('orders')
            ->withSum('orders as total_sales', 'grand_total')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($role !== '', fn ($q) => $q->where('role', $role))
            ->orderByRaw("CASE role WHEN 'superadmin' THEN 1 WHEN 'manager' THEN 2 ELSE 3 END")
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('users.index', compact('users', 'search', 'role'));
    }

    public function create(): View
    {
        $roles = User::roles();
        $counters = BillingCounter::orderByDesc('is_active')->orderBy('name')->get();

        return view('users.create', compact('roles', 'counters'));
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $user = User::create($data);

        return redirect()
            ->route('users.show', $user)
            ->with('success', "User '{$user->name}' ({$user->roleLabel()}) created successfully.");
    }

    public function show(User $user): View
    {
        $user->load('billingCounter');
        $orders = $user->orders()
            ->with(['customer', 'billingCounter'])
            ->withCount('items')
            ->latest('created_at')
            ->latest('id')
            ->paginate(10);

        $stats = [
            'total_orders' => $user->orders()->count(),
            'total_sales' => (string) ($user->orders()->sum('grand_total') ?? '0.00'),
        ];

        return view('users.show', compact('user', 'orders', 'stats'));
    }

    public function edit(User $user): View
    {
        $roles = User::roles();
        $counters = BillingCounter::orderByDesc('is_active')->orderBy('name')->get();

        return view('users.edit', compact('user', 'roles', 'counters'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if (empty($data['password'])) {
            unset($data['password']);
        }

        // Prevent superadmin from accidentally deactivating their own account.
        if ($user->id === $request->user()->id) {
            $data['is_active'] = true;
            $data['role'] = $user->role;
        } else {
            $data['is_active'] = $request->boolean('is_active');
        }

        $user->update($data);

        return redirect()
            ->route('users.show', $user)
            ->with('success', "User '{$user->name}' updated successfully.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot delete your own logged-in account.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', "User '{$name}' deleted successfully. Any historical orders they billed remain preserved.");
    }
}

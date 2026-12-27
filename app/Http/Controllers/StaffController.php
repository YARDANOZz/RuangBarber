<?php

namespace App\Http\Controllers;

use App\Http\Requests\StaffRequest;
use App\Models\Role;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(Request $request): View
    {
        $query = Staff::query()->with('user');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('staff_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('username', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $staff = $query->orderBy('staff_name')->paginate(10)->withQueryString();

        $counts = [
            'total' => Staff::count(),
            'active' => Staff::where('status', 'active')->count(),
            'inactive' => Staff::where('status', 'inactive')->count(),
            'with_account' => User::whereNotNull('id_staff')->count(),
        ];

        return view('master-data.staff.index', compact('staff', 'counts'));
    }

    public function create(): View
    {
        return view('master-data.staff.form', [
            'staff' => new Staff(['status' => 'active', 'position' => 'Kapster']),
            'mode' => 'create',
        ]);
    }

    public function store(StaffRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request) {
            $staff = Staff::create([
                'staff_name' => $data['staff_name'],
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'position' => $data['position'],
                'status' => $data['status'],
            ]);

            if ($request->boolean('create_account')) {
                $role = Role::where('role_name', 'kapster')->firstOrFail();

                User::create([
                    'id_role' => $role->id_role,
                    'id_staff' => $staff->id_staff,
                    'username' => $data['username'],
                    'password_hash' => $data['password'],
                    'full_name' => $staff->staff_name,
                ]);
            }
        });

        return redirect()->route('staff.index')->with('success', 'Data staf berhasil ditambahkan.');
    }

    public function edit(Staff $staff): View
    {
        $staff->load('user');

        return view('master-data.staff.form', [
            'staff' => $staff,
            'mode' => 'edit',
        ]);
    }

    public function update(StaffRequest $request, Staff $staff): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $staff, $request) {
            $staff->update([
                'staff_name' => $data['staff_name'],
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'position' => $data['position'],
                'status' => $data['status'],
            ]);

            if ($request->boolean('create_account')) {
                $account = User::where('id_staff', $staff->id_staff)->first();

                if ($account) {
                    $account->username = $data['username'];
                    $account->full_name = $staff->staff_name;

                    if (! empty($data['password'])) {
                        $account->password_hash = $data['password'];
                    }

                    $account->save();
                } else {
                    $role = Role::where('role_name', 'kapster')->firstOrFail();

                    User::create([
                        'id_role' => $role->id_role,
                        'id_staff' => $staff->id_staff,
                        'username' => $data['username'],
                        'password_hash' => $data['password'],
                        'full_name' => $staff->staff_name,
                    ]);
                }
            }
        });

        return redirect()->route('staff.index')->with('success', 'Data staf berhasil diperbarui.');
    }

    public function destroy(Staff $staff): RedirectResponse
    {
        $staff->delete();

        return redirect()->route('staff.index')->with('success', 'Data staf berhasil dihapus. Akun login terkait otomatis tidak dapat digunakan.');
    }
}

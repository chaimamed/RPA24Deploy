<?php

namespace App\Http\Controllers\Web\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AppLog;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Models\Product;
use App\Models\Pack;
use Illuminate\Support\Facades\DB;

class SuperAdminDashboardController extends Controller
{
    public function index()
    {
        // Admins are users where users.role = 'admin'
        $admins = User::where('role', 'admin')
            ->orderByDesc('id')
            ->paginate(20, ['*'], 'admins_page');

        // Candidates for promotion: not admin or superadmin
        $users = User::whereNotIn('role', ['admin','superadmin'])
            ->orderBy('email')
            ->get();

        $productsForPricing = Product::with('packs')->orderBy('name')->get();

        return view('superadmin.dashboard', compact('admins','users','productsForPricing'));
    }

    public function createAdmin(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required','string','max:100'],
            'last_name'  => ['required','string','max:100'],
            'email'      => ['required','email','unique:users,email'],
            'password'   => ['required','string','min:8'],
        ]);

        $u = User::create([
            'first_name'        => $data['first_name'],
            'last_name'         => $data['last_name'],
            'email'             => $data['email'],
            'password'          => bcrypt($data['password']),
            'role'              => 'admin',
            'email_verified_at' => now(),
        ]);

        \log_event('superadmin.admins.create', [
            'created_admin_id' => $u->id,
            'email'            => $u->email,
        ]);

        return back()->with('success','Admin created.');
    }

    public function deleteAdmin(User $user)
    {
        if ($user->role !== 'admin') {
            return back()->with('error','Not an admin.');
        }

        $email = $user->email;
        $id    = $user->id;
        $user->delete();

        \log_event('superadmin.admins.delete', [
            'deleted_admin_id' => $id,
            'email'            => $email,
        ]);

        return back()->with('success','Admin deleted.');
    }

    public function promoteUserToAdmin(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required','integer','exists:users,id'],
        ]);

        $u = User::findOrFail($data['user_id']);
        $u->role = 'admin';
        $u->save();

        \log_event('superadmin.admins.promote', [
            'user_id' => $u->id,
            'email'   => $u->email,
        ]);

        return back()->with('success', "{$u->email} is now an admin.");
    }

    public function exportUsersCsv(): StreamedResponse
    {
        $filename = 'users_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['id','first_name','last_name','email','role','created_at']);

            \App\Models\User::orderBy('id')
                ->chunk(500, function ($chunk) use ($out) {
                    foreach ($chunk as $u) {
                        fputcsv($out, [
                            $u->id,
                            $u->first_name,
                            $u->last_name,
                            $u->email,
                            $u->role,
                            optional($u->created_at)->format('Y-m-d H:i:s'),
                        ]);
                    }
                });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function exportLogsCsv(): StreamedResponse
    {
        $filename = 'logs_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            // header row
            fputcsv($out, ['id','created_at','actor_email','level','action','message']);

            // cursor = low-memory + safer in stream callbacks
            AppLog::with('actor')->orderBy('id')->cursor()->each(function ($log) use ($out) {
                fputcsv($out, [
                    $log->id,
                    optional($log->created_at)->format('Y-m-d H:i:s'),
                    optional($log->actor)->email,
                    $log->level,
                    $log->action,
                    $log->message,
                ]);
            });

            fflush($out);
            fclose($out);
        }, $filename, [
            'Content-Type'  => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
        ]);
    }

    public function updateRights(Request $request, \App\Models\User $user)
    {
        abort_unless(auth()->user()->role === 'superadmin', 403);
        if ($user->role !== 'admin') return back()->with('error','Target must be an admin.');

        $data = $request->validate([
            // booleans for all admin capabilities
            'manage_users'        => ['nullable','boolean'],
            'manage_requests'     => ['nullable','boolean'],
            'manage_logs'         => ['nullable','boolean'],
            'manage_pc_changes'   => ['nullable','boolean'],
            'manage_accounting'   => ['nullable','boolean'], // NEW
            'manage_expenses'     => ['nullable','boolean'], // NEW
            // partner share
            'partner_percentage'  => ['nullable','integer','min:0','max:100'],
        ]);

        $keys = [
            'manage_users','manage_requests','manage_logs','manage_pc_changes',
            'manage_accounting','manage_expenses',
        ];

        $rights = [];
        foreach ($keys as $k) {
            if ($request->boolean($k)) { $rights[$k] = true; }
        }

        $user->rights = $rights;
        if ($request->filled('partner_percentage')) {
            $user->partner_percentage = (int) $request->input('partner_percentage', 0);
        }
        $user->save();

        return back()->with('success','Rights updated.');
    }

    public function updatePackPrices(Request $request)
    {
        abort_unless(auth()->user()->role === 'superadmin', 403);

        $data = $request->validate([
            'packs'   => ['required','array'],
            'packs.*' => ['nullable','integer','min:0'], // price_monthly_dzd
        ]);

        $pairs = collect($data['packs'])->filter(fn($v) => $v !== null);
        if ($pairs->isEmpty()) {
            return back()->with('error','No price changes submitted.');
        }

        $packs = Pack::whereIn('id', $pairs->keys())->get()->keyBy('id');

        DB::transaction(function () use ($pairs, $packs) {
            foreach ($pairs as $id => $price) {
                if (!isset($packs[$id])) continue;
                $pack = $packs[$id];
                $old  = (int) $pack->price_monthly_dzd;
                $new  = (int) $price;
                if ($old === $new) continue;

                $pack->price_monthly_dzd = $new;
                $pack->save();

                \log_event('superadmin.pack.price_updated', [
                    'pack_id' => $pack->id,
                    'product' => optional($pack->product)->name,
                    'pack'    => $pack->name,
                    'old'     => $old,
                    'new'     => $new,
                ]);
            }
        });

        return back()->with('success','Pack prices updated.');
    }
}
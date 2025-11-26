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
use Illuminate\Support\Str;
use App\Models\Module as ModuleModel; 
use Illuminate\Validation\Rule;
use App\Models\AppVersion;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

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

        $products = Product::with('packs')->orderBy('name')->get();
        $modules = ModuleModel::with('product')->orderBy('name')->get();
        $packs = Pack::with('product','modules')->orderBy('name')->get();
        $appVersions = AppVersion::orderByDesc('released_at')->get();

        return view('superadmin.dashboard', compact('admins','users','products','modules', 'packs', 'appVersions'));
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

    // Create product
    public function createProduct(Request $request)
    {
        abort_unless(auth()->user()->role === 'superadmin', 403);

        $data = $request->validate([
            'name' => ['required','string','max:191'],
            'slug' => ['nullable','string','max:191','unique:products,slug'],
        ]);

        $slug = $data['slug'] ?? Str::slug($data['name']);
        // ensure uniqueness if auto-generated
        $base = $slug;
        $i = 1;
        while (\App\Models\Product::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        $p = \App\Models\Product::create([
            'name' => $data['name'],
            'slug' => $slug,
        ]);

        \log_event('superadmin.product.create', [
            'product_id' => $p->id,
            'name'       => $p->name,
            'slug'       => $p->slug,
        ]);

        return back()->with('success','Product created.');
    }

    // Update product
    public function updateProduct(Request $request, \App\Models\Product $product)
    {
        abort_unless(auth()->user()->role === 'superadmin', 403);

        $data = $request->validate([
            'name' => ['required','string','max:191'],
            'slug' => ['nullable','string','max:191','unique:products,slug,'.$product->id],
        ]);

        $old = ['name' => $product->name, 'slug' => $product->slug];

        $product->name = $data['name'];
        if ($request->filled('slug')) {
            $product->slug = $data['slug'];
        } else {
            // if slug cleared, regenerate from name (and ensure unique)
            $candidate = Str::slug($data['name']);
            $base = $candidate;
            $i = 1;
            while (\App\Models\Product::where('slug', $candidate)->where('id','<>',$product->id)->exists()) {
                $candidate = $base . '-' . $i++;
            }
            $product->slug = $candidate;
        }
        $product->save();

        \log_event('superadmin.product.updated', [
            'product_id' => $product->id,
            'old'        => $old,
            'new'        => ['name' => $product->name, 'slug' => $product->slug],
        ]);

        return back()->with('success','Product updated.');
    }

    // Delete product
    public function deleteProduct(\App\Models\Product $product)
    {
        abort_unless(auth()->user()->role === 'superadmin', 403);

        $id = $product->id;
        $name = $product->name;
        $slug = $product->slug;

        // deleting product will cascade delete packs/modules due to foreign keys
        $product->delete();

        \log_event('superadmin.product.deleted', [
            'product_id' => $id,
            'name'       => $name,
            'slug'       => $slug,
        ]);

        return back()->with('success','Product deleted.');
    }

    // Create module
    public function createModule(Request $request)
    {
        abort_unless(auth()->user()->role === 'superadmin', 403);

        $data = $request->validate([
            'name'       => ['required','string','max:191'],
            'slug'       => ['nullable','string','max:191','unique:modules,slug'],
            'product_id' => ['required','integer','exists:products,id'],
        ]);

        $slug = $data['slug'] ?? Str::slug($data['name']);
        $base = $slug;
        $i = 1;
        while (Module::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        $m = Module::create([
            'product_id' => $data['product_id'],
            'name'       => $data['name'],
            'slug'       => $slug,
        ]);

        \log_event('superadmin.module.create', [
            'module_id'  => $m->id,
            'name'       => $m->name,
            'slug'       => $m->slug,
            'product_id' => $m->product_id,
        ]);

        return back()->with('success','Module created.');
    }

    // Update module
    public function updateModule(Request $request, Module $module)
    {
        abort_unless(auth()->user()->role === 'superadmin', 403);

        $data = $request->validate([
            'name'       => ['required','string','max:191'],
            'slug'       => ['nullable','string','max:191','unique:modules,slug,'.$module->id],
            'product_id' => ['required','integer','exists:products,id'],
        ]);

        $old = ['name' => $module->name, 'slug' => $module->slug, 'product_id' => $module->product_id];

        $module->name = $data['name'];
        $module->product_id = $data['product_id'];

        if ($request->filled('slug')) {
            $module->slug = $data['slug'];
        } else {
            $candidate = Str::slug($data['name']);
            $base = $candidate;
            $i = 1;
            while (Module::where('slug', $candidate)->where('id','<>',$module->id)->exists()) {
                $candidate = $base . '-' . $i++;
            }
            $module->slug = $candidate;
        }

        $module->save();

        \log_event('superadmin.module.updated', [
            'module_id' => $module->id,
            'old'       => $old,
            'new'       => ['name'=>$module->name, 'slug'=>$module->slug, 'product_id'=>$module->product_id],
        ]);

        return back()->with('success','Module updated.');
    }

    // Delete module
    public function deleteModule(Module $module)
    {
        abort_unless(auth()->user()->role === 'superadmin', 403);

        $id = $module->id;
        $name = $module->name;
        $slug = $module->slug;
        $productId = $module->product_id;

        $module->delete();

        \log_event('superadmin.module.deleted', [
            'module_id'  => $id,
            'name'       => $name,
            'slug'       => $slug,
            'product_id' => $productId,
        ]);

        return back()->with('success','Module deleted.');
    }

    // Create pack
    public function createPack(Request $request)
    {
        abort_unless(auth()->user()->role === 'superadmin', 403);

        $data = $request->validate([
            'name' => ['required','string','max:191'],
            'slug' => ['nullable','string','max:191'],
            'product_id' => ['required','integer','exists:products,id'],
            'price_monthly_dzd' => ['nullable','integer','min:0'],
            'modules' => ['nullable','array'],
            'modules.*' => ['integer','exists:modules,id'],
        ]);

        // enforce slug uniqueness per product
        $slug = $data['slug'] ?? Str::slug($data['name']);
        $base = $slug;
        $i = 1;
        while (Pack::where('product_id', $data['product_id'])->where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        $pack = Pack::create([
            'product_id' => $data['product_id'],
            'name' => $data['name'],
            'slug' => $slug,
            'price_monthly_dzd' => (int) ($data['price_monthly_dzd'] ?? 0),
        ]);

        // attach modules if any
        if (!empty($data['modules'])) {
            $pack->modules()->sync($data['modules']);
        }

        \log_event('superadmin.pack.create', [
            'pack_id' => $pack->id,
            'name' => $pack->name,
            'slug' => $pack->slug,
            'product_id' => $pack->product_id,
            'modules' => $data['modules'] ?? [],
        ]);

        return back()->with('success','Pack created.');
    }

    // Update pack
    public function updatePack(Request $request, Pack $pack)
    {
        abort_unless(auth()->user()->role === 'superadmin', 403);

        $data = $request->validate([
            'name' => ['required','string','max:191'],
            'slug' => ['nullable','string','max:191'],
            'product_id' => ['required','integer','exists:products,id'],
            'price_monthly_dzd' => ['nullable','integer','min:0'],
            'modules' => ['nullable','array'],
            'modules.*' => ['integer','exists:modules,id'],
        ]);

        $old = ['name'=>$pack->name,'slug'=>$pack->slug,'product_id'=>$pack->product_id,'price'=>$pack->price_monthly_dzd];

        // Handle slug uniqueness per product, account for product change
        if ($request->filled('slug')) {
            $candidate = $data['slug'];
            // ensure unique under the chosen product
            $base = $candidate;
            $i = 1;
            while (Pack::where('product_id', $data['product_id'])->where('slug', $candidate)->where('id','<>',$pack->id)->exists()) {
                $candidate = $base . '-' . $i++;
            }
            $pack->slug = $candidate;
        } else {
            $candidate = Str::slug($data['name']);
            $base = $candidate;
            $i = 1;
            while (Pack::where('product_id', $data['product_id'])->where('slug', $candidate)->where('id','<>',$pack->id)->exists()) {
                $candidate = $base . '-' . $i++;
            }
            $pack->slug = $candidate;
        }

        $pack->name = $data['name'];
        $pack->product_id = $data['product_id'];
        $pack->price_monthly_dzd = (int) ($data['price_monthly_dzd'] ?? 0);
        $pack->save();

        // sync modules (if modules present; if no modules array passed we'll detach all)
        if (array_key_exists('modules', $data)) {
            $pack->modules()->sync($data['modules'] ?: []);
        }

        \log_event('superadmin.pack.updated', [
            'pack_id' => $pack->id,
            'old' => $old,
            'new' => ['name'=>$pack->name,'slug'=>$pack->slug,'product_id'=>$pack->product_id,'price'=>$pack->price_monthly_dzd,'modules'=> $data['modules'] ?? []],
        ]);

        return back()->with('success','Pack updated.');
    }

    // Delete pack
    public function deletePack(Pack $pack)
    {
        abort_unless(auth()->user()->role === 'superadmin', 403);

        $id = $pack->id;
        $name = $pack->name;
        $slug = $pack->slug;
        $prod = $pack->product_id;

        // pack->modules pivot rows will be removed by cascade (module_pack uses cascadeOnDelete on pack_id),
        // if you have other dependent records make sure your DB is configured appropriately.
        $pack->delete();

        \log_event('superadmin.pack.deleted', [
            'pack_id' => $id,
            'name' => $name,
            'slug' => $slug,
            'product_id' => $prod,
        ]);

        return back()->with('success','Pack deleted.');
    }

    // Create app version
    public function createAppVersion(Request $request)
    {
        abort_unless(auth()->user()->role === 'superadmin', 403);

        $data = $request->validate([
            'version' => ['required','string','max:191'],
            'app_name' => ['required','string','max:191'],
            'product_display_name' => ['nullable','string','max:255'],
            'product_description' => ['nullable','string'],
            'changelog' => ['nullable','string'], // textarea lines
            'file' => ['nullable','file','max:51200'], // max 50 MB (value is KB)
            'is_stable' => ['nullable','boolean'],
        ]);

        // prepare changelog as array (split by newline, trim empty lines)
        $changelog = [];
        if (!empty($data['changelog'])) {
            $lines = preg_split("/\r\n|\n|\r/", $data['changelog']);
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line !== '') $changelog[] = $line;
            }
        }

        // Handle uploaded file (store under public/downloads)
        $storedFilename = null;
        $fileSize = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $original = $file->getClientOriginalName();

            $targetDir = public_path('downloads');
            if (!file_exists($targetDir)) {
                @mkdir($targetDir, 0755, true);
            }

            $candidate = $original;
            $pathCandidate = $targetDir . DIRECTORY_SEPARATOR . $candidate;
            if (file_exists($pathCandidate)) {
                $ext = pathinfo($original, PATHINFO_EXTENSION);
                $nameOnly = pathinfo($original, PATHINFO_FILENAME);
                $candidate = $nameOnly . '-' . time() . ($ext ? '.' . $ext : '');
                $pathCandidate = $targetDir . DIRECTORY_SEPARATOR . $candidate;
            }

            try {
                $file->move($targetDir, $candidate);
                $storedFilename = $candidate;
                $fileSize = $file->getSize(); // bytes
            } catch (\Throwable $e) {
                \Log::warning('Failed to move uploaded app version file to public/downloads: '.$e->getMessage(), [
                    'original' => $original,
                    'candidate' => $candidate,
                ]);
                // do not fail the entire request — keep $storedFilename null
            }
        }

        $av = AppVersion::create([
            'version' => $data['version'],
            'app_name' => $data['app_name'],
            'product_display_name' => $data['product_display_name'] ?? null,
            'product_description' => $data['product_description'] ?? null,
            'changelog' => $changelog,
            'file_path' => $storedFilename, // filename in public/downloads
            'file_size' => $fileSize !== null ? (int)$fileSize : null,
            'released_at' => now(), // always use server time
            'is_stable' => $request->boolean('is_stable'),
        ]);

        \log_event('superadmin.appversion.create', [
            'app_version_id' => $av->id,
            'version' => $av->version,
            'app_name' => $av->app_name,
        ]);

        return back()->with('success','App version created.');
    }

    // Update app version
    public function updateAppVersion(Request $request, AppVersion $appVersion)
    {
        abort_unless(auth()->user()->role === 'superadmin', 403);

        $data = $request->validate([
            'version' => ['required','string','max:191'],
            'app_name' => ['required','string','max:191'],
            'product_display_name' => ['nullable','string','max:255'],
            'product_description' => ['nullable','string'],
            'changelog' => ['nullable','string'],
            'file' => ['nullable','file','max:51200'], // optional new upload
            'is_stable' => ['nullable','boolean'],
        ]);

        $old = [
            'version' => $appVersion->version,
            'app_name' => $appVersion->app_name,
            'released_at' => optional($appVersion->released_at)->toDateTimeString(),
            'file_path' => $appVersion->file_path,
        ];

        // prepare changelog array
        $changelog = [];
        if (!empty($data['changelog'])) {
            $lines = preg_split("/\r\n|\n|\r/", $data['changelog']);
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line !== '') $changelog[] = $line;
            }
        }

        // If a new file uploaded, store it under public/downloads and delete old file if present
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $original = $file->getClientOriginalName();

            $targetDir = public_path('downloads');
            if (!file_exists($targetDir)) {
                @mkdir($targetDir, 0755, true);
            }

            $candidate = $original;
            $pathCandidate = $targetDir . DIRECTORY_SEPARATOR . $candidate;
            if (file_exists($pathCandidate)) {
                $ext = pathinfo($original, PATHINFO_EXTENSION);
                $nameOnly = pathinfo($original, PATHINFO_FILENAME);
                $candidate = $nameOnly . '-' . time() . ($ext ? '.' . $ext : '');
                $pathCandidate = $targetDir . DIRECTORY_SEPARATOR . $candidate;
            }

            try {
                $file->move($targetDir, $candidate);

                // delete previous file if it exists and we have a previous filename
                if (!empty($appVersion->file_path)) {
                    $oldPath = $targetDir . DIRECTORY_SEPARATOR . $appVersion->file_path;
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }

                $appVersion->file_path = $candidate;
                $appVersion->file_size = (int)$file->getSize();
            } catch (\Throwable $e) {
                \Log::warning('Failed to move uploaded app version file to public/downloads: '.$e->getMessage(), [
                    'original' => $original,
                    'candidate' => $candidate,
                    'app_version_id' => $appVersion->id,
                ]);
                // keep existing file_path/file_size if move failed
            }
        }

        $appVersion->version = $data['version'];
        $appVersion->app_name = $data['app_name'];
        $appVersion->product_display_name = $data['product_display_name'] ?? null;
        $appVersion->product_description = $data['product_description'] ?? null;
        $appVersion->changelog = $changelog;
        // set released_at to now() on update as requested (date of sending the request)
        $appVersion->released_at = now();
        $appVersion->is_stable = $request->boolean('is_stable');
        $appVersion->save();

        \log_event('superadmin.appversion.updated', [
            'app_version_id' => $appVersion->id,
            'old' => $old,
            'new' => ['version'=>$appVersion->version,'app_name'=>$appVersion->app_name],
        ]);

        return back()->with('success','App version updated.');
    }
    // Delete app version
    public function deleteAppVersion(AppVersion $appVersion)
    {
        abort_unless(auth()->user()->role === 'superadmin', 403);

        $id = $appVersion->id;
        $version = $appVersion->version;
        $app = $appVersion->app_name;

        $appVersion->delete();

        \log_event('superadmin.appversion.deleted', [
            'app_version_id' => $id,
            'version' => $version,
            'app_name' => $app,
        ]);

        return back()->with('success','App version deleted.');
    }


}
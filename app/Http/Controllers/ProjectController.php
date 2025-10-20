<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): View
    {
        $this->authorize('view-projects');
        $search = $request->input('search');
        $projects = Project::with('user')
            ->when($search, fn($query, $s) => $query->where('nama_produk', 'like', "%{$s}%"))
            ->latest()
            ->paginate(10);
        return view('pages.project.index', compact('projects'));
    }

    public function create(): View
    {
        $this->authorize('create-projects');
        $customers = Customer::orderBy('name')->get();
        $products = Product::where('status', 'active')->orderBy('name')->get(); // Ambil produk aktif
        return view('pages.project.create', compact('customers', 'products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create-projects');

        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'harga_jual_costumer' => ['required', 'numeric', 'min:0'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string'],
            'priority_status' => ['nullable', 'string', 'max:255'],
            'categories' => ['nullable', 'string', 'max:255'],
            'preview_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'attached_files.*' => ['nullable', 'file', 'max:5120'],
            // Validasi untuk status dan progress DIHAPUS dari sini
        ]);

        $validated['user_id'] = auth()->id();
        $project = Project::create($validated);
        $product = Product::find($validated['product_id']);
        
        // Nilai default untuk status dan progress akan otomatis diisi oleh database
        // sesuai skema migrasi kita ('Not Started' dan 0)

        if ($request->hasFile('preview_image')) {
            $validated['preview_image'] = $request->file('preview_image')->store('project_previews', 'public');
        }

        if ($request->hasFile('attached_files')) {
            $filePaths = [];
            foreach ($request->file('attached_files') as $file) {
                $filePaths[] = $file->store('project_attachments', 'public');
            }
            $validated['attached_files'] = json_encode($filePaths);
        }

        if ($product) {
            $product->adjustStock(1, 'out', "Penjualan via Proyek #{$project->id}");
        }

        if ($request->filled('customer_name')) {
            // Cari customer berdasarkan nama, jika tidak ada, buat baru.
            $customer = Customer::firstOrCreate(
                ['name' => $request->customer_name]
            );
            // Simpan ID customer yang ditemukan atau baru dibuat.
            $validated['customer_id'] = $customer->id;
        }

        Project::create($validated);

        return redirect()->route('projects.index')->with('success', 'Proyek baru berhasil ditambahkan.');
    }
    
    public function show(Project $project): View
    {
        $this->authorize('view-projects');
        $project->load('user', 'tasks'); // Muat juga relasi tasks
        $averageProjectProgress = Project::whereIn('status', ['In Progress', 'Pending'])
                                     ->avg('progress');
        return view('pages.project.show', [
            'project' => $project,
            'averageProjectProgress' => round($averageProjectProgress ?? 0) // Kirim data ke view, bulatkan, dan beri nilai default 0
        ]);
    }

    public function edit(Project $project): View
    {
        $this->authorize('edit-projects');
        $customers = Customer::orderBy('name')->get();
        $products = Product::where('status', 'active')->orderBy('name')->get();
        return view('pages.project.edit', compact('project', 'customers', 'products'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $this->authorize('edit-projects');

        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'harga_jual_costumer' => ['required', 'numeric', 'min:0'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string'],
            'priority_status' => ['nullable', 'string', 'max:255'],
            'categories' => ['nullable', 'string', 'max:255'],
            'preview_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'attached_files.*' => ['nullable', 'file', 'max:5120'],
            // Validasi untuk status dan progress DIHAPUS dari sini
        ]);

        if ($request->hasFile('preview_image')) {
            if ($project->preview_image) { Storage::disk('public')->delete($project->preview_image); }
            $validated['preview_image'] = $request->file('preview_image')->store('project_previews', 'public');
        }

        if ($request->hasFile('attached_files')) {
             if ($project->attached_files) {
                foreach (json_decode($project->attached_files) as $oldFile) { Storage::disk('public')->delete($oldFile); }
            }
            $filePaths = [];
            foreach ($request->file('attached_files') as $file) {
                $filePaths[] = $file->store('project_attachments', 'public');
            }
            $validated['attached_files'] = json_encode($filePaths);
        }

        if ($request->filled('customer_name')) {
            $customer = Customer::firstOrCreate(
                ['name' => $request->customer_name]
            );
            $validated['customer_id'] = $customer->id;
        } else {
            // Jika input nama customer dikosongkan, hapus relasinya
            $validated['customer_id'] = null;
        }

        // Method update hanya akan memperbarui field yang ada di $validated
        // Status dan Progress tidak akan tersentuh, sehingga aman.
        $project->update($validated);

        return redirect()->route('projects.index')->with('success', 'Data proyek berhasil diperbarui.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->authorize('delete-projects');
        if ($project->preview_image) { Storage::disk('public')->delete($project->preview_image); }
        if ($project->attached_files) {
            foreach (json_decode($project->attached_files) as $file) { Storage::disk('public')->delete($file); }
        }
        
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Proyek berhasil dihapus.');
    }

    public function addAttachments(Request $request, Project $project): RedirectResponse
    {
        // Otorisasi: Hanya user yang bisa mengedit proyek yang bisa menambah lampiran
        $this->authorize('edit-projects');

        $request->validate([
            'attached_files' => 'required|array', // Pastikan input adalah array
            'attached_files.*' => ['required', 'file', 'max:5120'], // Validasi setiap file (max 5MB)
        ]);

        // Ambil path file yang sudah ada, atau buat array kosong jika belum ada
        $existingFiles = json_decode($project->attached_files, true) ?? [];
        $newFilePaths = [];

        // Loop dan simpan setiap file baru
        foreach ($request->file('attached_files') as $file) {
            $newFilePaths[] = $file->store('project_attachments', 'public');
        }

        // Gabungkan file lama dengan file baru
        $allFiles = array_merge($existingFiles, $newFilePaths);

        // Simpan kembali ke database sebagai JSON
        $project->update([
            'attached_files' => json_encode($allFiles)
        ]);

        return back()->with('success', 'Lampiran baru berhasil ditambahkan.');
    }
}
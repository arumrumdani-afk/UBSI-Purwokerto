<?php

namespace App\Http\Controllers;

use App\Models\{Category, Post, Registration, SiteSetting};
use App\Support\ContentResources;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = collect(ContentResources::all())->except(['beranda', 'kategori'])->map(fn ($r) => $r + ['total' => $r['model']::count(), 'drafts' => $r['model']::where('status', 'draft')->count()]);
        return view('admin.dashboard', [
            'stats' => $stats,
            'registrationCount' => Registration::count(),
            'latestPosts' => Post::latest('updated_at')->limit(5)->get(),
        ]);
    }

    public function index(Request $request, string $resource)
    {
        $definition = ContentResources::get($resource);
        $query = $definition['model']::query();
        $filters = $request->validate(['q' => 'nullable|string|max:100', 'status' => ['nullable', Rule::in(['draft', 'published'])]]);
        $query->when($filters['q'] ?? null, fn ($q, $term) => $q->where($resource === 'kategori' ? 'name' : 'title', 'like', '%'.$term.'%'));
        if ($resource !== 'kategori') {
            $query->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))->ordered();
        }
        return view('admin.index', compact('resource', 'definition') + ['items' => $query->paginate(12)->withQueryString()]);
    }

    public function create(string $resource)
    {
        abort_if($resource === 'beranda', 404);
        $definition = ContentResources::get($resource);
        return view('admin.edit', compact('resource', 'definition') + ['item' => new $definition['model'], 'categories' => Category::orderBy('name')->get()]);
    }

    public function edit(string $resource, int $id)
    {
        $definition = ContentResources::get($resource);
        return view('admin.edit', compact('resource', 'definition') + ['item' => $definition['model']::findOrFail($id), 'categories' => Category::orderBy('name')->get()]);
    }

    public function save(Request $request, string $resource, ?int $id = null)
    {
        $definition = ContentResources::get($resource);
        abort_if($resource === 'beranda' && ! $id, 404);
        $item = $id ? $definition['model']::findOrFail($id) : new $definition['model'];
        if ($resource === 'kategori') {
            $item->fill($request->validate(['name' => ['required', 'string', 'max:100', Rule::unique('categories')->ignore($id)]]))->save();
        } else {
            $rules = [
                'title' => 'required|string|max:200',
                'slug' => ['required', 'string', 'max:200', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique($item->getTable())->ignore($id)],
                'excerpt' => 'nullable|string|max:1000', 'body' => 'nullable|string|max:100000',
                'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120', 'image_alt' => 'nullable|string|max:255',
                'status' => ['required', Rule::in(['draft', 'published'])], 'is_visible' => 'required|boolean',
                'sort_order' => 'required|integer|min:0|max:9999', 'published_at' => 'nullable|date',
                'meta_title' => 'nullable|string|max:200', 'meta_description' => 'nullable|string|max:320',
                'source_url' => 'nullable|url:http,https|max:1000', 'remove_image' => 'sometimes|boolean',
            ];
            if ($resource === 'program-studi') $rules += ['degree' => 'required|string|max:50', 'career_prospects' => 'nullable|string|max:5000'];
            if ($resource === 'berita') $rules += ['category_id' => 'nullable|exists:categories,id'];
            if ($resource === 'agenda') $rules += ['starts_at' => 'required|date', 'ends_at' => 'nullable|date|after_or_equal:starts_at', 'location' => 'required|string|max:255'];
            if (in_array($resource, ['banner', 'beranda'])) $rules += ['link_label' => 'nullable|string|max:100', 'link_url' => 'nullable|url:http,https|max:1000'];
            if ($resource === 'beranda') $request->merge(['slug' => $item->slug]);
            $data = $request->validate($rules, [], ['title' => 'judul', 'image' => 'gambar', 'starts_at' => 'waktu mulai', 'ends_at' => 'waktu selesai', 'location' => 'lokasi']);
            unset($data['image'], $data['remove_image']);
            if ($data['status'] === 'published' && empty($data['published_at'])) $data['published_at'] = now();
            $oldImage = $item->image_path;
            if ($request->hasFile('image')) $data['image_path'] = $request->file('image')->store('content', 'public');
            elseif ($request->boolean('remove_image')) $data['image_path'] = null;
            try {
                $item->fill($data)->save();
            } catch (\Throwable $e) {
                if (isset($data['image_path']) && $data['image_path'] !== $oldImage) $this->removeUpload($data['image_path']);
                throw $e;
            }
            if (array_key_exists('image_path', $data) && $oldImage !== $item->image_path) $this->removeUpload($oldImage);
        }
        return redirect()->route('admin.content.edit', [$resource, $item->id])->with('success', 'Perubahan berhasil disimpan.');
    }

    public function destroy(string $resource, int $id)
    {
        abort_if($resource === 'beranda', 403);
        $definition = ContentResources::get($resource);
        $item = $definition['model']::findOrFail($id);
        $image = $item->image_path;
        $item->delete();
        $this->removeUpload($image);
        return redirect()->route('admin.content.index', $resource)->with('success', 'Konten berhasil dihapus.');
    }

    public function settings()
    {
        return view('admin.settings', ['settings' => SiteSetting::firstOrFail()]);
    }

    public function updateSettings(Request $request)
    {
        $rules = [
            'site_name' => 'required|string|max:200', 'short_name' => 'required|string|max:100',
            'description' => 'required|string|max:1000', 'address' => 'required|string|max:1000',
            'email' => 'required|email|max:255', 'phone' => 'required|string|max:40',
            'whatsapp' => ['required', 'regex:/^62[0-9]{8,13}$/'],
            'map_url' => 'required|url:http,https|max:1000', 'pmb_url' => 'required|url:http,https|max:1000',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
        foreach (['instagram_url', 'youtube_url', 'facebook_url'] as $field) $rules[$field] = 'nullable|url:http,https|max:1000';
        $data = $request->validate($rules);
        unset($data['logo']);
        $settings = SiteSetting::firstOrFail();
        $oldLogo = $settings->logo_path;
        if ($request->hasFile('logo')) $data['logo_path'] = $request->file('logo')->store('branding', 'public');
        try { $settings->update($data); }
        catch (\Throwable $e) { $this->removeUpload($data['logo_path'] ?? null); throw $e; }
        if (isset($data['logo_path'])) $this->removeUpload($oldLogo);
        return back()->with('success', 'Pengaturan website berhasil disimpan.');
    }

    public function preview(Request $request)
    {
        $data = $request->validate(['body' => 'nullable|string|max:100000']);
        return response()->json(['html' => Str::markdown($data['body'] ?? '', ['html_input' => 'strip', 'allow_unsafe_links' => false])]);
    }

    private function removeUpload(?string $path): void
    {
        if ($path && (str_starts_with($path, 'content/') || str_starts_with($path, 'branding/'))) Storage::disk('public')->delete($path);
    }
}

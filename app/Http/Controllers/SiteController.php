<?php

namespace App\Http\Controllers;

use App\Models\{Banner, Category, Event, Facility, HomeSection, Page, Post, Program};
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        return view('site.home', [
            'banners' => Banner::published()->ordered()->get(),
            'sections' => HomeSection::published()->ordered()->get(),
            'programs' => Program::published()->ordered()->limit(6)->get(),
            'finderPrograms' => Program::published()->ordered()->get(['title', 'slug', 'degree']),
            'facilities' => Facility::published()->ordered()->limit(4)->get(),
            'posts' => Post::with('category')->published()->ordered()->limit(3)->get(),
            'events' => Event::published()->where('starts_at', '>=', now()->startOfDay())->orderBy('starts_at')->limit(3)->get(),
        ]);
    }

    public function profile()
    {
        return view('site.profile', ['pages' => Page::published()->ordered()->get(), 'title' => 'Profil Kampus']);
    }

    public function findStudy(Request $request)
    {
        $filters = $request->validate([
            'program' => 'nullable|string|max:200',
            'intent' => 'required|in:explore,admission',
        ]);
        $program = isset($filters['program'])
            ? Program::published()->where('slug', $filters['program'])->firstOrFail()
            : null;

        if ($filters['intent'] === 'admission') {
            return redirect()->route('registration.create', $program ? ['program' => $program->slug] : []);
        }

        return $program
            ? redirect()->route('detail', ['program-studi', $program->slug])
            : redirect()->route('listing', 'program-studi');
    }

    public function listing(Request $request, string $resource)
    {
        $types = [
            'program-studi' => [Program::class, 'Program Studi'],
            'fasilitas' => [Facility::class, 'Fasilitas'],
            'berita' => [Post::class, 'Berita'],
            'agenda' => [Event::class, 'Agenda'],
        ];
        [$model, $title] = $types[$resource] ?? abort(404);
        $filters = $request->validate(['q' => 'nullable|string|max:100', 'kategori' => 'nullable|integer|exists:categories,id']);
        $query = $model::published();
        if ($resource === 'berita') {
            $query->with('category')
                ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($q) => $q->where('title', 'like', '%'.$term.'%')->orWhere('excerpt', 'like', '%'.$term.'%')))
                ->when($filters['kategori'] ?? null, fn ($q, $category) => $q->where('category_id', $category));
        }
        $query->ordered();

        return view('site.listing', compact('resource', 'title') + [
            'items' => $query->paginate(9)->withQueryString(),
            'categories' => $resource === 'berita' ? Category::orderBy('name')->get() : collect(),
        ]);
    }

    public function detail(string $resource, string $slug)
    {
        $model = ['program-studi' => Program::class, 'berita' => Post::class, 'agenda' => Event::class][$resource] ?? abort(404);
        $item = $model::published()->where('slug', $slug)->firstOrFail();

        return view('site.detail', compact('item', 'resource') + ['title' => $item->title, 'metaTitle' => $item->meta_title, 'description' => $item->meta_description ?: $item->excerpt, 'ogImage' => $item->image_url]);
    }

    public function contact()
    {
        return view('site.contact', ['title' => 'Kontak']);
    }

    public function sitemap()
    {
        $urls = collect(['/', '/profil', '/program-studi', '/fasilitas', '/berita', '/agenda', '/kontak', '/pendaftaran'])->map(fn ($path) => ['loc' => url($path), 'updated' => null]);
        foreach (['program-studi' => Program::class, 'berita' => Post::class, 'agenda' => Event::class] as $path => $model) {
            foreach ($model::published()->get() as $item) {
                $urls->push(['loc' => url($path.'/'.$item->slug), 'updated' => $item->updated_at->toAtomString()]);
            }
        }

        return response()->view('site.sitemap', compact('urls'))->header('Content-Type', 'application/xml');
    }
}

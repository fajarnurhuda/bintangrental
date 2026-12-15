<?php

namespace App\Http\Controllers;

use App\Data\RentalData;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\RentalDuration;
use App\Models\Service;
use App\Models\Term;
use App\Models\Testimonial;
use App\Models\Vehicle;
use App\Support\FrontendData;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $vehicles = FrontendData::vehicles();

        $services = Service::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($s) => [
                'slug' => $s->slug,
                'title' => $s->title,
                'short_title' => $s->short_title,
                'icon' => $s->icon,
                'price_from' => $s->price_from,
                'summary' => $s->summary,
                'highlights' => $s->highlights ?? [],
            ])->all();

        $testimonials = Testimonial::where('is_featured', true)
            ->latest()
            ->take(6)
            ->get()
            ->map(fn ($t) => [
                'name' => $t->customer_name,
                'role' => $t->customer_role,
                'rating' => $t->rating,
                'text' => $t->content,
                'photo' => $t->photo,
            ])->all();

        $articles = Article::where('is_published', true)
            ->latest('published_at')
            ->take(3)
            ->get()
            ->map(fn ($a) => [
                'slug' => $a->slug,
                'category' => $a->category,
                'read_time' => $a->read_time,
                'date' => $a->published_at?->translatedFormat('d F Y') ?? '',
                'title' => $a->title,
                'excerpt' => $a->excerpt,
                'image' => $a->image,
                'gallery_count' => is_array($a->gallery) ? count($a->gallery) : ($a->image ? 1 : 0),
            ])->all();

        $faqs = Faq::where('is_active', true)
            ->orderBy('sort_order')
            ->take(5)
            ->get()
            ->map(fn ($f) => ['q' => $f->question, 'a' => $f->answer])
            ->all();

        return view('pages.home', [
            'contact' => FrontendData::contact(),
            'heroImage' => RentalData::heroImage(),
            'vehicles' => array_slice($vehicles, 0, 6),
            'services' => $services,
            'durations' => RentalDuration::where('is_active', true)->orderBy('sort_order')->get(),
            'advantages' => FrontendData::advantages(),
            'testimonials' => $testimonials,
            'articles' => $articles,
            'faqs' => $faqs,
        ]);
    }

    public function armada(Request $request)
    {
        return view('pages.armada', [
            'vehicles' => FrontendData::vehicles(),
            'initialCategory' => $request->query('kategori', 'all'),
            'initialService' => $request->query('layanan', 'all'),
            'initialQuery' => $request->query('q', ''),
        ]);
    }

    public function armadaDetail(string $slug)
    {
        $vehicleModel = Vehicle::with(['pricings', 'images'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->first();

        if (!$vehicleModel) {
            abort(404);
        }

        $vehicle = FrontendData::formatVehicle($vehicleModel);
        $similar = collect(FrontendData::vehicles())
            ->filter(fn ($v) => $v['slug'] !== $vehicle['slug'] && ($v['category'] === $vehicle['category'] || $v['seats'] === $vehicle['seats']))
            ->take(3)
            ->values()
            ->all();

        return view('pages.armada-detail', [
            'vehicle' => $vehicle,
            'galleryImages' => $vehicleModel->images()->orderBy('sort_order')->get(),
            'blockedDates' => $vehicleModel->blockedDates()->whereDate('end_date', '>=', now()->toDateString())->orderBy('start_date')->get(),
            'similar' => $similar,
            'contact' => FrontendData::contact(),
        ]);
    }

    public function layanan(?string $slug = null)
    {
        $services = Service::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($s) => [
                'slug' => $s->slug,
                'title' => $s->title,
                'short_title' => $s->short_title,
                'icon' => $s->icon,
                'price_from' => $s->price_from,
                'summary' => $s->summary,
                'highlights' => $s->highlights ?? [],
            ])->all();

        $activeService = null;
        if ($slug) {
            foreach ($services as $s) {
                if ($s['slug'] === $slug) {
                    $activeService = $s;
                    break;
                }
            }
            if (!$activeService) {
                abort(404);
            }
        }

        return view('pages.layanan', [
            'services' => $services,
            'activeService' => $activeService,
            'contact' => FrontendData::contact(),
        ]);
    }

    public function harga()
    {
        return view('pages.harga', [
            'vehicles' => FrontendData::vehicles(),
            'contact' => FrontendData::contact(),
        ]);
    }

    public function artikel(?string $slug = null)
    {
        $articles = Article::where('is_published', true)
            ->latest('published_at')
            ->get()
            ->map(fn ($a) => [
                'slug' => $a->slug,
                'category' => $a->category,
                'read_time' => $a->read_time,
                'date' => $a->published_at?->translatedFormat('d F Y') ?? '',
                'title' => $a->title,
                'excerpt' => $a->excerpt,
                'image' => $a->image,
                'gallery' => $a->gallery ?? ($a->image ? [$a->image] : []),
                'content' => array_values(array_filter(array_map('trim', explode("\n\n", $a->content)))),
            ])->all();

        $activeArticle = null;
        if ($slug) {
            foreach ($articles as $a) {
                if ($a['slug'] === $slug) {
                    $activeArticle = $a;
                    break;
                }
            }
            if (!$activeArticle) {
                abort(404);
            }
        }

        return view('pages.artikel', [
            'articles' => $articles,
            'activeArticle' => $activeArticle,
            'vehicles' => array_slice(FrontendData::vehicles(), 0, 3),
        ]);
    }

    public function faq()
    {
        $faqs = Faq::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($f) => ['q' => $f->question, 'a' => $f->answer])
            ->all();

        $terms = Term::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($t) => [
                'title' => $t->title,
                'icon' => $t->icon,
                'items' => $t->items ?? [],
            ])->all();

        return view('pages.faq', [
            'faqs' => $faqs,
            'terms' => $terms,
            'contact' => FrontendData::contact(),
        ]);
    }

    public function kontak()
    {
        return view('pages.kontak', [
            'contact' => FrontendData::contact(),
        ]);
    }

    public function storeKontak(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'required|string|max:32',
            'email' => 'nullable|email',
            'subject' => 'nullable|string|max:150',
            'message' => 'required|string|max:1000',
        ]);

        ContactMessage::create($validated + ['status' => 'Baru']);

        return back()->with('contact_success', 'Pesan Anda telah terkirim. Tim Bintang Rental Batam akan segera menghubungi Anda.');
    }
}

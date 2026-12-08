<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\CruiseType;
use App\Models\Destination;
use App\Models\Inquiry;
use App\Models\Itinerary;
use App\Models\Monument;
use App\Models\Post;
use App\Models\Tour;
use App\Support\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('site.home', [
            'hero' => Site::hero(),
            'featured' => Tour::featured()->take(4)->get(),
            'cruiseTypes' => CruiseType::published()->take(4)->get(),
            'destinations' => Destination::published()->take(3)->get(),
            'posts' => Post::published()->take(3)->get(),
            'pageId' => 'home',
        ]);
    }

    public function nileCruises(): View
    {
        return view('site.nile-cruises', [
            'types' => CruiseType::published()->get(),
            'tours' => Tour::published()->where('category', 'nile')->get(),
            'pageId' => 'nile',
            'bannerTitle' => 'Nile Cruises',
            'bannerLead' => 'The same river, four very different boats.',
            'bannerImage' => 'imported/cruise-cb5da4d1.jpg',
            'crumbs' => [['Home', route('home')], ['Nile Cruises', null]],
        ]);
    }

    public function cruise(string $type): View
    {
        $cruise = CruiseType::published()->where('slug', $type)->firstOrFail();
        $boats = $cruise->boats ?? [];
        $tours = Tour::published()->whereIn('boat', $boats ?: ['__none__'])->get();

        return view('site.cruise', [
            'cruise' => $cruise,
            'tours' => $tours,
            'pageId' => 'nile',
            'bannerTitle' => $cruise->title,
            'bannerLead' => $cruise->lead,
            'bannerImage' => $cruise->image,
            'crumbs' => [['Home', route('home')], ['Nile Cruises', route('nile')], [$cruise->title, null]],
        ]);
    }

    public function monuments(): View
    {
        return view('site.monuments', [
            'monuments' => Monument::published()->get(),
            'pageId' => 'monuments',
            'bannerTitle' => 'The Monuments Guide',
            'bannerLead' => 'What each place is for, and the mistake that ruins the visit.',
            'bannerImage' => 'imported/karnak-af50a061.jpg',
            'crumbs' => [['Home', route('home')], ['Monuments', null]],
        ]);
    }

    public function monument(Monument $monument): View
    {
        abort_unless($monument->is_published, 404);

        return view('site.monument', [
            'monument' => $monument,
            'pageId' => 'monuments',
            'bannerTitle' => $monument->title,
            'bannerLead' => ($monument->place ? $monument->place.' Â· ' : '').$monument->summary,
            'bannerImage' => $monument->image,
            'crumbs' => [['Home', route('home')], ['Monuments', route('monuments')], [$monument->title, null]],
        ]);
    }

    public function itineraries(): View
    {
        return view('site.itineraries', [
            'items' => Itinerary::published()->get(),
            'pageId' => 'itineraries',
            'bannerTitle' => 'Itineraries & Day Programs',
            'bannerLead' => 'Longer routes for a first visit, and single days when you already know where you are sleeping.',
            'bannerImage' => 'imported/hero-9c68cf02.jpg',
            'crumbs' => [['Home', route('home')], ['Itineraries', null]],
        ]);
    }

    public function itinerary(Itinerary $itinerary): View
    {
        abort_unless($itinerary->is_published, 404);

        return view('site.itinerary', [
            'item' => $itinerary,
            'pageId' => 'itineraries',
            'bannerTitle' => $itinerary->title,
            'bannerLead' => ($itinerary->days_label ? $itinerary->days_label.' Â· ' : '').$itinerary->summary,
            'bannerImage' => $itinerary->image,
            'crumbs' => [['Home', route('home')], ['Itineraries', route('itineraries')], [$itinerary->title, null]],
        ]);
    }

    public function desert(): View
    {
        return view('site.desert', [
            'tours' => Tour::published()->where('category', 'desert')->get(),
            'pageId' => 'desert',
            'bannerTitle' => 'Desert & Safari Trips',
            'bannerLead' => 'The Western Desert is a different country from the Nile.',
            'bannerImage' => 'imported/desert-bad947ca.jpg',
            'crumbs' => [['Home', route('home')], ['Desert & Safari', null]],
        ]);
    }

    public function activities(): View
    {
        return view('site.activities', [
            'activities' => Activity::published()->get(),
            'pageId' => 'desert',
            'bannerTitle' => 'Safari & Activities',
            'bannerLead' => 'Hours, not weeks. Add one to a cruise day, or build a short stay out of them.',
            'bannerImage' => 'imported/balloon-bc3a2271.jpg',
            'crumbs' => [['Home', route('home')], ['Safari & Activities', null]],
        ]);
    }

    public function blog(): View
    {
        return view('site.blog', [
            'posts' => Post::published()->get(),
            'pageId' => 'blog',
            'bannerTitle' => 'Travel Blog',
            'bannerLead' => 'Short notes we wish every traveler read before they picked a boat or a month.',
            'bannerImage' => 'imported/felucca-9da89d14.jpg',
            'crumbs' => [['Home', route('home')], ['Blog', null]],
        ]);
    }

    public function article(Post $post): View
    {
        abort_unless($post->is_published, 404);

        return view('site.article', [
            'post' => $post,
            'related' => Post::published()->where('id', '!=', $post->id)->take(3)->get(),
            'pageId' => 'blog',
            'bannerTitle' => $post->title,
            'bannerLead' => ucfirst((string) $post->category).' Â· '.$post->date_label,
            'bannerImage' => $post->image,
            'crumbs' => [['Home', route('home')], ['Blog', route('blog')], [$post->title, null]],
        ]);
    }

    public function tour(Tour $tour): View
    {
        abort_unless($tour->is_published, 404);
        $ids = ['nile' => 'nile', 'monuments' => 'monuments', 'desert' => 'desert', 'journey' => 'itineraries'];

        return view('site.tour', [
            'tour' => $tour,
            'pageId' => $ids[$tour->category] ?? 'home',
            'bannerTitle' => $tour->title,
            'bannerLead' => $tour->days_label.' Â· From '.Site::money($tour->price).' per person',
            'bannerImage' => $tour->image,
            'crumbs' => [['Home', route('home')], [$tour->title, null]],
        ]);
    }

    public function destination(Destination $destination): View
    {
        abort_unless($destination->is_published, 404);

        return view('site.destination', [
            'place' => $destination,
            'monuments' => Monument::published()->where('region', $destination->region)->get(),
            'tours' => Tour::published()->get()->filter(fn (Tour $t) => in_array($destination->slug, $t->places ?? [], true)),
            'pageId' => 'monuments',
            'bannerTitle' => $destination->title,
            'bannerLead' => $destination->lead,
            'bannerImage' => $destination->image,
            'crumbs' => [['Home', route('home')], [$destination->title, null]],
        ]);
    }

    public function search(Request $request): View
    {
        $trip = $request->string('trip')->toString() ?: 'any';
        $place = $request->string('place')->toString() ?: 'any';
        $query = Tour::published();

        if ($trip === 'cruise') {
            $query->where('category', 'nile');
        } elseif ($trip === 'monuments') {
            $query->where('category', 'monuments');
        } elseif ($trip === 'desert') {
            $query->where('category', 'desert');
        } elseif ($trip === 'itinerary') {
            $query->where('category', 'journey');
        }

        $results = $query->get();
        if ($place !== 'any' && $place !== '') {
            $wanted = match ($place) {
                'cairo-luxor-aswan' => ['cairo', 'luxor', 'aswan'],
                'nile' => ['nile', 'luxor', 'aswan'],
                'desert' => ['desert', 'bahariya', 'farafra', 'siwa'],
                default => [$place],
            };
            $results = $results->filter(fn (Tour $t) => count(array_intersect($t->places ?? [], $wanted)) > 0)->values();
        }

        return view('site.search', [
            'results' => $results,
            'filters' => $request->only(['from', 'to', 'trip', 'place', 'adults', 'children']),
            'pageId' => '',
            'bannerTitle' => 'Search Tours',
            'bannerLead' => 'The dates travel with you into the request.',
            'bannerImage' => 'imported/hero-9c68cf02.jpg',
            'crumbs' => [['Home', route('home')], ['Search', null]],
        ]);
    }

    public function booking(): View
    {
        return view('site.booking-index', [
            'tours' => Tour::published()->orderBy('home_order')->orderBy('title')->get(),
            'pageId' => 'booking',
            'bannerTitle' => 'Book a tour',
            'bannerLead' => 'Choose a journey. Each tour has its own booking form with adult and child prices.',
            'bannerImage' => 'imported/hero-9c68cf02.jpg',
            'crumbs' => [['Home', route('home')], ['Booking', null]],
        ]);
    }

    public function tourBook(Tour $tour): View
    {
        abort_unless($tour->is_published, 404);

        return view('site.tour-book', [
            'tour' => $tour,
            'brackets' => $tour->childBrackets(),
            'sent' => session('booking_ref'),
            'pageId' => 'booking',
            'bannerTitle' => 'Book: '.$tour->title,
            'bannerLead' => ($tour->days_label ? $tour->days_label.' Â· ' : '').'Adults from '.Site::money($tour->price),
            'bannerImage' => $tour->image,
            'crumbs' => [
                ['Home', route('home')],
                [$tour->title, route('tour', $tour)],
                ['Book', null],
            ],
        ]);
    }

    public function tourBookStore(Request $request, Tour $tour)
    {
        abort_unless($tour->is_published, 404);

        if ($request->filled('company')) {
            return redirect()->route('tour.book', $tour);
        }

        $bracketKeys = collect($tour->childBrackets())->pluck('key')->all();
        $childRules = [];
        foreach ($bracketKeys as $key) {
            $childRules["children.$key"] = 'nullable|integer|min:0|max:20';
        }

        $data = $request->validate(array_merge([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160',
            'phone' => 'required|string|max:40',
            'country' => 'nullable|string|max:80',
            'adults' => 'required|integer|min:1|max:20',
            'children' => 'nullable|array',
            'start' => 'nullable|date',
            'end' => 'nullable|date|after_or_equal:start',
            'notes' => 'nullable|string|max:2000',
        ], $childRules));

        $childCounts = [];
        foreach ($bracketKeys as $key) {
            $childCounts[$key] = (int) ($data['children'][$key] ?? 0);
        }

        $quote = $tour->quote((int) $data['adults'], $childCounts);
        $ref = 'ST-'.now()->format('ymd').'-'.Str::upper(Str::random(4));

        Inquiry::query()->create([
            'ref' => $ref,
            'type' => 'booking',
            'status' => 'new',
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'country' => $data['country'] ?? null,
            'style' => $tour->category,
            'boat' => $tour->boat,
            'days' => $tour->days,
            'adults' => $quote['adults'],
            'children' => $quote['children'],
            'party' => $quote,
            'start_date' => $data['start'] ?? null,
            'end_date' => $data['end'] ?? null,
            'flexible' => empty($data['start']),
            'tour_slug' => $tour->slug,
            'tour_title' => $tour->title,
            'estimate' => $quote['total'],
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()
            ->route('tour.book', $tour)
            ->with('booking_ref', $ref);
    }

    public function contact(): View
    {
        return view('site.contact', [
            'sent' => session('contact_ref'),
            'pageId' => 'contact',
            'bannerTitle' => 'Contact',
            'bannerLead' => 'A question, a date, or a group that does not fit the form.',
            'bannerImage' => 'imported/cairo-4893dba2.jpg',
            'crumbs' => [['Home', route('home')], ['Contact', null]],
        ]);
    }

    public function contactStore(Request $request)
    {
        if ($request->filled('company')) {
            return redirect()->route('contact', ['sent' => 1]);
        }

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160',
            'phone' => 'nullable|string|max:40',
            'message' => 'required|string|max:2000',
        ]);

        $ref = 'ST-'.now()->format('ymd').'-'.Str::upper(Str::random(4));
        Inquiry::query()->create([
            'ref' => $ref,
            'type' => 'contact',
            'status' => 'new',
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'notes' => $data['message'],
        ]);

        return redirect()->route('contact')->with('contact_ref', $ref);
    }
}

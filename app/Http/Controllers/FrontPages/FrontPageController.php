<?php

namespace App\Http\Controllers\FrontPages;

use App\Http\Controllers\Controller;
use App\Mail\ContactMail;
use App\Models\Blog;
use App\Models\Event;
use App\Models\Product;
use App\Models\Program;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class FrontPageController extends Controller
{
    /**
     * Display the home page with latest blogs.
     */
    public function home()
    {
        $latestBlogs = Blog::with('author')
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->take(3)
            ->get();

        $events = Event::published()
            ->latest('start_date')
            ->take(3)
            ->get();

        $programs = Program::published()
            ->ordered()
            ->take(3)
            ->get();

        $testimonials = Testimonial::published()
            ->ordered()
            ->get();

        $testimonialVideoId = Setting::youtubeId(Setting::get('testimonial_video_url'));

        $heroBackgroundImage = Setting::get('hero_background_image');

        $products = Product::published()
            ->orderByDesc('is_featured')
            ->orderBy('id')
            ->take(4)
            ->get();

        return view('frontpages.home', compact('latestBlogs', 'events', 'programs', 'testimonials', 'testimonialVideoId', 'heroBackgroundImage', 'products'));
    }

    /**
     * Display the about page.
     */
    public function about()
    {
        return view('frontpages.about');
    }

    /**
     * Display the programs page.
     */
    public function programs()
    {
        $programs = Program::published()
            ->ordered()
            ->get();

        return view('frontpages.programs', compact('programs'));
    }

    /**
     * Display a single published program.
     */
    public function programShow($slug)
    {
        $program = Program::published()
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedPrograms = Program::published()
            ->where('id', '!=', $program->id)
            ->ordered()
            ->take(3)
            ->get();

        return view('frontpages.programs.show', compact('program', 'relatedPrograms'));
    }

    /**
     * Display the contact page (GET).
     */
    public function contact()
    {
        return view('frontpages.contact');
    }

    /**
     * Handle the contact form submission (POST).
     */
    public function contactSubmit(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|max:255',
            'phone'      => 'nullable|string|max:20',
            'subject'    => 'required|string|max:255',
            'message'    => 'required|string',
        ]);

        try {
            Mail::to('wizsteamnigeria@gmail.com')->send(new ContactMail($validated));

            return redirect()->route('frontpages.contact')
                ->with('success', 'Thank you for your message! We\'ll get back to you within 24 hours.');
        } catch (\Exception $e) {
            Log::error('Contact form error: ' . $e->getMessage());

            return redirect()->route('frontpages.contact')
                ->with('error', 'Sorry, something went wrong. Please try again later or email us directly at wizsteamnigeria@gmail.com.');
        }
    }

    /**
     * Display the front page with all published blogs.
     */
    public function blogIndex()
    {
        $categories = Blog::categories();
        $blogs = Blog::with('author')
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->paginate(9);

        return view('frontpages.blogs.index', compact('blogs', 'categories'));
    }

    /**
     * Display a single published blog.
     */
    public function blogShow($slug)
    {
        $blog = Blog::with('author')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->firstOrFail();

        $relatedBlogs = Blog::where('is_published', true)
            ->where('id', '!=', $blog->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('frontpages.blogs.show', compact('blog', 'relatedBlogs'));
    }

    /**
     * Display the events page with category filter.
     */
    public function events()
    {
        $categories = Event::categories();
        $events = Event::published()
            ->latest('start_date')
            ->paginate(12);

        $upcomingEvents = Event::published()
            ->upcoming()
            ->latest('start_date')
            ->take(3)
            ->get();

        return view('frontpages.events.index', compact('events', 'categories', 'upcomingEvents'));
    }

    /**
     * Display a single event.
     */
    public function eventShow($slug)
    {
        $event = Event::published()
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedEvents = Event::published()
            ->where('id', '!=', $event->id)
            ->where('category', $event->category)
            ->latest('start_date')
            ->take(3)
            ->get();

        return view('frontpages.events.show', compact('event', 'relatedEvents'));
    }

    public function products()
    {
        return view('frontpages.products');
    }

    public function terms()
    {
        return view('frontpages.terms');
    }

    public function privacy()
    {
        return view('frontpages.privacy');
    }

    public function gallery()
    {
        return view('frontpages.gallery');
    }

    /**
     * Generate sitemap.xml
     */
    public function sitemap()
    {
        $staticPages = [
            ['loc' => route('frontpages.home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('frontpages.about'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('frontpages.programs'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('frontpages.products'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('frontpages.blogs.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('frontpages.events'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('frontpages.contact'), 'priority' => '0.7', 'changefreq' => 'yearly'],
            ['loc' => route('frontpages.privacy'), 'priority' => '0.3', 'changefreq' => 'yearly'],
            ['loc' => route('frontpages.terms'), 'priority' => '0.3', 'changefreq' => 'yearly'],
        ];

        $blogs = Blog::where('is_published', true)
            ->whereNotNull('published_at')
            ->latest('updated_at')
            ->get(['slug', 'updated_at']);

        $programs = Program::published()
            ->latest('updated_at')
            ->get(['slug', 'updated_at']);

        $products = Product::published()
            ->latest('updated_at')
            ->get(['slug', 'updated_at']);

        $events = Event::published()
            ->latest('updated_at')
            ->get(['slug', 'updated_at']);

        $content = view('sitemap', compact('staticPages', 'blogs', 'programs', 'products', 'events'))->render();

        return response($content, 200, [
            'Content-Type' => 'application/xml',
        ]);
    }
}

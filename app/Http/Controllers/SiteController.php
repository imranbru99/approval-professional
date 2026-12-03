<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'record' => [
                'title' => 'Approval Professional',
                'category' => 'Professional services',
                'blurb' => 'Matter, Opened, Hours, Fee, Billable, Approved',
                'body' => 'Beacongate records Approval Professional for Approval Professional in Nairobi.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Approval Professional',
                'category' => 'Professional services',
                'blurb' => 'Account, Contact, Reference, Quantity, Amount, Window end',
                'body' => 'Beacongate records Accounts · Approval Professional for Approval Professional in Nairobi.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Beacongate',
                'category' => 'Professional services',
                'blurb' => 'Money record, Method, Reference, Chase on, Receipt sent, Late fee',
                'body' => 'Beacongate records Money · Beacongate for Approval Professional in Nairobi.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Nairobi',
                'category' => 'Professional services',
                'blurb' => 'Role title, Shift, Hourly rate, Phone, Review, Badge',
                'body' => 'Beacongate records Crew · Nairobi for Approval Professional in Nairobi.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Approval Professional',
                'category' => 'Professional services',
                'blurb' => 'Item, Supplier SKU, Pack quantity, Supplier contact, Contract until, Supply note',
                'body' => 'Beacongate records Suppliers · Approval Professional for Approval Professional in Nairobi.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Beacongate',
                'category' => 'Professional services',
                'blurb' => 'Location, What happened, Severity, Minutes, Happened, Time',
                'body' => 'Beacongate records Diary · Beacongate for Approval Professional in Nairobi.',
                'image' => '',
            ],
        ];
    }
}

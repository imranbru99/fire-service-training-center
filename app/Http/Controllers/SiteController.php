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

        return back()->with('success', 'Thanks! Emberdrill will follow up within one business day.');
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
            'fire-training-admissions' => [
                'title' => 'Fire Training Admissions',
                'summary' => 'Fire Training Admissions intake with ERP tracking.',
                'body' => 'Emberdrill fire training admissions desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1577960112166-9fdb376924bf?auto=format&fit=crop&w=1600&q=80',
            ],
            'fire-science-degree-tracks' => [
                'title' => 'Fire Science Degree Tracks',
                'summary' => 'Fire Science Degree Tracks intake with ERP tracking.',
                'body' => 'Emberdrill fire science degree tracks desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1543906962893-b402678cf0ee?auto=format&fit=crop&w=1600&q=80',
            ],
            'live-burn-training-labs' => [
                'title' => 'Live Burn Training Labs',
                'summary' => 'Live Burn Training Labs intake with ERP tracking.',
                'body' => 'Emberdrill live burn training labs desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1587732905352-7cfc4e11f9e3?auto=format&fit=crop&w=1600&q=80',
            ],
            'nfpa-certification-desk' => [
                'title' => 'NFPA Certification Desk',
                'summary' => 'NFPA Certification Desk intake with ERP tracking.',
                'body' => 'Emberdrill nfpa certification desk desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1508511450084-9c7ac4b06c43?auto=format&fit=crop&w=1600&q=80',
            ],
            'campus-housing-registrar' => [
                'title' => 'Campus Housing & Registrar',
                'summary' => 'Campus Housing & Registrar intake with ERP tracking.',
                'body' => 'Emberdrill campus housing & registrar desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1519455332-4a2e3a2d0d23?auto=format&fit=crop&w=1600&q=80',
            ],
            'continuing-fire-service-education' => [
                'title' => 'Continuing Fire Service Education',
                'summary' => 'Continuing Fire Service Education intake with ERP tracking.',
                'body' => 'Emberdrill continuing fire service education desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1554949935-8ef5e62b63e8?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}

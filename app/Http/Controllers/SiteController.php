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

        return back()->with('success', 'Thanks! Taskbond will follow up within one business day.');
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
            'foundation-manners' => [
                'title' => 'Foundation Manners',
                'summary' => 'Impulse control, focus, and handler positioning for future task work.',
                'body' => 'Taskbond builds calm defaults before specialty tasks so public spaces are not where basics are invented.',
                'image' => 'https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=1600&q=80',
            ],
            'medical-alert-tasks' => [
                'title' => 'Medical Alert Tasks',
                'summary' => 'Scent and pattern-based alert protocols tailored to handler needs.',
                'body' => 'Alert work includes false-positive reviews and recovery plans so teams trust the signal.',
                'image' => 'https://images.unsplash.com/photo-1530281700549-e82e7bf110d6?auto=format&fit=crop&w=1600&q=80',
            ],
            'mobility-assist' => [
                'title' => 'Mobility Assist Training',
                'summary' => 'Brace, retrieve, and door tasks with equipment fit checks.',
                'body' => 'Mobility programs prioritize joint safety for the dog and stable mechanics for the handler.',
                'image' => 'https://images.unsplash.com/photo-1477884213360-7e9d7dcc1e48?auto=format&fit=crop&w=1600&q=80',
            ],
            'public-access' => [
                'title' => 'Public Access Coaching',
                'summary' => 'Store, transit, and clinic practice with relief and advocacy plans.',
                'body' => 'We rehearse real routes — not empty warehouses — so handlers know what to expect.',
                'image' => 'https://images.unsplash.com/photo-1583337130417-3346a1be7dee?auto=format&fit=crop&w=1600&q=80',
            ],
            'owner-trainer' => [
                'title' => 'Owner-Trainer Mentoring',
                'summary' => 'Curriculum coaching for handlers training their own service candidates.',
                'body' => 'Mentoring includes homework rubrics and video reviews so owner-trainers are not alone.',
                'image' => 'https://images.unsplash.com/photo-1561037404-61cd46aa615b?auto=format&fit=crop&w=1600&q=80',
            ],
            'readiness-review' => [
                'title' => 'Readiness Review Day',
                'summary' => 'Structured evaluation of tasks, manners, and public access readiness.',
                'body' => 'Reviews produce written notes on strengths and gaps — never a rubber stamp.',
                'image' => 'https://images.unsplash.com/photo-1544568100-847a948585b9?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}

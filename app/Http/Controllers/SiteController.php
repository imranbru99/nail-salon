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

        return back()->with('success', 'Thanks! Shellglow will confirm your station shortly.');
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
            'classic-manicure' => [
                'title' => 'Classic Manicure',
                'summary' => 'Shape, cuticle care, and polish with aftercare notes.',
                'body' => 'Shellglow classic manis focus on clean prep so polish lasts through Miami humidity.',
                'image' => 'https://images.unsplash.com/photo-1604654894610-df63bc536371?auto=format&fit=crop&w=1600&q=80',
            ],
            'gel-manicure' => [
                'title' => 'Gel Manicure',
                'summary' => 'Gel color with cure discipline and shade logging.',
                'body' => 'We log brand and shade so fills match — and cure fully before you hit the sidewalk.',
                'image' => 'https://images.unsplash.com/photo-1519014816548-bf5fe059798b?auto=format&fit=crop&w=1600&q=80',
            ],
            'pedicure' => [
                'title' => 'Pedicure',
                'summary' => 'Foot care and polish paced for comfort.',
                'body' => 'Pedicures include soak, care, and finish timing that respects real callus work.',
                'image' => 'https://images.unsplash.com/photo-1632345031435-8727f6897d53?auto=format&fit=crop&w=1600&q=80',
            ],
            'nail-art' => [
                'title' => 'Nail Art',
                'summary' => 'Custom art with reference photos on the ticket.',
                'body' => 'Art appointments get dedicated minutes — we do not rush detail into a basic gel slot.',
                'image' => 'https://images.unsplash.com/photo-1607779097040-26e80aa78e66?auto=format&fit=crop&w=1600&q=80',
            ],
            'gel-fill' => [
                'title' => 'Gel Fill',
                'summary' => 'Maintenance fills with lift checks.',
                'body' => 'Fills inspect lift and length before adding product so structure stays healthy.',
                'image' => 'https://images.unsplash.com/photo-1610992015732-cb2bf055ba79?auto=format&fit=crop&w=1600&q=80',
            ],
            'soft-gel-extensions' => [
                'title' => 'Soft Gel Extensions',
                'summary' => 'Soft gel length with natural-looking apex.',
                'body' => 'Extensions are structured for daily wear — not overnight party length that snaps.',
                'image' => 'https://images.unsplash.com/photo-1522337660859-02fbefca4702?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}

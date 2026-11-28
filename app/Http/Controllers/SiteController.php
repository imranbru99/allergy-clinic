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

        return back()->with('success', 'Thanks! Cedarflare will follow up within one business day.');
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
            'allergy-consult' => [
                'title' => 'Allergy Consult',
                'summary' => 'History-first consult to prioritize testing and lifestyle changes.',
                'body' => 'Cedarflare starts with exposure history and prior labs so the first visit produces a ranked plan — not a pile of optional panels.',
                'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80',
            ],
            'skin-testing' => [
                'title' => 'Skin Testing',
                'summary' => 'Guided skin testing with same-visit interpretation when appropriate.',
                'body' => 'Testing panels are matched to Front Range pollen and indoor allergens so results map to real seasons.',
                'image' => 'https://images.unsplash.com/photo-1581595220892-b24562b8b30b?auto=format&fit=crop&w=1600&q=80',
            ],
            'blood-panel' => [
                'title' => 'Blood Allergy Panel',
                'summary' => 'Serum testing coordinated when skin testing is not the right path.',
                'body' => 'We document why blood testing was chosen and how results change the immunotherapy or avoidance plan.',
                'image' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1600&q=80',
            ],
            'immunotherapy' => [
                'title' => 'Allergen Immunotherapy',
                'summary' => 'Shot or drop pathways with vial tracking and escalation schedules.',
                'body' => 'Vial lots and dose steps live on the patient job so shot clinics stay consistent across clinicians.',
                'image' => 'https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?auto=format&fit=crop&w=1600&q=80',
            ],
            'asthma-allergy-coord' => [
                'title' => 'Asthma-Allergy Coordination',
                'summary' => 'Shared plans with pulmonary partners for overlapping triggers.',
                'body' => 'Action plans spell out flare meds, trigger notes, and when to escalate — written for caregivers and schools.',
                'image' => 'https://images.unsplash.com/photo-1666214280557-f1b5022eb634?auto=format&fit=crop&w=1600&q=80',
            ],
            'food-allergy-education' => [
                'title' => 'Food Allergy Education',
                'summary' => 'Label literacy, cross-contact coaching, and epinephrine readiness drills.',
                'body' => 'Education visits produce checklists families can reuse at school, restaurants, and travel.',
                'image' => 'https://images.unsplash.com/photo-1516574187841-cb9cc2ca948b?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}

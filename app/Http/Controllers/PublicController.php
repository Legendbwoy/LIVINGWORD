<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Leader;
use App\Models\MonthlyTheme;
use App\Models\Program;
use App\Models\ProgramMedia;
use App\Models\Sermon;
use App\Models\SermonCategory;
use App\Models\WeeklyHighlight;
use App\Services\Themes\ThemeActivationService;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home(ThemeActivationService $themeService)
    {
        $activeTheme = $themeService->currentActiveTheme();
        $upcomingPrograms = Program::upcoming()->limit(3)->get();
        $highlights = $activeTheme
            ? $activeTheme->weeklyHighlights()->published()->orderBy('week_number')->get()
            : WeeklyHighlight::published()->latest('published_at')->limit(4)->get();
        $leaders = Leader::with(['member', 'department'])->publiclyVisible()->limit(4)->get();
        $galleryMedia = ProgramMedia::with('program')->where('visibility', 'public')->latest()->limit(6)->get();
        $sermons = Sermon::with('category')->publishedPublic()->latest('sermon_date')->limit(3)->get();

        return view('public.home', compact(
            'activeTheme',
            'upcomingPrograms',
            'highlights',
            'leaders',
            'galleryMedia',
            'sermons'
        ));
    }

    public function about()
    {
        $leaders = Leader::with(['member', 'department'])->publiclyVisible()->limit(4)->get();

        return view('public.about', compact('leaders'));
    }

    public function programs(Request $request)
    {
        $category = $request->string('category')->toString();

        $upcomingQuery = Program::upcoming();
        if ($category !== '') {
            $upcomingQuery->where('category', $category);
        }

        $upcoming = $upcomingQuery->get();
        $featuredProgram = $upcoming->firstWhere('is_featured', true) ?? $upcoming->first();
        $past = Program::where('status', 'completed')->latest('starts_at')->limit(6)->get();

        return view('public.programs', compact('upcoming', 'featuredProgram', 'past', 'category'));
    }

    public function programShow(string $slug)
    {
        $program = Program::with(['department', 'media' => fn ($q) => $q->where('visibility', 'public')])
            ->where('slug', $slug)
            ->whereNotIn('status', ['draft'])
            ->firstOrFail();

        return view('public.program-show', compact('program'));
    }

    public function themes(ThemeActivationService $themeService)
    {
        $activeTheme = $themeService->currentActiveTheme();
        $archivedThemes = MonthlyTheme::where('status', 'archived')
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->get();

        return view('public.themes', compact('activeTheme', 'archivedThemes'));
    }

    public function highlights(ThemeActivationService $themeService)
    {
        $activeTheme = $themeService->currentActiveTheme();
        $highlights = WeeklyHighlight::with('monthlyTheme')
            ->published()
            ->orderByDesc('published_at')
            ->paginate(8);

        return view('public.highlights', compact('activeTheme', 'highlights'));
    }

    public function leaders()
    {
        $leaders = Leader::with(['member', 'department'])->publiclyVisible()->get();

        return view('public.leaders', compact('leaders'));
    }

    public function sermons(Request $request)
    {
        $search = $request->string('q')->toString();
        $categoryId = $request->integer('category');

        $query = Sermon::with('category')->publishedPublic()->latest('sermon_date');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('speaker', 'like', "%{$search}%")
                  ->orWhere('scripture', 'like', "%{$search}%");
            });
        }

        if ($categoryId > 0) {
            $query->where('category_id', $categoryId);
        }

        $sermons = $query->paginate(9)->withQueryString();
        $featuredSermon = Sermon::with('category')->publishedPublic()->latest('sermon_date')->first();
        $categories = SermonCategory::orderBy('name')->get();

        return view('public.sermons', compact('sermons', 'featuredSermon', 'categories', 'search', 'categoryId'));
    }

    public function gallery()
    {
        $media = ProgramMedia::with('program')->where('visibility', 'public')->latest()->paginate(12);

        return view('public.gallery', compact('media'));
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function sendContact(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        AuditLog::record('public.contact_inquiry', null, [
            'name' => $data['name'],
            'email' => $data['email'],
        ]);

        return back()->with('success', 'Thank you for reaching out! Our ministry office will respond shortly.');
    }
}

<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\PageRevision;
use App\Models\Website;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Jobs\CapturePageScreenshot;

class PageBuilderController extends Controller
{
    // Save builder state (supports mode = 'publish' | 'draft' and server-side revisions)
    public function save(Request $request, $id)
    {
        $userId = Auth::id();
        $pageId = $id;

        $page = Page::find($pageId);
        if (!$page) {
            return response()->json(['success' => false, 'error' => 'Page not found'], 404);
        }

        $state = $request->input('state');
        $mode = $request->input('mode', 'publish'); // 'publish' or 'draft'
        $isDraft = ($mode === 'draft');

        $showInMenu = $request->input('show_in_menu', $page->show_in_menu);
        $enableConfetti = $request->input('enable_confetti', $page->enable_confetti ?? 0);
        $backgroundColor = $request->input('background_color', $page->background_color ?? '#ffffff');

        $hasDraftCol = Schema::hasColumn('pages', 'draft_state');
        $hasPublishedCol = Schema::hasColumn('pages', 'published_at');

        $payload = [
            'show_in_menu' => $showInMenu,
            'enable_confetti' => $enableConfetti,
            'background_color' => $backgroundColor,
        ];

        if ($isDraft && $hasDraftCol) {
            $payload['draft_state'] = $state;
        } else {
            $payload['state'] = $state;
            if ($hasDraftCol) {
                $payload['draft_state'] = $state;
            }
            if ($hasPublishedCol) {
                $payload['published_at'] = now();
            }
        }

        $page->update($payload);

        // Record server-side revision snapshot (keep latest 30 per page)
        if (Schema::hasTable('page_revisions')) {
            try {
                PageRevision::create([
                    'page_id' => $page->id,
                    'user_id' => $userId,
                    'label' => $isDraft ? 'Draft Save' : 'Published',
                    'state' => is_string($state) ? (json_decode($state, true) ?? $state) : $state,
                    'is_published' => !$isDraft,
                ]);

                $keepIds = PageRevision::where('page_id', $page->id)
                    ->latest('id')
                    ->take(30)
                    ->pluck('id');
                if ($keepIds->isNotEmpty()) {
                    PageRevision::where('page_id', $page->id)
                        ->whereNotIn('id', $keepIds)
                        ->delete();
                }
            } catch (\Throwable $e) {
                // Non-blocking: revision logging should never fail a page save
            }
        }

        if (!$isDraft) {
            CapturePageScreenshot::dispatch($pageId)->delay(now()->addSeconds(5));
        }

        return response()->json([
            'success' => true,
            'mode' => $isDraft ? 'draft' : 'publish',
            'published_at' => $hasPublishedCol && $page->published_at ? $page->published_at->toDateTimeString() : null,
        ]);
    }

    // Load builder state
    public function load(Request $request, $id)
    {
        $pageId = $id;
        $page = Page::find($pageId);

        if ($page && !$page->is_main_site) {
            $builderState = Page::where('website_id', $page->website_id)
                ->where('id', $pageId)
                ->first();
        } else {
            $builderState = $page;
        }

        if ($builderState) {
            $hasDraftCol = Schema::hasColumn('pages', 'draft_state');
            $rawPublished = $builderState->state;
            $rawDraft = $hasDraftCol ? $builderState->draft_state : null;

            $activeRaw = !empty($rawDraft) ? $rawDraft : $rawPublished;
            $state = is_string($activeRaw) ? json_decode($activeRaw, true) : $activeRaw;

            if (!is_array($state)) {
                $state = [];
            }
            if (!isset($state['pageSettings'])) {
                $state['pageSettings'] = [];
            }

            $state['pageSettings']['backgroundColor'] = $builderState->background_color ?? '#ffffff';

            $hasUnpublishedDraft = $hasDraftCol && !empty($rawDraft) && json_encode($rawDraft) !== json_encode($rawPublished);

            return response()->json([
                'state' => $state,
                'hasUnpublishedDraft' => $hasUnpublishedDraft,
                'publishedAt' => Schema::hasColumn('pages', 'published_at') && $builderState->published_at
                    ? $builderState->published_at->toDateTimeString()
                    : null,
            ]);
        }

        return response()->json(['state' => null]);
    }

    // List server-side page revisions
    public function revisions($id)
    {
        if (!Schema::hasTable('page_revisions')) {
            return response()->json(['revisions' => []]);
        }

        $revisions = PageRevision::with('user:id,name')
            ->where('page_id', $id)
            ->latest('id')
            ->take(30)
            ->get()
            ->map(function ($rev) {
                $st = is_string($rev->state) ? json_decode($rev->state, true) : $rev->state;
                $count = is_array($st['components'] ?? null) ? count($st['components']) : 0;
                return [
                    'id' => $rev->id,
                    'label' => $rev->label ?: ($rev->is_published ? 'Published' : 'Draft'),
                    'is_published' => (bool) $rev->is_published,
                    'component_count' => $count,
                    'author' => $rev->user->name ?? 'Admin',
                    'created_at' => $rev->created_at ? $rev->created_at->format('M d, Y g:i A') : '',
                ];
            });

        return response()->json(['revisions' => $revisions]);
    }

    // Return a specific revision's state for restoring into the canvas
    public function restoreRevision($id, $revisionId)
    {
        if (!Schema::hasTable('page_revisions')) {
            return response()->json(['success' => false, 'error' => 'Revisions table not available'], 404);
        }

        $rev = PageRevision::where('page_id', $id)->where('id', $revisionId)->first();
        if (!$rev) {
            return response()->json(['success' => false, 'error' => 'Revision not found'], 404);
        }

        $state = is_string($rev->state) ? json_decode($rev->state, true) : $rev->state;

        return response()->json([
            'success' => true,
            'state' => $state,
            'label' => $rev->label,
        ]);
    }

    public function websites()
    {
        $data = Website::all();
        return view('admin.page.websites', compact('data'));
    }
    
    public function mainSitePages()
    {
        $data = Page::mainSite()->orderBy('position')->get();
        $website = null; // No website for main site pages
        $isMainSite = true;
        return view('admin.page.index', compact('data', 'website', 'isMainSite'));
    }

    public function index($websiteId = null)
    {
        if ($websiteId) {
            $website = Website::findOrFail($websiteId);
            $data = Page::with(['website'])
                ->where('website_id', $websiteId)
                ->orderBy('position')
                ->get();
            $isMainSite = false;
            return view('admin.page.index', compact('data', 'website', 'isMainSite'));
        }
        
        // Fallback to all pages if no website specified
        $data = Page::with(['website'])->orderBy('position')->get();
        $website = null;
        $isMainSite = false;
        return view('admin.page.index', compact('data', 'website', 'isMainSite'));
    }

    public function create()
    {
        $data = Website::get();

        return view('admin.page.create',compact('data'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        
         // Validate input
        if ($request->has('is_main_site') && $request->is_main_site) {
            // Creating a main site page
            $nextPosition = Page::mainSite()->max('position') + 1;
            
            $add = new Page;
            $add->user_id = null; // Main site pages don't belong to specific users
            $add->website_id = null; // Main site pages don't belong to specific websites
            $add->is_main_site = true;
            $add->name = $request->name;
            $add->meta_title = $request->meta_title;
            $add->meta_description = $request->meta_description;
            
            // Handle meta image upload
            if ($request->hasFile('meta_image')) {
                $file = $request->file('meta_image');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('meta_images', $filename, 'public');
                $add->meta_image = 'storage/' . $path;
            }
            
            $add->background_color = $request->background_color;
            $add->default = $request->default;
            $add->is_homepage = $request->default == 1; // Set homepage status
            $add->show_in_menu = $request->has('show_in_menu') ? 1 : 0;
            $add->position = $nextPosition;
            $add->status = 1;
            $add->save();
            
            // If this page is set as homepage, remove homepage status from other main site pages
            if ($add->is_homepage) {
                $add->setAsHomepage();
            }
        } else {
            // Creating a regular website page (existing logic)
            $website = Website::find($request->website_id);
            
            // Get the next position for this website
            $nextPosition = Page::where('website_id', $request->website_id)->max('position') + 1;
            
            $add = new Page;
            $add->user_id = $website->user_id;
            $add->website_id = $request->website_id;
            $add->is_main_site = false;
            $add->name = $request->name;
            $add->meta_title = $request->meta_title;
            $add->meta_description = $request->meta_description;
            
            // Handle meta image upload
            if ($request->hasFile('meta_image')) {
                $file = $request->file('meta_image');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('meta_images', $filename, 'public');
                $add->meta_image = 'storage/' . $path;
            }
            
            $add->background_color = $request->background_color;
            $add->default = $request->default;
            $add->is_homepage = $request->default == 1; // Set homepage status
            $add->show_in_menu = $request->has('show_in_menu') ? 1 : 0;
            $add->position = $nextPosition;
            $add->status = 1;
            $add->save();
            
            // If this page is set as homepage, remove homepage status from other pages of this website
            if ($add->is_homepage) {
                $add->setAsHomepage();
            }
        }

        return redirect()->route('admin.page.index',[$add->website_id])->with('success', 'Page created successfully.');
    }

    public function edit($id)
    {
        $data = Page::find($id);
        $website = Website::where('user_id', Auth::user()->id)->get();
        return view('admin.page.edit', compact('data','website'));
    }

    public function update(Request $request, $id)
    {
        $update = Page::find($id);
        $update->name = $request->name;
        $update->meta_title = $request->meta_title;
        $update->meta_description = $request->meta_description;
        
        // Handle meta image upload
        if ($request->hasFile('meta_image')) {
            // Delete old image if exists
            if ($update->meta_image && file_exists(public_path($update->meta_image))) {
                unlink(public_path($update->meta_image));
            }
            
            $file = $request->file('meta_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('meta_images', $filename, 'public');
            $update->meta_image = 'storage/' . $path;
        }
        
        $update->background_color = $request->background_color;
        $update->default = $request->default;
        $update->status = $request->status;
        $update->show_in_menu = $request->has('show_in_menu') ? 1 : 0;
        
        // Handle homepage status
        $newHomepageStatus = $request->default == 1;
        $oldHomepageStatus = $update->is_homepage;
        
        // Handle main site page updates
        if ($request->has('is_main_site') && $request->is_main_site) {
            $update->is_main_site = true;
            $update->user_id = null;
            $update->website_id = null;
        } else {
            $update->is_main_site = false;
            // For regular pages, keep existing website relationship
        }
        
        $update->is_homepage = $newHomepageStatus;
        $update->update();
        
        // If homepage status changed to true, remove from other pages
        if ($newHomepageStatus && !$oldHomepageStatus) {
            $update->setAsHomepage();
        }
        // If homepage status changed to false, just update
        elseif (!$newHomepageStatus && $oldHomepageStatus) {
            $update->removeHomepageStatus();
        }

        return redirect()->route('admin.page.index',[$update->website_id])->with('success', 'Page updated successfully.');
    }

    public function delete($id)
    {
        $delete = Page::find($id);
        $delete->delete();

        return redirect()->route('admin.page.index',[$delete->website_id])->with('success', 'Page deleted successfully.');
    }

    public function show($id)
    {
        $data = Page::with(['website', 'website.header'])->find($id);
        
        // Get active custom fonts for the editor
        $customFonts = \App\Models\CustomFont::active()->get();
        
        return view('admin.page.page-builder', compact('data', 'customFonts'));
    }

    public function componentProperties(Request $request, $component)
    {
        // Map component names to their Blade template paths
        $componentTemplates = [
            'ticket-carousel' => 'admin.page.page-components.ticket-carousel',
            'ticket-category-carousel' => 'admin.page.page-components.ticket-category-carousel',
            'property-category-carousel' => 'admin.page.page-components.property-category-carousel',
            'property-listing-grid' => 'admin.page.page-components.property-listing-grid',
            'product-listing-grid' => 'admin.page.page-components.product-listing-grid',
        ];

        // Check if the component template exists
        if (!isset($componentTemplates[$component])) {
            return response()->json(['error' => 'Component not found'], 404);
        }

        $templatePath = $componentTemplates[$component];

        // Check if the view exists
        if (!view()->exists($templatePath)) {
            return response()->json(['error' => 'Template not found'], 404);
        }

        // Get website context - try request parameter first, then session
        $websiteId = $request->get('website_id') ?? session('current_website_id', 1);
        
        // Get existing component properties if provided
        $componentProperties = [];
        if ($request->has('properties')) {
            $componentProperties = json_decode($request->get('properties'), true) ?: [];
        }
        
        // Render the component template and return it
        try {
            $html = view($templatePath, [
                'currentWebsiteId' => $websiteId,
                'component' => ['properties' => $componentProperties]
            ])->render();
            return response($html, 200, ['Content-Type' => 'text/html']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to render template: ' . $e->getMessage()], 500);
        }
    }
}

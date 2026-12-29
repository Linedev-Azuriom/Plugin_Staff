<?php

namespace Azuriom\Plugin\Staff\Controllers\Admin;

use Azuriom\Http\Controllers\Controller;
use Azuriom\Http\Requests\AttachmentRequest;
use Azuriom\Plugin\Staff\Models\Staff;
use Azuriom\Plugin\Staff\Models\Tag;
use Azuriom\Plugin\Staff\Requests\StaffRequest;
use Azuriom\Plugin\Staff\Support\Promo;
use Azuriom\Plugin\Staff\Support\StaffSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /**
     * Display the team, the roles and the display settings.
     */
    public function index()
    {
        return view('staff::admin.index', [
            'staffs' => Staff::with('tags', 'links')->orderBy('position')->get(),
            'tags' => Tag::withCount('staffs')->orderBy('position')->get(),
            'settings' => StaffSettings::get(),
            'pendingId' => (string) Str::uuid(),
            'promoSites' => Promo::sites(),
            'promoResources' => Promo::resources(),
            'onServeurliste' => Promo::onServeurliste(),
        ]);
    }

    /**
     * Update the order of the members.
     */
    public function updateOrder(Request $request)
    {
        $this->validate($request, [
            'staffs' => ['required', 'array'],
            'staffs.*.id' => ['required', 'integer'],
        ]);

        foreach (array_values($request->input('staffs')) as $index => $staff) {
            Staff::whereKey($staff['id'])->update(['position' => $index + 1]);
        }

        return response()->noContent();
    }

    /**
     * Store a new member.
     */
    public function store(StaffRequest $request)
    {
        $staff = new Staff($request->safe()->only(['name', 'description']));
        $staff->position = (int) Staff::max('position') + 1;

        $this->persist($staff, $request);

        $staff->persistPendingAttachments($request->input('pending_id'));

        return $this->saved($request, trans('staff::admin.staff.created'));
    }

    /**
     * The edit form is a panel of the main page: open it on this member.
     */
    public function edit(Staff $staff)
    {
        return redirect()->to(route('staff.admin.index').'#member-'.$staff->id);
    }

    /**
     * Update an existing member.
     */
    public function update(StaffRequest $request, Staff $staff)
    {
        $staff->fill($request->safe()->only(['name', 'description']));

        $this->persist($staff, $request);

        return $this->saved($request, trans('staff::admin.staff.updated'));
    }

    /**
     * Delete a member.
     */
    public function destroy(Staff $staff)
    {
        $staff->tags()->detach();
        $staff->links()->delete();
        $staff->delete();

        return redirect()->route('staff.admin.index')
            ->with('success', trans('staff::admin.staff.deleted'));
    }

    /**
     * Store an image inserted in the description of an existing member.
     */
    public function storeAttachment(AttachmentRequest $request, Staff $staff)
    {
        return response()->json(['location' => $staff->storeAttachment($request->file('file'))]);
    }

    /**
     * Store an image inserted in the description of a member not created yet.
     */
    public function pendingAttachment(AttachmentRequest $request, string $pendingId)
    {
        return response()->json(['location' => Staff::storePendingAttachment($pendingId, $request->file('file'))]);
    }

    protected function persist(Staff $staff, StaffRequest $request): void
    {
        if ($request->hasFile('image')) {
            $staff->storeImage($request->file('image'));
        } elseif ($request->boolean('remove_image')) {
            $staff->deleteImage();
        }

        DB::transaction(function () use ($staff, $request) {
            $staff->save();
            $staff->tags()->sync($request->validated('tags') ?? []);
            $this->syncLinks($staff, $request->validated('link') ?? []);
        });
    }

    /**
     * The form always sends the full list, in order: what is missing was removed.
     */
    protected function syncLinks(Staff $staff, array $links): void
    {
        $existing = $staff->links()->get()->keyBy('id');
        $kept = [];

        foreach (array_values($links) as $index => $data) {
            // Un id inconnu ou appartenant à un autre membre est traité comme un ajout.
            $link = $existing->get($data['id'] ?? null) ?? $staff->links()->make();

            $link->fill([
                'name' => $data['name'],
                'url' => $data['url'],
                'icon' => $data['icon'],
                'position' => $index + 1,
            ])->save();

            $kept[] = $link->id;
        }

        $staff->links()->whereNotIn('id', $kept)->delete();
    }

    protected function saved(Request $request, string $message)
    {
        $request->session()->flash('success', $message);

        return $request->expectsJson()
            ? response()->json(['message' => $message])
            : redirect()->route('staff.admin.index');
    }
}

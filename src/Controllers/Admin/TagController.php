<?php

namespace Azuriom\Plugin\Staff\Controllers\Admin;

use Azuriom\Http\Controllers\Controller;
use Azuriom\Plugin\Staff\Models\Tag;
use Azuriom\Plugin\Staff\Requests\TagRequest;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function updateOrder(Request $request)
    {
        $this->validate($request, [
            'tags' => ['required', 'array'],
            'tags.*.id' => ['required', 'integer'],
        ]);

        foreach (array_values($request->input('tags')) as $index => $tag) {
            Tag::whereKey($tag['id'])->update(['position' => $index + 1]);
        }

        return response()->noContent();
    }

    public function store(TagRequest $request)
    {
        $tag = new Tag($request->validated());
        $tag->position = (int) Tag::max('position') + 1;
        $tag->save();

        // Création rapide depuis la fiche d'un membre : la page n'est pas rechargée.
        if ($request->expectsJson()) {
            return response()->json($tag->only('id', 'name', 'color'), 201);
        }

        return redirect()->route('staff.admin.index')
            ->with('success', trans('staff::admin.tag.created'));
    }

    /**
     * The edit form is a dialog of the main page: open it on this role.
     */
    public function edit(Tag $tag)
    {
        return redirect()->to(route('staff.admin.index').'#role-'.$tag->id);
    }

    public function update(TagRequest $request, Tag $tag)
    {
        $tag->update($request->validated());

        return redirect()->route('staff.admin.index')
            ->with('success', trans('staff::admin.tag.updated'));
    }

    public function destroy(Tag $tag)
    {
        $tag->staffs()->detach();
        $tag->delete();

        return redirect()->route('staff.admin.index')
            ->with('success', trans('staff::admin.tag.deleted'));
    }
}

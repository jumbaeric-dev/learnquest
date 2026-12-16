<?php

namespace App\Http\Controllers\Api\V1\Parent;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreChildRequest;
use App\Http\Requests\Api\V1\UpdateChildRequest;
use App\Http\Resources\Api\ChildResource;
use App\Models\Child;
use App\Models\User;
use App\Services\ParentPortal\ParentChildManagementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChildrenController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $children = $request->user()->children()
            ->with('streak')
            ->orderBy('first_name')
            ->get()
            ->map(fn (Child $child): array => $this->childPayload($child, $request))
            ->all();

        return response()->json(['data' => $children]);
    }

    public function store(StoreChildRequest $request, ParentChildManagementService $management): JsonResponse
    {
        $result = $management->create($this->parent($request), $request->validated());

        return response()->json(['data' => [
            'child' => $this->childPayload($result['child'], $request),
            'credentials' => [
                'username' => $result['child']->username,
                'pin' => $result['pin'],
            ],
        ]], 201);
    }

    public function update(
        UpdateChildRequest $request,
        int $child,
        ParentChildManagementService $management,
    ): JsonResponse {
        $updated = $management->update($this->parent($request), $child, $request->validated());

        return response()->json(['data' => $this->childPayload($updated, $request)]);
    }

    public function setActive(Request $request, int $child, ParentChildManagementService $management): JsonResponse
    {
        $data = $request->validate(['is_active' => ['required', 'boolean']]);
        $updated = $management->setActive($this->parent($request), $child, (bool) $data['is_active']);

        return response()->json(['data' => $this->childPayload($updated, $request)]);
    }

    public function resetPin(Request $request, int $child, ParentChildManagementService $management): JsonResponse
    {
        $parent = $this->parent($request);
        $pin = $management->resetPin($parent, $child);
        $username = $parent->children()->whereKey($child)->value('username');

        return response()->json(['data' => [
            'username' => $username,
            'pin' => $pin,
        ]]);
    }

    public function destroy(Request $request, int $child, ParentChildManagementService $management): JsonResponse
    {
        $management->remove($this->parent($request), $child);

        return response()->json(['data' => ['deleted' => true]]);
    }

    private function childPayload(Child $child, Request $request): array
    {
        return array_merge(
            (new ChildResource($child))->resolve($request),
            [
                'date_of_birth' => $child->date_of_birth?->toDateString(),
                'is_active' => (bool) $child->is_active,
            ],
        );
    }

    private function parent(Request $request): User
    {
        $parent = $request->user();
        abort_unless($parent instanceof User && $parent->isParent(), 403);

        return $parent;
    }
}

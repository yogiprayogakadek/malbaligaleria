<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Services\FacilityService;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class FacilityController extends Controller
{
    public function __construct(protected FacilityService $facilityService) {}

    public function index(Request $request)
    {
        if ($request->ajax() || $request->has('draw')) {
            $query = Facility::query()
                ->when($request->filled('status') && $request->status !== 'all', function ($query) use ($request) {
                    $query->where('is_active', $request->status === 'active');
                })
                ->orderBy('sort_order')
                ->orderBy('id');

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('checkbox', function (Facility $facility) {
                    if (! auth()->user()->can('edit facilities')) {
                        return '';
                    }

                    return sprintf(
                        '<input type="checkbox" class="form-check-input select-facility" value="%d" aria-label="Select %s">',
                        $facility->id,
                        e($facility->name)
                    );
                })
                ->addColumn('image', fn (Facility $facility) => sprintf(
                    '<img src="%s" alt="%s" width="150" height="100" class="rounded-1" style="object-fit:cover">',
                    asset('storage/'.$facility->image_path),
                    e($facility->name)
                ))
                ->addColumn('information', function (Facility $facility) {
                    $caption = $facility->caption
                        ? '<div class="text-body-secondary mt-1">'.e($facility->caption).'</div>'
                        : '';
                    $location = $facility->location
                        ? '<div class="small mt-2"><i class="ti ti-map-pin me-1 text-warning"></i>'.e($facility->location).'</div>'
                        : '';
                    $description = $facility->description
                        ? '<div class="small text-body-secondary mt-2" style="max-width:560px;white-space:normal;line-height:1.5">'.nl2br(e($facility->description)).'</div>'
                        : '';

                    return '<div style="min-width:260px;white-space:normal">'
                        .'<div class="fw-semibold text-body">'.e($facility->name).'</div>'
                        .$caption.$location.$description
                        .'</div>';
                })
                ->editColumn('sort_order', function (Facility $facility) {
                    if (! auth()->user()->can('edit facilities')) {
                        return $facility->sort_order;
                    }

                    return sprintf(
                        '<input type="number" class="form-control form-control-sm text-center input-sort-order" value="%d" data-id="%d" style="width:80px;margin:0 auto" min="0" aria-label="Sort order for %s">',
                        $facility->sort_order,
                        $facility->id,
                        e($facility->name)
                    );
                })
                ->addColumn('status', function (Facility $facility) {
                    $class = $facility->is_active ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger';
                    $label = $facility->is_active ? 'Active' : 'Inactive';

                    if (! auth()->user()->can('edit facilities')) {
                        return sprintf('<span class="badge %s py-2 px-3">%s</span>', $class, $label);
                    }

                    return sprintf(
                        '<button type="button" class="btn-toggle-status badge %s border-0 py-2 px-3" data-id="%d">%s</button>',
                        $class,
                        $facility->id,
                        $label
                    );
                })
                ->addColumn('action', function (Facility $facility) {
                    $actions = '';
                    if (auth()->user()->can('edit facilities')) {
                        $actions .= sprintf(
                            '<a class="btn bg-primary-subtle text-primary" href="%s"><i class="ti ti-pencil fs-4 me-1"></i>Edit</a>',
                            route('admin.facilities.edit', $facility)
                        );
                    }
                    if (auth()->user()->can('delete facilities')) {
                        $actions .= sprintf(
                            '<button type="button" class="btn bg-danger-subtle text-danger btn-delete" data-id="%d"><i class="ti ti-trash fs-4 me-1"></i>Delete</button>',
                            $facility->id
                        );
                    }

                    return '<div class="d-inline-flex align-items-center gap-1 flex-nowrap">'.$actions.'</div>';
                })
                ->rawColumns(['checkbox', 'image', 'information', 'sort_order', 'status', 'action'])
                ->make(true);
        }

        return view('backend.admin.facilities.index');
    }

    public function create()
    {
        return view('backend.admin.facilities.create');
    }

    public function store(Request $request)
    {
        $this->facilityService->create($this->validatedData($request, true));

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Facility saved successfully.');
    }

    public function edit(Facility $facility)
    {
        return view('backend.admin.facilities.edit', compact('facility'));
    }

    public function update(Request $request, Facility $facility)
    {
        $this->facilityService->update($facility->id, $this->validatedData($request));

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Facility updated successfully.');
    }

    public function toggleActive(Facility $facility)
    {
        $updated = $this->facilityService->update($facility->id, [
            'is_active' => ! $facility->is_active,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Facility status updated successfully.',
            'is_active' => $updated->is_active,
        ]);
    }

    public function batchStatus(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:facilities,id'],
            'is_active' => ['required', 'boolean'],
        ]);

        Facility::whereIn('id', $validated['ids'])->get()
            ->each->update(['is_active' => $validated['is_active']]);

        return response()->json([
            'success' => true,
            'message' => $validated['is_active']
                ? 'Selected facilities enabled successfully.'
                : 'Selected facilities disabled successfully.',
        ]);
    }

    public function batchClearSort(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:facilities,id'],
        ]);

        Facility::whereIn('id', $validated['ids'])->get()
            ->each->update(['sort_order' => 0]);

        return response()->json([
            'success' => true,
            'message' => 'Sort order reset for selected facilities.',
        ]);
    }

    public function updateSort(Request $request, Facility $facility)
    {
        $validated = $request->validate([
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $this->facilityService->update($facility->id, $validated);

        return response()->json([
            'success' => true,
            'message' => 'Sort order updated successfully.',
        ]);
    }

    public function destroy(Facility $facility)
    {
        $this->facilityService->delete($facility->id);

        return response()->json([
            'success' => true,
            'message' => 'Facility moved to the Recycle Bin.',
        ]);
    }

    private function validatedData(Request $request, bool $imageRequired = false): array
    {
        return $request->validate([
            'image' => [
                $imageRequired ? 'required' : 'nullable',
                'image',
                'mimes:jpeg,jpg,png,webp',
                'max:2048',
            ],
            'name' => ['required', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:2000'],
            'location' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);
    }
}

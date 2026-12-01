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
        if ($request->ajax()) {
            $query = Facility::query()
                ->when($request->filled('status') && $request->status !== 'all', function ($query) use ($request) {
                    $query->where('is_active', $request->status === 'active');
                })
                ->orderBy('sort_order')
                ->orderBy('id');

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('image', fn (Facility $facility) => sprintf(
                    '<img src="%s" alt="%s" width="120" height="80" class="rounded-2" style="object-fit:cover">',
                    asset('storage/'.$facility->image_path),
                    e($facility->name)
                ))
                ->addColumn('status', function (Facility $facility) {
                    $class = $facility->is_active ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger';
                    $label = $facility->is_active ? 'Active' : 'Inactive';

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
                            '<a class="btn mb-1 bg-primary-subtle text-primary" href="%s"><i class="ti ti-pencil fs-4 me-1"></i>Edit</a> ',
                            route('admin.facilities.edit', $facility)
                        );
                    }
                    if (auth()->user()->can('delete facilities')) {
                        $actions .= sprintf(
                            '<button type="button" class="btn mb-1 bg-danger-subtle text-danger btn-delete" data-id="%d"><i class="ti ti-trash fs-4 me-1"></i>Delete</button>',
                            $facility->id
                        );
                    }

                    return $actions;
                })
                ->rawColumns(['image', 'status', 'action'])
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

<?php

namespace App\Http\Controllers;

use App\Models\ItinerarySegment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ItinerarySegmentController extends Controller
{
    private function ownedPlan(Request $request, int $planId): void
    {
        abort_unless(
            DB::table('plans')->where('id', $planId)->where('user_id', $request->user()->id)->exists(),
            404,
            'Plan not found'
        );
    }

    private function rules(): array
    {
        return [
            'segment_order' => ['required', 'integer', 'min:0'],
            'transport_type' => ['required', Rule::in(['flight', 'train', 'bus', 'tram', 'metro', 'walk', 'other'])],
            'from_name' => ['required', 'string', 'max:255'],
            'to_name' => ['required', 'string', 'max:255'],
            'provider' => ['nullable', 'string', 'max:255'],
            'departure_at' => ['nullable', 'date'],
            'arrival_at' => ['nullable', 'date', 'after_or_equal:departure_at'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'currency' => ['nullable', 'required_with:price', 'string', 'size:3'],
            'booking_url' => ['nullable', 'url', 'max:2048'],
            'details' => ['nullable', 'array'],
        ];
    }

    public function index(Request $request, int $planId)
    {
        $this->ownedPlan($request, $planId);

        return ItinerarySegment::where('plan_id', $planId)
            ->orderBy('segment_order')
            ->orderBy('id')
            ->get();
    }

    public function store(Request $request, int $planId)
    {
        $this->ownedPlan($request, $planId);
        $data = $request->validate($this->rules());

        // For now, entries are user-entered; no live ticket API is connected.
        $segment = ItinerarySegment::create([
            ...$data,
            'plan_id' => $planId,
            'data_source' => 'manual',
        ]);

        return response()->json($segment, 201);
    }

    public function update(Request $request, int $planId, int $segmentId)
    {
        $this->ownedPlan($request, $planId);
        $segment = ItinerarySegment::where('plan_id', $planId)->findOrFail($segmentId);
        $data = $request->validate($this->rules());
        $segment->update($data);

        return response()->json($segment->refresh());
    }

    public function destroy(Request $request, int $planId, int $segmentId)
    {
        $this->ownedPlan($request, $planId);
        ItinerarySegment::where('plan_id', $planId)->findOrFail($segmentId)->delete();

        return response()->json(['message' => 'Segment deleted']);
    }
}

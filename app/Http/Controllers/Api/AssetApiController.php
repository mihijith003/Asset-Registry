<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\AssetSubType;
use App\Models\AssetType;
use App\Models\Brand;
use App\Support\Depreciation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * Inbound integration API: another system pushes its assets here and they are registered in the Asset Registry.
 */
class AssetApiController extends Controller
{
    /**
     * GET /api/v1/assets/schema - the fields the other side must send, plus the valid type / sub type codes.
     */
    public function schema(): JsonResponse
    {
        return response()->json([
            'endpoint' => ['method' => 'POST', 'url' => url('/api/v1/assets')],
            'fields' => [
                ['name' => 'external_reference', 'type' => 'string(100)', 'required' => true, 'description' => "Your unique id for the asset. Sending the same value again does not create a duplicate."],
                ['name' => 'asset_type_code', 'type' => 'string', 'required' => true, 'description' => 'Asset type code, see "asset_types" below.'],
                ['name' => 'asset_sub_type_code', 'type' => 'string', 'required' => true, 'description' => 'Sub type code, must belong to the asset type.'],
                ['name' => 'cost', 'type' => 'decimal', 'required' => true, 'description' => 'Purchase cost, >= 0.'],
                ['name' => 'useful_life_months', 'type' => 'integer', 'required' => true, 'description' => '1 - 600.'],
                ['name' => 'monthly_depreciation', 'type' => 'decimal', 'required' => true, 'description' => '>= 0.01. monthly_depreciation x useful_life_months must not exceed cost.'],
                ['name' => 'brand_name', 'type' => 'string(100)', 'required' => false, 'description' => 'Matched to an existing brand by name; kept as free text otherwise.'],
                ['name' => 'model', 'type' => 'string(100)', 'required' => false],
                ['name' => 'purchase_date', 'type' => 'date YYYY-MM-DD', 'required' => false],
                ['name' => 'financial_year', 'type' => 'string', 'required' => false, 'description' => 'One of "financial_years" below.'],
                ['name' => 'supplier', 'type' => 'string(150)', 'required' => false],
                ['name' => 'po_reference', 'type' => 'string(100)', 'required' => false],
                ['name' => 'invoice_reference', 'type' => 'string(100)', 'required' => false],
                ['name' => 'location', 'type' => 'string(150)', 'required' => false],
                ['name' => 'comments', 'type' => 'string(1000)', 'required' => false],
            ],
            'asset_types' => AssetType::with('subTypes')->orderBy('type_name')->get()->map(fn ($t) => [
                'code' => $t->type_code,
                'name' => $t->type_name,
                'sub_types' => $t->subTypes->map(fn ($s) => ['code' => $s->sub_type_code, 'name' => $s->sub_type_name])->values(),
            ])->values(),
            'financial_years' => Depreciation::financialYearOptions(),
        ]);
    }

    /**
     * POST /api/v1/assets - register one asset. 201 when created, 200 when external_reference already exists.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'external_reference' => ['required', 'string', 'max:100'],
            'asset_type_code' => ['required', 'string', 'exists:asset_types,type_code'],
            'asset_sub_type_code' => ['required', 'string'],
            'brand_name' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'financial_year' => ['nullable', 'string', 'in:' . implode(',', Depreciation::financialYearOptions())],
            'cost' => ['required', 'numeric', 'min:0'],
            'purchase_date' => ['nullable', 'date_format:Y-m-d'],
            'supplier' => ['nullable', 'string', 'max:150'],
            'po_reference' => ['nullable', 'string', 'max:100'],
            'invoice_reference' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:150'],
            'useful_life_months' => ['required', 'integer', 'min:1', 'max:600'],
            'monthly_depreciation' => [
                'required',
                'numeric',
                'min:0.01',
                function (string $attribute, mixed $value, \Closure $fail) use ($request) {
                    $cost = (float) $request->input('cost', 0);
                    $months = (int) $request->input('useful_life_months', 0);

                    if ($months > 0 && round((float) $value * $months, 2) > round($cost, 2)) {
                        $fail('Total depreciation (monthly_depreciation x useful_life_months) cannot exceed the cost.');
                    }
                },
            ],
            'comments' => ['nullable', 'string', 'max:1000'],
        ]);

        $validator->after(function ($v) use ($request) {
            if ($v->errors()->has('asset_type_code')) {
                return;
            }
            $type = AssetType::where('type_code', $request->input('asset_type_code'))->first();
            $exists = $type && AssetSubType::where('asset_type_id', $type->id)
                ->where('sub_type_code', $request->input('asset_sub_type_code'))->exists();
            if (! $exists) {
                $v->errors()->add('asset_sub_type_code', 'This sub type code does not exist under the given asset type.');
            }
        });

        $data = $validator->validate();

        $existing = Asset::withTrashed()->where('external_reference', $data['external_reference'])->first();
        if ($existing) {
            return $this->respond($existing, false);
        }

        $type = AssetType::where('type_code', $data['asset_type_code'])->first();
        $subType = AssetSubType::where('asset_type_id', $type->id)->where('sub_type_code', $data['asset_sub_type_code'])->first();
        $brand = ! empty($data['brand_name']) ? Brand::where('name', $data['brand_name'])->first() : null;

        $monthly = round((float) $data['monthly_depreciation'], 2);
        $months = (int) $data['useful_life_months'];

        $attributes = collect($data)->except(['asset_type_code', 'asset_sub_type_code'])->all();
        $attributes += [
            'asset_type_id' => $type->id,
            'asset_sub_type_id' => $subType->id,
            'brand_id' => $brand?->id,
            'useful_life_months' => $months,
            'monthly_depreciation' => $monthly,
            'residual_value' => max(0.0, round((float) $data['cost'] - $monthly * $months, 2)),
            'source_system' => substr((string) $request->header('X-Source-System', 'api'), 0, 50),
        ];

        try {
            $asset = DB::transaction(function () use ($attributes) {
                $attributes['asset_code'] = Asset::generateCode($attributes['asset_type_id'], $attributes['asset_sub_type_id']);
                $asset = Asset::create($attributes);
                $asset->addInitialLayer();

                return $asset;
            });
        } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
            // Two pushes of the same external_reference raced: return the winner instead of failing.
            $existing = Asset::withTrashed()->where('external_reference', $data['external_reference'])->first();
            if ($existing) {
                return $this->respond($existing, false);
            }
            throw $e;
        }

        ActivityLog::create([
            'user_id' => null,
            'action' => 'Asset Registered (API)',
            'description' => "Asset {$asset->asset_code} registered via API from {$asset->source_system} (ref {$asset->external_reference}).",
            'status' => 1,
        ]);

        return $this->respond($asset, true);
    }

    private function respond(Asset $asset, bool $created): JsonResponse
    {
        $asset = $asset->fresh();
        return response()->json([
            'created' => $created,
            'asset' => [
                'id' => $asset->id,
                'asset_code' => $asset->asset_code,
                'external_reference' => $asset->external_reference,
                'cost' => $asset->cost,
                'residual_value' => $asset->residual_value,
            ],
        ], $created ? 201 : 200);
    }
}

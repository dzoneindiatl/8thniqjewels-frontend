<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\CouponUse;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    public function index()
    {
        $user = Auth::guard('customer')->user();

        if (!$user || (int) $user->user_role_id !== 5) {
            return response()->json([
                'success' => false,
                'message' => 'Only affiliate accounts can view coupons.',
            ], 403);
        }

        $table = (new Coupon())->getTable();
        if (!Schema::hasColumn($table, 'created_by')) {
            return response()->json(['success' => true, 'coupons' => []]);
        }

        $couponPage = Coupon::with('coupon_user')->where('created_by', $user->id)
            ->orderByDesc('id')
            ->paginate(10);
        $couponPrefix = $user->couponCodePrefix();
        $couponUsesByCoupon = CouponUse::with('user:id,name')
            ->whereIn('coupon_id', collect($couponPage->items())->pluck('id'))
            ->select('coupon_uses.*')
            ->selectSub(
                DB::table('orders')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('orders.user_id', 'coupon_uses.user_id')
                    ->whereColumn('orders.id', '<', 'coupon_uses.order_id'),
                'previous_order_count'
            )
            ->get()
            ->groupBy('coupon_id');

        $coupons = collect($couponPage->items())->map(function (Coupon $coupon) use ($couponPrefix, $couponUsesByCoupon) {
                $endDate = $coupon->end_date ? substr((string) $coupon->end_date, 0, 10) : '';
                $couponUses = $couponUsesByCoupon->get($coupon->id, collect());
                $redeemers = $couponUses->map(function (CouponUse $couponUse) {
                    $name = $couponUse->user->name ?? 'Customer #' . $couponUse->user_id;
                    $userType = $couponUse->order_id === null
                        ? 'Unknown'
                        : ((int) $couponUse->previous_order_count > 0 ? 'Repeat' : 'New');

                    return [
                        'name' => $name,
                        'user_type' => $userType,
                    ];
                })->unique('name')->values();
                $usedBy = $redeemers->pluck('name')->values();
                $userTypes = $redeemers->map(function (array $redeemer) {
                    return $redeemer['name'] . ' (' . $redeemer['user_type'] . ')';
                })->values();
                $hasExpiredUnused = $endDate !== ''
                    && Carbon::parse($endDate)->lt(Carbon::today())
                    && $couponUses->isEmpty();

                return [
                    'id' => $coupon->id,
                    'name' => $coupon->name ?? $coupon->coupon_name ?? '',
                    'coupon_code' => $coupon->coupon_code,
                    'coupon_code_suffix' => str_starts_with($coupon->coupon_code, $couponPrefix)
                        ? substr($coupon->coupon_code, strlen($couponPrefix))
                        : $coupon->coupon_code,
                    'discount_type' => $coupon->discount_type,
                    'discount_value' => $coupon->discount_value,
                    'min_cart_value' => $coupon->min_cart_value ?? $coupon->min_amount ?? null,
                    'max_discount' => $coupon->max_discount,
                    'start_date' => $coupon->start_date ? substr((string) $coupon->start_date, 0, 10) : '',
                    'end_date' => $endDate,
                    'has_expired_unused' => $hasExpiredUnused,
                    'used_by' => $usedBy,
                    'user_types' => $userTypes,
                    'coupon_type' => $coupon->coupon_user->isNotEmpty() ? 'Private' : 'Public',
                    'is_unlimited' => (int) ($coupon->is_unlimited ?? 0),
                    'available_coupons' => $coupon->available_coupons,
                    'per_user_avalibity' => $coupon->per_user_avalibity,
                    'is_active' => (int) ($coupon->is_active ?? 0),
                    'customer_ids' => $coupon->coupon_user->pluck('user_id')->map(static function ($id) {
                        return (int) $id;
                    })->values(),
                ];
            })->values();

        return response()->json([
            'success' => true,
            'coupons' => $coupons,
            'pagination' => [
                'current_page' => $couponPage->currentPage(),
                'last_page' => $couponPage->lastPage(),
                'per_page' => $couponPage->perPage(),
                'total' => $couponPage->total(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::guard('customer')->user();

        if (!$user || (int) $user->user_role_id !== 5) {
            return response()->json([
                'success' => false,
                'message' => 'Only affiliate accounts can create coupons.',
            ], 403);
        }

        $columns = Schema::getColumnListing((new Coupon())->getTable());
        $couponId = filter_var($request->input('coupon_id'), FILTER_VALIDATE_INT);
        $couponPrefix = $user->couponCodePrefix();
        $couponCodeMaxLength = max(1, 100 - strlen($couponPrefix));

        $hasParentId = Schema::hasColumn('users', 'parent_id');
        $validator = Validator::make($request->all(), [
            'coupon_id' => ['nullable', 'integer', 'exists:coupons,id'],
            'name' => ['required', 'string', 'max:255'],
            'coupon_code' => ['required', 'string', 'max:' . $couponCodeMaxLength, 'regex:/^[A-Za-z0-9]+$/'],
            'discount_type' => ['required', Rule::in(['flat', 'percentage'])],
            'discount_value' => ['required', 'numeric', 'gt:0'],
            'min_cart_value' => ['nullable', 'numeric', 'min:0'],
            'max_discount' => ['nullable', 'numeric', 'min:0'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:today'],
            'customer_id' => ['nullable', 'integer', 'exists:users,id'],
            'is_active' => ['required', 'boolean'],
        ], [
            'end_date.required' => 'Please choose an expiry date.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please correct the highlighted fields.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $customerIds = empty($data['customer_id']) ? [] : [(int) $data['customer_id']];
        if ($customerIds && !$hasParentId) {
            return response()->json([
                'success' => false,
                'message' => 'Customer assignment is unavailable until the user parent_id migration is applied.',
            ], 422);
        }

        if ($customerIds) {
            $eligibleCustomerIds = User::where('parent_id', $user->id)
                ->where('user_role_id', 4)
                ->whereIn('id', $customerIds)
                ->pluck('id')
                ->map(static function ($id) {
                    return (int) $id;
                })->all();

            if (count($eligibleCustomerIds) !== count(array_unique($customerIds))) {
                return response()->json([
                    'success' => false,
                    'message' => 'Select only customers linked to your affiliate account.',
                    'errors' => ['customer_ids' => ['One or more selected customers are not available.']],
                ], 422);
            }
        }

        $maximumPercentage = min(100, (float) ($user->referal_max_percentage ?? 0));
        if ($data['discount_type'] === 'percentage' && $data['discount_value'] > $maximumPercentage) {
            return response()->json([
                'success' => false,
                'message' => 'Please correct the highlighted fields.',
            'errors' => ['discount_value' => ["Percentage discounts cannot exceed {$maximumPercentage}%."]],
            ], 422);
        }

        if (!empty($data['start_date']) && !empty($data['end_date']) && $data['end_date'] < $data['start_date']) {
            return response()->json([
                'success' => false,
                'message' => 'Please correct the highlighted fields.',
                'errors' => ['end_date' => ['The end date must be on or after the start date.']],
            ], 422);
        }

        $coupon = new Coupon();
        if (!empty($couponId)) {
            if (!in_array('created_by', $columns, true)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Editing existing coupons is not available.',
                ], 422);
            }

            $coupon = Coupon::where('created_by', $user->id)->find($couponId);
            if (!$coupon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Coupon not found.',
                ], 404);
            }
        }

        $fullCouponCode = $couponPrefix . $data['coupon_code'];
        $duplicateCouponCode = Coupon::where('coupon_code', $fullCouponCode)
            ->when($coupon->exists, function ($query) use ($coupon) {
                $query->where('id', '!=', $coupon->id);
            })
            ->exists();
        if ($duplicateCouponCode) {
            return response()->json([
                'success' => false,
                'message' => 'Please correct the highlighted fields.',
                'errors' => ['coupon_code' => ['The coupon code has already been taken.']],
            ], 422);
        }

        $attributes = [
            'name' => $data['name'],
            'coupon_name' => $data['name'],
            'coupon_code' => $fullCouponCode,
            'discount_type' => $data['discount_type'],
            'discount_value' => $data['discount_value'],
            'max_discount' => $data['max_discount'] ?? null,
            'start_date' => $data['start_date'] ?? null,
            'end_date' => $data['end_date'] ?? null,
            'is_unlimited' => $customerIds ? 1 : 0,
            'available_coupons' => $customerIds
                ? 0
                : max(0, 1 - ($coupon->exists ? CouponUse::where('coupon_id', $coupon->id)->count() : 0)),
            'per_user_avalibity' => 1,
            'is_active' => (int) $data['is_active'],
            'show_on_detail' => 1,
            'coupon_type' => 2,
            'user_type' => 1,
        ];

        $minimumCartColumn = in_array('min_cart_value', $columns, true)
            ? 'min_cart_value'
            : (in_array('min_amount', $columns, true) ? 'min_amount' : null);
        if ($minimumCartColumn) {
            $attributes[$minimumCartColumn] = $data['min_cart_value'] ?? null;
        }

        if (!$coupon->exists && in_array('created_by', $columns, true)) {
            $attributes['created_by'] = $user->id;
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($coupon, $attributes, $columns, $customerIds) {
            $coupon->fill(array_intersect_key($attributes, array_flip($columns)));
            $coupon->save();
            $coupon->customers()->sync($customerIds);
        });

        return response()->json([
            'success' => true,
            'message' => 'Coupon saved successfully.',
            'coupon_id' => $coupon->id,
        ]);
    }

    public function destroy(Coupon $coupon)
    {
        $user = Auth::guard('customer')->user();

        if (!$user || (int) $user->user_role_id !== 5) {
            return response()->json([
                'success' => false,
                'message' => 'Only affiliate accounts can delete coupons.',
            ], 403);
        }

        if (!Schema::hasColumn($coupon->getTable(), 'created_by')) {
            return response()->json([
                'success' => false,
                'message' => 'Coupon deletion is unavailable.',
            ], 422);
        }

        if ((int) $coupon->created_by !== (int) $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Coupon not found.',
            ], 404);
        }

        $deleteResult = DB::transaction(function () use ($coupon, $user) {
            $coupon = Coupon::where('created_by', $user->id)
                ->lockForUpdate()
                ->find($coupon->id);

            if (!$coupon) {
                return 'not_found';
            }

            if (CouponUse::where('coupon_id', $coupon->id)->exists()) {
                return 'used';
            }

            $coupon->customers()->detach();
            $coupon->delete();

            return 'deleted';
        });

        if ($deleteResult === 'used') {
            return response()->json([
                'success' => false,
                'message' => 'Coupons that have been used cannot be deleted.',
            ], 409);
        }

        if ($deleteResult === 'not_found') {
            return response()->json([
                'success' => false,
                'message' => 'Coupon not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Coupon deleted successfully.',
        ]);
    }
}
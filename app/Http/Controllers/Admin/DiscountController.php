<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiscountCode;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Repositories\Contracts\DiscountRepositoryInterface;

class DiscountController extends Controller
{
    public function __construct(private DiscountRepositoryInterface $discounts) {}

    private function rules(?int $id = null): array
    {
        $currentUsed = $id ? $this->discounts->currentUsedCount($id) : 0;

        return [
            'code' => [
                'required','string','max:50',
                Rule::unique('discounts','code')->ignore($id ?? 0),
            ],
            'description'       => ['nullable','string','max:255'],
            'type'              => ['required','in:fixed,percentage,reward_multiplier'],

            'value'             => [
                'required','numeric',
                function($attr, $val, $fail) {
                    $type = request('type');
                    if ($type === 'percentage' && ($val < 0 || $val > 100)) {
                        $fail('Percentage must be between 0 and 100.');
                    }
                    if ($type === 'reward_multiplier' && $val < 1) {
                        $fail('Multiplier must be at least 1 (e.g., 2 = x2).');
                    }
                    if ($type === 'fixed' && $val < 0) {
                        $fail('Fixed discount cannot be negative.');
                    }
                }
            ],

            // You asked to require both dates & minimum_purchase
            'valid_from'        => ['required','date'],
            'valid_till'        => ['required','date','after_or_equal:valid_from'],
            'minimum_purchase'  => ['required','numeric'],
            'redeem_cost'       => ['required','integer','min:0'],

            'usage_limit'       => [
                'nullable','integer','min:1',
                function ($attribute, $value, $fail) use ($currentUsed) {
                    if ($value !== null && $value < $currentUsed) {
                        $fail("Usage limit cannot be less than current usage ({$currentUsed}).");
                    }
                },
            ],
        ];
    }

    private function normalize(array $data): array
    {
        foreach (['description','valid_from','valid_till','usage_limit'] as $k) {
            if (array_key_exists($k,$data) && $data[$k] === '') $data[$k] = null;
        }
        foreach (['minimum_purchase','value','redeem_cost'] as $k) {
            if (array_key_exists($k,$data) && $data[$k] === '') $data[$k] = 0;
        }
        return $data;
    }

    public function index(Request $req)
    {
        $items = $this->discounts->paginateForAdmin($req->q);
        return view('admin.discounts.index', compact('items'));
    }

    public function create()
    {
        return view('admin.discounts.create', ['item'=>new DiscountCode()]);
    }

    public function store(Request $request)
    {
        $data = $this->normalize($request->validate($this->rules()));
        $this->discounts->create($data);
        return redirect()->route('admin.discounts')->with('success','Discount code created');
    }

    public function show(DiscountCode $discount)
    {
        return view('admin.discounts.show', ['item'=>$discount]);
    }

    public function edit(DiscountCode $discount)
    {
        return view('admin.discounts.edit', ['item'=>$discount]);
    }

    public function update(Request $request, DiscountCode $discount)
    {
        $data = $this->normalize($request->validate($this->rules($discount->id)));
        $this->discounts->update($discount, $data);
        return redirect()->route('admin.discounts')->with('success','Updated');
    }

    public function destroy(DiscountCode $discount)
    {
        $this->discounts->delete($discount);
        return back()->with('success','Deleted');
    }
}

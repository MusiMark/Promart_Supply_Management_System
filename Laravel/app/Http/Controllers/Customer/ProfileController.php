<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\PaymentPreference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;


class ProfileController extends Controller
{
    public function index(){
        // Orders
        $user = Auth::user();

        $recentOrders = $user->orders()
            ->select('id', 'created_at', 'amount', 'status')
            ->withSum('items as items_count', 'quantity')
            ->orderBy('delivery_date')
            ->limit(3)
            ->get();

        $totalOrders = $user->orders()->count();

        $totalSpent = $user->orders()->where('status', 'delivered')->sum('amount');

        // Addresses
        $addresses = Auth::user()->addresses;
        $primaryAddress = Auth::user()?->customer?->primaryAddress?->id;

        // Wishlist
        $userWishlist = DB::table('wishlist_items as w')->where('user_id',Auth::id());
        $totalWishlistProducts = (clone $userWishlist)->count();

        return view('customer.profile.profile',[
            'totalSpent' => $totalSpent,
            'totalOrders' => $totalOrders,
            'totalWishlistProducts' => $totalWishlistProducts,
            'recentOrders' => $recentOrders,
            'addresses' => $addresses,
            'primaryAddress' => $primaryAddress
        ]); 
    }

    /*
    =====================================
            EDIT PROFILE VIEW
    =====================================
    */
    public function editProfile(){
        //Fetch user data
        $userProfile = DB::table('users as u')
        ->where('u.id', '=', Auth::id())
        ->join('customers as c', 'u.id', '=', 'c.id')
        ->select('u.name', 'u.email', 'c.phone', 'c.date_of_birth', 'c.gender', 'c.bio', 'c.age_group', 'c.income_bracket', 'c.purchase_frequency')
        ->first();

        // Temp fix
        $userProfile->date_of_birth = \Carbon\Carbon::parse($userProfile->date_of_birth)->format('Y-m-d');

        return view('customer.profile.edit-profile', [
            'userProfile' => $userProfile
        ]);
    }

    public function saveProfile(Request $request){
        $user = Auth::user();

        $validated = $request->validate([
            'full_names' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', Rule::in(['male', 'female'])],
            'age_group' => ['nullable', Rule::in(['18-25', '26-35', '36-45', '46-55', '56-65', '65+'])],
            'income_bracket' => ['nullable', Rule::in(['low', 'middle-low', 'middle', 'middle-high', 'high', 'prefer-not-to-say'])],
            'purchase_frequency' => ['nullable', Rule::in(['weekly', 'monthly', 'quarterly', 'yearly', 'occasional'])],
            'bio' => ['nullable', 'string', 'max:300'],

            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,gif',
                'max:2048',
            ],

            'remove_avatar' => ['nullable', 'boolean'],
        ]);

        $imagePath = Str::after($user->profile, 'storage/');

        // Remove profile photo
        if ($request->boolean('remove_avatar')) {
            if ($user->profile) {
                Storage::disk('public')->delete($imagePath);
            }

            $user->profile = null;
        }

        // Upload new profile photo
        if ($request->hasFile('avatar')) {

            // Delete previous avatar
            if ($user->profile) {
                Storage::disk('public')->delete($imagePath);
            }

            // Store new avatar
            $validated['avatar'] = $request->file('avatar')->store('profiles', 'public');
            $imagePath = Str::start($validated['avatar'], 'storage/');
            $user->profile = $imagePath;
        }

        DB::transaction(function () use ($user, $validated) {

            // Update users table
            $user->update([
                'name' => $validated['full_names'],
                'email' => $validated['email'],
            ]);

            $user->customer()->update([
                'phone' => $validated['phone'] ?? null,
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'bio' => $validated['bio'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'age_group' => $validated['age_group'] ?? null,
                'income_bracket' => $validated['income_bracket'] ?? null,
                'purchase_frequency' => $validated['purchase_frequency'] ?? null,
            ]);
        });

        return redirect()
            ->route('profile')
            ->with('toast', [
                'type' => 'success',
                'message' => 'Profile updated!'
            ]);
    }

    /*
    =====================================
                ADDRESS
    =====================================
    */
    public function getAddress(Request $request){
        $id = $request->id;
        
        $address = Auth::user()->addresses->find($id);

        $primaryAddress = Auth::user()?->customer?->primaryAddress?->id;

        $isPrimary = ($id == $primaryAddress);

        return response()->json([
            'address' => $address,
            'isPrimary' => $isPrimary
        ]);
    }

    public function addAddress(Request $request){
        
        $validated = $request->validate([
            'label'      => ['required', 'string', 'max:50'],
            'address'    => ['required', 'string', 'max:255'],
            'city'       => ['required', 'string', 'max:100'],
            'region'     => ['nullable', 'string', 'max:100'],
            'zip'        => ['nullable', 'string', 'max:20'],
            'country'    => ['required', 'string', 'max:100'],
            'is_primary' => ['nullable', 'boolean'],
        ]);

        // Create address
        $address = Address::create([
            'user_id' => Auth::id(),
            'label'   => $validated['label'],
            'address' => $validated['address'],
            'city'    => $validated['city'],
            'region'  => $validated['region'],
            'country' => $validated['country'],
            'zipcode' => $validated['zip'],
        ]);

        if ($request->boolean('is_primary')) {
            Auth::user()->customer()->update([
                'primary_address_id' => $address->id,
            ]);
        }

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Address saved successfully.'
        ]);
    }

    public function updateAddress(Request $request){
        $validated = $request->validate([
            'address_id' => ['required', 'string'],
            'label'      => ['required', 'string', 'max:50'],
            'address'    => ['required', 'string', 'max:255'],
            'city'       => ['required', 'string', 'max:100'],
            'region'     => ['nullable', 'string', 'max:100'],
            'zip'        => ['nullable', 'string', 'max:20'],
            'country'    => ['required', 'string', 'max:100'],
            'is_primary' => ['nullable', 'boolean'],
        ]);

        $address = Auth::user()->addresses->find($validated['address_id']);

        $address->update([
            'label'   => $validated['label'],
            'address' => $validated['address'],
            'city'    => $validated['city'],
            'region'  => $validated['region'],
            'country' => $validated['country'],
            'zipcode' => $validated['zip'],
        ]);

        if ($request->boolean('is_primary')) {
            Auth::user()->customer()->update([
                'primary_address_id' => $validated['address_id'],
            ]);
        }

        return back()->with('toast', [
            'type' => 'info',
            'message' => 'Address updated!'
        ]);
    }

    public function deleteAddress(Request $request){
        $id = $request->address_id;
        
        $address = Auth::user()->addresses->find($id);

        $address->delete();

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Address deleted!'
        ]);
    }

    /*
    =====================================
                PAYMENTS
    =====================================
    */

    public function paymentsView(Request $request)
    {
        $user = $request->user();

        $paymentMethods = $user->paymentMethods()
            ->latest()
            ->get();

        $paymentPreference = $user->paymentPreference()
            ->with('defaultPaymentMethod')
            ->first();

        $recentTransactions = $user->paymentTransactions()
            ->with(['order', 'paymentMethod'])
            ->latest()
            ->limit(5)
            ->get();

        $addresses = $user->addresses()->latest()->get();
        $primaryAddressId = $user->customer?->primary_address_id;

        return view('customer.profile.payments', compact(
            'paymentMethods',
            'paymentPreference',
            'recentTransactions',
            'addresses',
            'primaryAddressId'
        ));
    }

    public function setDefaultPaymentMethod(string $methodId)
    {
        $user = Auth::user();

        DB::transaction(function () use ($user, $methodId) {
            $method = $user->paymentMethods()
                ->where('status', 'active')
                ->whereKey($methodId)
                ->lockForUpdate()
                ->firstOrFail();

            $user->paymentPreference()->firstOrCreate([], [
                'default_method_type' => 'cash_on_delivery',
                'cash_on_delivery_enabled' => true,
            ]);

            $preference = PaymentPreference::query()
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $preference->update([
                'default_method_type' => 'saved_method',
                'default_payment_method_id' => $method->id,
            ]);
        });

        return back()->with('status', 'Default payment method updated.');
    }

    public function setDefaultCashOnDelivery()
    {
        $user = Auth::user();

        DB::transaction(function () use ($user) {
            $user->paymentPreference()->firstOrCreate([], [
                'default_method_type' => 'cash_on_delivery',
                'cash_on_delivery_enabled' => true,
            ]);

            $preference = PaymentPreference::query()
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $preference->cash_on_delivery_enabled) {
                throw ValidationException::withMessages([
                    'payment_method' => 'Cash on delivery is disabled.',
                ]);
            }

            $preference->update([
                'default_method_type' => 'cash_on_delivery',
                'default_payment_method_id' => null,
            ]);
        });

        return back()->with('status', 'Cash on Delivery is now your default.');
    }

    // Demo Section
    public function paymentsDemoView()
    {
        $user = Auth::user();

        $paymentMethods      = $user->paymentMethods;
        $paymentPreferences  = $user->paymentPreference;
        $paymentTransactions = $user->paymentTransactions;

        // Filter active methods
        $activeMethods = collect($paymentMethods)->where('status', 'active')->values();
        $methodsById   = $activeMethods->keyBy('id');

        $momoMethods = $activeMethods->where('type', 'mobile_money')->values();
        $cardMethods = $activeMethods->where('type', 'credit_card')->values();

        // Resolve default payment settings
        $defaultMethodId = $paymentPreferences?->default_payment_method_id;
        $defaultIsCod    = ($paymentPreferences?->default_method_type ?? 'cash_on_delivery') === 'cash_on_delivery';
        $codEnabled      = (bool) ($paymentPreferences?->cash_on_delivery_enabled ?? false);

        if ($activeMethods->isEmpty()) {
            $defaultIsCod = true;
            $codEnabled = true;
        }

        $defaultPaymentKey = $defaultIsCod
            ? ($codEnabled ? 'cod' : null)
            : $defaultMethodId;

        $defaultLabel = 'None';
        if ($defaultPaymentKey === 'cod') {
            $defaultLabel = 'Cash on Delivery';
        } elseif ($defaultPaymentKey && $methodsById->has($defaultPaymentKey)) {
            $defaultLabel = $this->formatMethodLabel($methodsById->get($defaultPaymentKey));
        }

        // Payloads for JS
        $momoPayload = $momoMethods->map(fn ($m) => [
            'id'       => $m->id,
            'provider' => $m->provider,
            'number'   => $m->phone_encrypted ?? '', // Note: Ensure you decrypt this if needed before sending
            'name'     => $m->account_holder_name ?? '',
            'nickname' => $m->nickname ?? '',
        ])->values();

        $cardPayload = $cardMethods->map(fn ($m) => [
            'id'       => $m->id,
            'brand'    => $m->brand ?? $m->provider ?? 'visa',
            'last4'    => $m->last_four ?? '',
            'holder'   => $m->account_holder_name ?? '',
            'expiry'   => ($m->expiry_month && $m->expiry_year)
                ? sprintf('%02d/%02d', $m->expiry_month, $m->expiry_year % 100)
                : '',
            'nickname' => $m->nickname ?? '',
        ])->values();

        // Formatted rows for the transactions table
        $transactionRows = collect($paymentTransactions)->map(function ($t) use ($methodsById) {
            if ($t->payment_method_id && $methodsById->has($t->payment_method_id)) {
                $label = $this->formatMethodLabel($methodsById->get($t->payment_method_id));
            } elseif ($t->method_type === 'cash_on_delivery') {
                $label = 'Cash on Delivery';
            } else {
                $label = ucfirst(str_replace('_', ' ', $t->provider));
            }

            return [
                'id'          => $t->id,
                'date'        => Carbon::parse($t->paid_at ?? $t->created_at)->format('M j, Y'),
                'description' => 'Order #' . $t->order_id,
                'method'      => $label,
                'amount'      => ($t->currency === 'UGX' ? 'UGX ' : $t->currency . ' ') . number_format($t->amount, 0),
                'status'      => $t->status,
            ];
        });

        // Static demo wallet values
        $walletBalance = 850000;
        $rewardPoints  = 1250;

        $paymentPageData = [
            'customerId' => $user->id, 
            'defaultKey' => $defaultPaymentKey,
            'codEnabled' => $codEnabled,
            'momo'       => $momoPayload,
            'cards'      => $cardPayload,
        ];

        return view('customer.profile.payment-demo', [
            'momoMethods'       => $momoMethods,
            'cardMethods'       => $cardMethods,
            'momoCount'         => $momoMethods->count(),
            'cardCount'         => $cardMethods->count(),
            'codEnabled'        => $codEnabled,
            'defaultPaymentKey' => $defaultPaymentKey,
            'defaultLabel'      => $defaultLabel,
            'momoPayload'       => $momoPayload,
            'cardPayload'       => $cardPayload,
            'transactionRows'   => $transactionRows,
            'walletBalance'     => $walletBalance,
            'rewardPoints'      => $rewardPoints,
            'paymentPageData' => $paymentPageData,
        ]);
    }

    /* ============================================================
        ADD  (POST /account/payments/demo/add)
        Body: { type, provider, number?, name, nickname?, brand?,
                last4?, expiry_month?, expiry_year?, set_default? }
    ============================================================ */

    public function paymentsDemoAdd(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'type'         => 'required|in:mobile_money,credit_card',
            'provider'     => 'required|string|max:50',
            'number'       => 'nullable|string|max:20',
            'name'         => 'required|string|max:255',
            'nickname'     => 'nullable|string|max:60',
            'brand'        => 'nullable|string|max:40',
            'last4'        => 'nullable|string|size:4',
            'expiry_month' => 'nullable|integer|between:1,12',
            'expiry_year'  => 'nullable|integer|between:2024,2099',
            'set_default'  => 'nullable|boolean',
        ]);

        // Resolve the last-4 and (for momo) encrypt the number
        $last4 = $validated['last4'] ?? null;
        $phoneNumber = null;

        if ($validated['type'] === 'mobile_money') {
            $number = preg_replace('/(?!^\+)\D/', '', (string) ($validated['number'] ?? ''));
            if (strlen($number) < 10) {
                return response()->json(['message' => 'Enter a valid Ugandan mobile money number.'], 422);
            }
            $last4          = substr($number, -4);
            $phoneNumber = $number;
        }


        $method = $user->paymentMethods()->create([
            'type'                => $validated['type'],
            'provider'            => $validated['provider'],
            'provider_method_ref' => null,
            'brand'               => $validated['brand'] ?? null,
            'last_four'           => $last4,
            'phone_encrypted'     => $phoneNumber,
            'account_holder_name' => $validated['name'],
            'expiry_month'        => $validated['expiry_month'] ?? null,
            'expiry_year'         => $validated['expiry_year'] ?? null,
            'nickname'            => $validated['nickname'] ?? null,
            'status'              => 'active',
            'verified_at'         => now(),
        ]);

        if ($request->boolean('set_default')) {
            $this->setDefaultPreference($user, $method->id, 'saved_method');
        }

        $label = $this->formatMethodLabel($method);

        return response()->json([
            'success'    => true,
            'message'    => "{$label} added.",
            'method'     => $this->formatPayload($method),
            'defaultKey' => $this->resolveDefaultKey($user),
        ]);
    }

    /* ============================================================
        EDIT (POST /account/payments/demo/{id}/edit)
        Only updates fields that were sent. Card number is never
        editable (UI sends masked value, so we ignore it).
    ============================================================ */

    public function paymentsDemoEdit(Request $request, string $id)
    {
        $user   = Auth::user();
        $method = $user->paymentMethods()->findOrFail($id);

        $validated = $request->validate([
            'provider'     => 'sometimes|string|max:50',
            'number'       => 'nullable|string|max:20',
            'name'         => 'sometimes|string|max:255',
            'nickname'     => 'nullable|string|max:60',
            'expiry'       => 'nullable|string|max:5',  
            'set_default'  => 'nullable|boolean',
        ]);

        $updates = [];
        if ($request->filled('provider') && $method->type === 'mobile_money') {
            $updates['provider'] = $validated['provider'];
        }
        if ($request->filled('name')) {
            $updates['account_holder_name'] = $validated['name'];
        }
        if ($request->has('nickname')) {
            $updates['nickname'] = $validated['nickname'];
        }

        if ($method->type === 'mobile_money' && $request->filled('number')) {
            $number = preg_replace('/(?!^\+)\D/', '', $validated['number']);
            if (strlen($number) != 13) {
                return response()->json(['message' => 'Enter a valid Ugandan mobile money number.'], 422);
            }
            $updates['phone_encrypted'] = $number;
        }

        // Card: parse "MM/YY" expiry
        if ($method->type === 'credit_card' && $request->filled('expiry')) {
            if (!preg_match('/^(\d{2})\/(\d{2})$/', $validated['expiry'], $m)) {
                return response()->json(['message' => 'Enter a valid expiry date (MM/YY).'], 422);
            }
            $updates['expiry_month'] = (int) $m[1];
            $updates['expiry_year']  = 2000 + (int) $m[2];
        }

        if (!empty($updates)) {
            $method->update($updates);
        }

        if ($request->boolean('set_default')) {
            $this->setDefaultPreference($user, $method->id, 'saved_method');
        }

        $method->refresh();

        return response()->json([
            'success'    => true,
            'message'    => $method->type === 'card' ? 'Card updated.' : 'Mobile money account updated.',
            'method'     => $this->formatPayload($method),
            'defaultKey' => $this->resolveDefaultKey($user),
        ]);
    }

    /* ============================================================
        SET DEFAULT (POST /account/payments/demo/default)
        Body: { method_type: 'saved_method' | 'cash_on_delivery',
                payment_method_id?: string }
    ============================================================ */

    public function paymentsDemoDefault(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'method_type'       => 'required|in:saved_method,cash_on_delivery',
            'payment_method_id' => 'nullable|string',
        ]);

        if ($validated['method_type'] === 'cash_on_delivery') {
            $this->setDefaultPreference($user, null, 'cash_on_delivery');
            $label = 'Cash on Delivery';
        } else {
            $method = $user->paymentMethods()->findOrFail($validated['payment_method_id']);
            $this->setDefaultPreference($user, $method->id, 'saved_method');
            $label = $this->formatMethodLabel($method);
        }

        return response()->json([
            'success'    => true,
            'message'    => "{$label} is now your default.",
            'defaultKey' => $this->resolveDefaultKey($user),
        ]);
    }

    /* ============================================================
        REMOVE (DELETE /account/payments/demo/{id})
    ============================================================ */

    public function paymentsDemoRemove(string $id)
    {
        $user   = Auth::user();
        $method = $user->paymentMethods()->findOrFail($id);
        $label  = $this->formatMethodLabel($method);
        $wasDefault = $user->paymentPreference?->default_payment_method_id === $id;

        $method->delete();

        if ($wasDefault) {
            $first = $user->paymentMethods()->where('status', 'active')->first();
            if ($first) {
                $this->setDefaultPreference($user, $first->id, 'saved_method');
            } else {
                $user->paymentPreference?->update([
                    'default_method_type'      => 'cash_on_delivery',
                    'cash_on_delivery_enabled' => true,
                    'default_payment_method_id' => null
                ]);
            }
        }

        return response()->json([
            'success'    => true,
            'message'    => "{$label} removed.",
            'defaultKey' => $this->resolveDefaultKey($user),
        ]);
    }

    /* ============================================================
        COD TOGGLE (POST /account/payments/demo/cod/toggle)
        Body: { enabled: boolean }
    ============================================================ */

    public function paymentsDemoCodToggle(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'enabled' => 'required|boolean',
        ]);

        $pref = $user->paymentPreference()->firstOrCreate(
            ['user_id' => $user->id],
            [
                'default_method_type'      => 'cash_on_delivery',
                'cash_on_delivery_enabled' => true,
            ]
        );

        $firstActiveMethod = $user->paymentMethods()->where('status', 'active')->first();
        
        if (! $firstActiveMethod) {
            // With no saved methods, COD is the only available payment option.
            $pref->update([
                'default_method_type' => 'cash_on_delivery',
                'default_payment_method_id' => null,
                'cash_on_delivery_enabled' => true,
            ]);
        
            if (! $validated['enabled']) {
                return response()->json([
                    'success' => false,
                    'message' => 'No saved payment methods are available inorder to disable Cash On Delivey',
                    'enabled' => true,
                    'defaultKey' => 'cod',
                ], 422);
            }
        } elseif (! $validated['enabled'] && $pref->default_method_type === 'cash_on_delivery') {
            $this->setDefaultPreference($user, $firstActiveMethod->id, 'saved_method');
        }
        
        $pref->update(['cash_on_delivery_enabled' => $validated['enabled']]);

        return response()->json([
            'success'    => true,
            'message'    => $validated['enabled'] ? 'Cash on Delivery enabled.' : 'Cash on Delivery disabled.',
            'enabled'    => (bool) $validated['enabled'],
            'defaultKey' => $this->resolveDefaultKey($user),
        ]);
    }

    /* ============================================================
        HELPERS
    ============================================================ */

    /**
     * Human-readable label for a payment method.
     */
    private function formatMethodLabel(object $m): string
    {
        if ($m->type === 'mobile_money') {
            $label = match ($m->provider) {
                'mtn'    => 'MTN MoMo',
                'airtel' => 'Airtel Money',
                default  => ucfirst($m->provider),
            };
            return $label . ' •••• ' . substr($m->phone_encrypted, -4);
        }

        return ucfirst($m->brand ?? $m->provider ?? 'Card') . ' •••• ' . $m->last_four;
    }

    /**
     * Payload shape expected by createMomoTile()/createCardTile() in the JS.
     */
    private function formatPayload(object $m): array
    {
        if ($m->type === 'mobile_money') {
            return [
                'id'       => $m->id,
                'provider' => $m->provider,
                'number'   => $m->phone_encrypted ?? '',
                'name'     => $m->account_holder_name ?? '',
                'last4'    => $m->last_four ?? '',
                'nickname' => $m->nickname ?? '',
            ];
        }

        return [
            'id'       => $m->id,
            'brand'    => $m->brand ?? $m->provider ?? 'visa',
            'last4'    => $m->last_four ?? '',
            'holder'   => $m->account_holder_name ?? '',
            'expiry'   => ($m->expiry_month && $m->expiry_year)
                ? sprintf('%02d/%02d', $m->expiry_month, $m->expiry_year % 100)
                : '',
            'nickname' => $m->nickname ?? '',
        ];
    }

    /**
     * Upsert the user's preference row and update the default.
     */
    private function setDefaultPreference($user, ?string $methodId, string $type): void
    {
        $pref = $user->paymentPreference()->first();

        $data = [
            'default_method_type'       => $type,
            'default_payment_method_id' => $type === 'saved_method' ? $methodId : null,
        ];

        if ($pref) {
            $pref->update($data);
        } else {
            $user->paymentPreference()->create($data + [
                'user_id'                  => $user->id,
                'cash_on_delivery_enabled' => true,
            ]);
        }
    }

    /**
     * Compute the "defaultKey" value the JS expects ("cod" | method id | null).
     */
    private function resolveDefaultKey($user): ?string
    {
        $pref = $user->paymentPreference()->first();
        if (!$pref) return null;

        if ($pref->default_method_type === 'cash_on_delivery') {
            return $pref->cash_on_delivery_enabled ? 'cod' : null;
        }

        return $pref->default_payment_method_id;
    }

    /*
    =====================================
              ACCOUNT SETTINGS
    =====================================
    */
    public function settingsView(){
        return view('customer.profile.settings');
    }


    /*
    =====================================
                SECURITY
    =====================================
    */
    public function securityView(){
        return view('customer.profile.security');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update([
            'password' => $validated['password'],
        ]);

        return back()->with('status', 'Your password has been updated.');
    }


    /*
    =====================================
               NOTIFICATIONS
    =====================================
    */
    public function notificationsView(){
        return view('customer.profile.notifications');
    }

    public function notificationsInboxView()
    {
        $notifications = [
            [
                'id' => 'order-shipped',
                'type' => 'order',
                'title' => 'Your order #PM-12458 has shipped',
                'time' => '2 minutes ago',
                'message' => 'Good news! Your package is on the way and is expected to arrive soon.',
                'link' => route('profile'),
                'link_text' => 'View your profile',
                'unread' => true,
            ],
            [
                'id' => 'security-signin',
                'type' => 'security',
                'title' => 'New sign-in from an unrecognized device',
                'time' => '1 hour ago',
                'message' => 'A sample sign-in alert from Chrome on Windows in Boston, US.',
                'link' => route('profile.security'),
                'link_text' => 'Review security settings',
                'unread' => true,
            ],
            [
                'id' => 'flash-sale',
                'type' => 'promotion',
                'title' => 'Flash sale: up to 40% off electronics',
                'time' => '3 hours ago',
                'message' => 'Browse featured products while this sample promotion is active.',
                'link' => route('home'),
                'link_text' => 'Browse products',
                'unread' => true,
            ],
            [
                'id' => 'wishlist-stock',
                'type' => 'promotion',
                'title' => 'Back in stock: Wireless Noise-Cancelling Headphones',
                'time' => 'Yesterday',
                'message' => 'A sample wishlist alert: this item is available again.',
                'link' => route('wishlist.index'),
                'link_text' => 'View wishlist',
                'unread' => false,
            ],
            [
                'id' => 'order-delivered',
                'type' => 'order',
                'title' => 'Order #PM-12432 delivered',
                'time' => '2 days ago',
                'message' => 'Your sample order was delivered. We would love to hear your feedback.',
                'link' => route('profile'),
                'link_text' => 'View your profile',
                'unread' => false,
            ],
            [
                'id' => 'profile-updated',
                'type' => 'account',
                'title' => 'Profile information updated',
                'time' => '3 days ago',
                'message' => 'A sample account activity notification for a profile update.',
                'link' => route('profile.edit'),
                'link_text' => 'Review account information',
                'unread' => false,
            ],
            [
                'id' => 'rewards',
                'type' => 'promotion',
                'title' => 'You have unlocked 500 bonus reward points',
                'time' => '5 days ago',
                'message' => 'A sample rewards notification for your next purchase.',
                'link' => route('home'),
                'link_text' => 'Continue shopping',
                'unread' => false,
            ],
            [
                'id' => 'password-changed',
                'type' => 'security',
                'title' => 'Your password was changed',
                'time' => '1 week ago',
                'message' => 'A sample account security notification.',
                'link' => route('profile.security'),
                'link_text' => 'Review security settings',
                'unread' => false,
            ],
            [
                'id' => 'privacy-policy',
                'type' => 'account',
                'title' => 'We have updated our Privacy Policy',
                'time' => '2 weeks ago',
                'message' => 'Read about the changes and how they affect your account.',
                'link' => route('home'),
                'link_text' => 'Return to ProMart',
                'unread' => false,
            ],
        ];

        return view('customer.notifications', compact('notifications'));
    }
}

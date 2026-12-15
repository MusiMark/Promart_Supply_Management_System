<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\PaymentPreference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\get;

class ProfileController extends Controller
{
    public function index(){
        // Orders
        $userOrders = DB::table('order as o')->where('user_id',Auth::id());
        $totalOrders = (clone $userOrders)->count();

        $recentOrders = $userOrders
            ->leftJoin('order_details as od', 'o.id', '=', 'od.order_id')
            ->select(
                'o.id', 'o.created_at',
                'o.amount', 'o.status',
                DB::raw('COALESCE(SUM(od.quantity), 0) as items_count')
            )
            ->orderBy('delivery_date')->limit(3)
            ->groupBy('o.id', 'o.created_at', 'o.amount', 'o.status')
            ->get();
        
        // Addresses
        $addresses = Auth::user()->addresses;
        $primaryAddress = Auth::user()?->customer?->primaryAddress?->id;

        // Wishlist
        $userWishlist = DB::table('wishlist_items as w')->where('user_id',Auth::id());
        $totalWishlistProducts = (clone $userWishlist)->count();

        return view('customer.profile.profile',[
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

    public function setDefaultPaymentMethod(Request $request, string $methodId)
    {
        $user = $request->user();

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

    public function setDefaultCashOnDelivery(Request $request)
    {
        $user = $request->user();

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

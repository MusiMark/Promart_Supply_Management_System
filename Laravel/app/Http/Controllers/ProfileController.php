<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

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

    public function editProfile(){
        //Fetch user data
        $userProfile = DB::table('users as u')
        ->where('u.id', '=', Auth::id())
        ->join('customers as c', 'u.id', '=', 'c.id')
        ->select('u.name', 'u.email', 'c.phone', 'c.gender', 'c.bio', 'c.age_group', 'c.income_bracket', 'c.purchase_frequency')
        ->first();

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

    //Address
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
}

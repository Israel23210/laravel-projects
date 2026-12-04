<?php

namespace App\Http\Controllers;

use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\PaystackService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WebController extends Controller
{
    public function register()
    {
        return view('auth.register');
    }

    public function registerStore(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => (Str::limit(Str::slug($validated['name']), 28, '') ?: 'customer').'-'.Str::lower(Str::random(4)),
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        $destination = array_sum($request->session()->get('cart', [])) > 0 ? 'checkout.create' : 'home';

        return redirect()->route($destination)->with('status', 'Your account is ready. Welcome to Atelier.');
    }

    public function login()
    {
        return view('auth.login');
    }

    public function loginStore(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Those details did not match an account.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        $destination = array_sum($request->session()->get('cart', [])) > 0 ? 'checkout.create' : 'home';

        return redirect()->intended(route($destination));
    }

    public function shopIndex(Request $request)
    {
        return redirect()->route('home');
    }

    public function shopSearch(Request $request)
    {
        $validated = $request->validate(['q' => ['required', 'string', 'min:2', 'max:100']]);
        $query = trim($validated['q']);
        $products = Product::query()
            ->where(fn ($builder) => $builder->where('name', 'like', '%'.$query.'%')->orWhere('description', 'like', '%'.$query.'%'))
            ->orderBy('name')->paginate(20)->withQueryString();

        return view('shop.search', [
            'query' => $query,
            'products' => $products,
            'cartCount' => array_sum($request->session()->get('cart', [])),
        ]);
    }

    public function storeInfo(string $page)
    {
        $pages = [
            'about' => [
                'title' => 'About Atelier',
                'intro' => 'A considered edit of clothing, shoes, eyewear, jewelry, and accessories for everyday life.',
                'sections' => [
                    ['title' => 'A little more you', 'body' => 'Atelier brings together the pieces that help you feel like yourself. Browse the edit, save your favorites, and shop at your own pace.'],
                    ['title' => 'The Atelier edit', 'body' => 'Our collections include clothing for women and men, shoes, eyewear, jewelry, and finishing touches.'],
                ],
            ],
            'customer-service' => [
                'title' => 'Customer service',
                'intro' => 'We want every part of your Atelier experience to feel clear and helpful.',
                'sections' => [
                    ['id' => 'orders', 'title' => 'Orders and delivery', 'body' => 'Signed-in customers can review order and payment status from My Account. Delivery areas, rates, and estimated delivery times: [Add your delivery information].'],
                    ['id' => 'returns', 'title' => 'Returns and exchanges', 'body' => 'Return window, item eligibility, and exchange instructions: [Add your returns and exchanges policy].'],
                    ['title' => 'Get in touch', 'body' => 'Customer service email or phone: [Add your support contact details]. Please include your order number when asking about a purchase.'],
                ],
            ],
            'terms' => [
                'title' => 'Terms & conditions',
                'intro' => 'These terms explain the basic rules for using the Atelier store and placing an order.',
                'sections' => [
                    ['title' => 'Orders and payment', 'body' => 'Orders are submitted through checkout. Payment is processed by Paystack and an order is marked paid only after payment is verified. Product prices are shown in Nigerian naira (₦).'],
                    ['title' => 'Delivery, returns, and exchanges', 'body' => 'Delivery regions, fees, estimated delivery times, and return eligibility: [Add your store policies before launch].'],
                    ['title' => 'Store contact and governing terms', 'body' => 'Business name, address, support contact, and applicable jurisdiction: [Add your business details and have these terms reviewed before launch].'],
                ],
            ],
            'privacy' => [
                'title' => 'Privacy notice',
                'intro' => 'This notice describes the customer information Atelier uses to operate the store.',
                'sections' => [
                    ['title' => 'Information you provide', 'body' => 'We store account details such as your name, username, and email; profile photo if you add one; saved delivery addresses; wishlist items; product views; notification preferences; and order details needed to fulfil a purchase. Account passwords are stored as a one-way hash, not as readable text.'],
                    ['title' => 'Payments', 'body' => 'Checkout payment is handled on Paystack. Atelier stores the order payment reference and status needed to confirm an order; payment card details are not stored in this application.'],
                    ['title' => 'How information is used', 'body' => 'Customer information is used to manage accounts, prepare orders, provide checkout and delivery details, and save account preferences. Data retention period and privacy contact: [Add your retention and contact details].'],
                    ['title' => 'Your choices', 'body' => 'You can update profile details, saved addresses, wishlist items, and notification preferences from My Account. Privacy requests and applicable rights: [Add your business process and jurisdiction-specific details].'],
                ],
            ],
        ];

        abort_unless(isset($pages[$page]), 404);

        return view('shop.info', ['page' => $pages[$page], 'slug' => $page]);
    }

    public function accountProfile(Request $request)
    {
        $user = $request->user();
        $orders = $user->orders()->with('items')->latest()->get();
        $recentlyViewed = $user->recentlyViewed()->orderByPivot('viewed_at', 'desc')->take(4)->get();

        return view('account.profile', [
            'user' => $user,
            'orders' => $orders,
            'wishlist' => $user->wishlist()->orderBy('products.name')->get(),
            'recentlyViewed' => $recentlyViewed,
            'addresses' => $user->addresses()->orderByDesc('is_default')->latest()->get(),
            'pendingOrderCount' => $orders->where('payment_status', 'pending')->count(),
            'completedOrderCount' => $orders->where('payment_status', 'paid')->count(),
            'lastActivity' => $recentlyViewed->first()?->pivot?->viewed_at
                ? Carbon::parse($recentlyViewed->first()->pivot->viewed_at)
                : ($orders->first()?->created_at ?? $user->created_at),
            'section' => in_array($request->query('section'), ['dashboard', 'profile', 'orders', 'wishlist', 'addresses', 'notifications', 'settings', 'help'], true) ? $request->query('section') : 'dashboard',
            'cartCount' => array_sum($request->session()->get('cart', [])),
        ]);
    }

    public function accountUpdate(Request $request)
    {
        $user = $request->user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'username' => ['required', 'string', 'min:3', 'max:40', 'alpha_dash', 'unique:users,username,'.$user->id],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'preferred_language' => ['required', 'in:en,fr,yo,ig,ha'],
            'style_preferences' => ['nullable', 'array'],
            'style_preferences.*' => ['string', 'distinct', 'in:clothing,shoes,accessories,jewelry,eyewear,skincare'],
        ]);

        if ($user->email !== $validated['email']) {
            $user->email_verified_at = null;
        }
        $user->fill([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'preferred_language' => $validated['preferred_language'],
            'style_preferences' => array_values($validated['style_preferences'] ?? []),
        ]);
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('profiles', 'public');
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }
            $user->avatar_path = $avatarPath;
        }
        $user->save();

        return redirect()->route('account.profile', ['section' => 'profile'])->with('status', 'Your profile details have been updated.');
    }

    public function accountAddressesStore(Request $request)
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'recipient_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'address_line' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'country' => ['required', 'string', 'max:100'],
            'is_default' => ['nullable', 'boolean'],
        ]);
        $user = $request->user();
        $makeDefault = $request->boolean('is_default') || ! $user->addresses()->exists();
        if ($makeDefault) {
            $user->addresses()->update(['is_default' => false]);
        }
        $validated['is_default'] = $makeDefault;
        $user->addresses()->create($validated);

        return redirect()->route('account.profile', ['section' => 'addresses'])->with('status', 'Delivery address saved.');
    }

    public function accountAddressesDefault(Request $request, CustomerAddress $address)
    {
        abort_unless($address->user_id === $request->user()->id, 404);
        $request->user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return redirect()->route('account.profile', ['section' => 'addresses'])->with('status', 'Default address updated.');
    }

    public function accountAddressesDestroy(Request $request, CustomerAddress $address)
    {
        abort_unless($address->user_id === $request->user()->id, 404);
        $wasDefault = $address->is_default;
        $address->delete();
        if ($wasDefault && $request->user()->addresses()->exists()) {
            $request->user()->addresses()->latest('id')->first()->update(['is_default' => true]);
        }

        return redirect()->route('account.profile', ['section' => 'addresses'])->with('status', 'Delivery address removed.');
    }

    public function accountNotificationsUpdate(Request $request)
    {
        $preferences = $request->validate([
            'order_updates' => ['nullable', 'boolean'],
            'style_notes' => ['nullable', 'boolean'],
        ]);
        $request->user()->update(['notification_preferences' => [
            'order_updates' => (bool) ($preferences['order_updates'] ?? false),
            'style_notes' => (bool) ($preferences['style_notes'] ?? false),
        ]]);

        return redirect()->route('account.profile', ['section' => 'notifications'])->with('status', 'Notification preferences saved.');
    }

    public function accountPasswordUpdate(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        $request->user()->update(['password' => Hash::make($validated['password'])]);

        return redirect()->route('account.profile', ['section' => 'settings'])->with('status', 'Your password has been updated.');
    }

    public function wishlistStore(Request $request, Product $product)
    {
        $request->user()->wishlist()->syncWithoutDetaching([$product->id]);

        return back()->with('status', 'Added to your wishlist.');
    }

    public function wishlistDestroy(Request $request, Product $product)
    {
        $request->user()->wishlist()->detach($product->id);

        return back()->with('status', 'Removed from your wishlist.');
    }

    public function productShow(Request $request, string $slug)
    {
        $product = Product::query()->where('slug', $slug)->firstOrFail();
        if ($request->user()) {
            DB::table('recently_viewed_products')->upsert([
                ['user_id' => $request->user()->id, 'product_id' => $product->id, 'viewed_at' => now()],
            ], ['user_id', 'product_id'], ['viewed_at']);
        }

        return view('shop.product', [
            'product' => $product,
            'cartCount' => array_sum($request->session()->get('cart', [])),
        ]);
    }

    public function categoryShow(Request $request, string $category)
    {
        $categories = [
            'accessories' => ['Accessories & jewelry', 'Little details, big difference.'],
            'women-clothing' => ["Women's clothing", 'Easy pieces for every day.'],
            'men-clothing' => ["Men's clothing", 'Good staples, made simple.'],
            'shoes' => ['Shoes', 'Considered footwear for women and men.'],
            'women-shoes' => ["Women's shoes", 'Find your next favourite pair.'],
            'men-shoes' => ["Men's shoes", 'Everyday comfort, cleaned up.'],
            'eyewear' => ['Eyewear', 'A fresh perspective.'],
        ];
        abort_unless(array_key_exists($category, $categories), 404);

        $productQuery = Product::query();
        if ($category === 'shoes') {
            $productQuery->whereIn('category', ['women-shoes', 'men-shoes']);
        } else {
            $productQuery->where('category', $category);
        }

        return view('shop.category', [
            'category' => $category,
            'heading' => $categories[$category][0],
            'description' => $categories[$category][1],
            'products' => $productQuery->orderBy('id')->paginate(20),
            'cartCount' => array_sum($request->session()->get('cart', [])),
        ]);
    }

    public function cartItemsStore(Request $request)
    {
        $validated = $request->validate(['product_id' => ['required', 'integer', 'exists:products,id']]);
        $cart = $request->session()->get('cart', []);
        $productId = (string) $validated['product_id'];
        $cart[$productId] = min(($cart[$productId] ?? 0) + 1, 99);
        $request->session()->put('cart', $cart);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Added to your cart.',
                'cartCount' => array_sum($cart),
                'quantity' => $cart[$productId],
            ]);
        }

        return back()->with('status', 'Added to your cart.');
    }

    public function cartIndex(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $items = collect($cart)->map(fn ($quantity, $id) => [
            'product' => $products->get($id),
            'quantity' => $quantity,
        ])->filter(fn ($item) => $item['product'] !== null)->values();

        return view('shop.cart', [
            'items' => $items,
            'total' => $items->sum(fn ($item) => $item['product']->price * $item['quantity']),
            'cartCount' => array_sum($cart),
        ]);
    }

    public function cartItemsUpdate(Request $request, Product $product)
    {
        $validated = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);
        $cart = $request->session()->get('cart', []);
        $cart[(string) $product->id] = $validated['quantity'];
        $request->session()->put('cart', $cart);

        if ($request->expectsJson()) {
            $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
            $subtotal = collect($cart)->map(fn ($quantity, $id) => ($products->get($id)?->price ?? 0) * $quantity)->sum();

            return response()->json([
                'message' => 'Cart updated.',
                'cartCount' => array_sum($cart),
                'quantity' => $validated['quantity'],
                'lineTotal' => $product->price * $validated['quantity'],
                'subtotal' => $subtotal,
            ]);
        }

        return redirect()->route('cart.index')->with('status', 'Cart updated.');
    }

    public function cartItemsDestroy(Request $request, Product $product)
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[(string) $product->id]);
        $request->session()->put('cart', $cart);

        if ($request->expectsJson()) {
            $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
            $subtotal = collect($cart)->map(fn ($quantity, $id) => ($products->get($id)?->price ?? 0) * $quantity)->sum();

            return response()->json([
                'message' => 'Item removed from your cart.',
                'cartCount' => array_sum($cart),
                'subtotal' => $subtotal,
                'removed' => true,
            ]);
        }

        return redirect()->route('cart.index')->with('status', 'Item removed from your cart.');
    }

    public function checkoutCreate(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $items = collect($cart)->map(fn ($quantity, $id) => [
            'product' => $products->get($id),
            'quantity' => $quantity,
        ])->filter(fn ($item) => $item['product'] !== null)->values();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        return view('shop.checkout', [
            'items' => $items,
            'total' => $items->sum(fn ($item) => $item['product']->price * $item['quantity']),
            'cartCount' => array_sum($cart),
            'paystackTestMode' => str_starts_with((string) config('services.paystack.secret_key'), 'sk_test_'),
            'defaultAddress' => $request->user()?->addresses()->where('is_default', true)->first(),
        ]);
    }

    public function checkoutStore(Request $request, PaystackService $paystack)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'save_address' => ['nullable', 'boolean'],
        ]);

        if (! $paystack->configured()) {
            return back()->withErrors(['payment' => 'Online payments are not configured yet. Add your Paystack test keys and try again.'])->withInput();
        }

        $cart = $request->session()->get('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');

        if ($products->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Your cart is empty.']);
        }

        if ($request->user() && $request->boolean('save_address')) {
            $customer = $request->user();
            $address = $customer->addresses()->firstOrNew([
                'address_line' => $validated['address'],
                'city' => $validated['city'],
                'country' => $validated['country'],
            ]);
            $makeDefault = ! $customer->addresses()->exists();
            if ($makeDefault) {
                $customer->addresses()->update(['is_default' => false]);
            }
            $address->fill([
                'label' => $address->label ?: 'Home',
                'recipient_name' => $validated['name'],
                'phone' => $validated['phone'],
                'postal_code' => $validated['postal_code'] ?? null,
                'is_default' => $address->exists ? $address->is_default : $makeDefault,
            ])->save();
        }

        $order = DB::transaction(function () use ($request, $validated, $cart, $products) {
            $items = collect($cart)->map(fn ($quantity, $id) => [
                'product' => $products->get($id),
                'quantity' => $quantity,
            ])->filter(fn ($item) => $item['product'] !== null)->values();
            $total = $items->sum(fn ($item) => $item['product']->price * $item['quantity']);
            $order = Order::create([
                'user_id' => $request->user()?->id,
                'order_number' => 'AT-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
                'customer_name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'city' => $validated['city'],
                'country' => $validated['country'],
                'postal_code' => $validated['postal_code'] ?? null,
                'subtotal' => $total,
                'status' => 'pending_payment',
                'currency' => config('services.paystack.currency', 'NGN'),
                'payment_reference' => 'AT-'.now()->format('ymdHis').'-'.Str::upper(Str::random(8)),
                'payment_status' => 'pending',
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'unit_price' => $item['product']->price,
                    'quantity' => $item['quantity'],
                    'line_total' => $item['product']->price * $item['quantity'],
                ]);
            }

            return $order;
        });

        try {
            $payment = $paystack->initialize($order);
        } catch (\RuntimeException $exception) {
            $order->forceFill([
                'status' => 'payment_initialization_failed',
                'payment_status' => 'initialization_failed',
            ])->save();

            return back()->withErrors(['payment' => $exception->getMessage()])->withInput();
        }

        return redirect()->away($payment['authorization_url']);
    }

    public function paystackCallback(Request $request, PaystackService $paystack)
    {
        $reference = $request->query('reference');
        if (! is_string($reference) || $reference === '' || strlen($reference) > 100) {
            return redirect()->route('checkout.create')->withErrors(['payment' => 'Paystack did not return a payment reference.']);
        }

        $order = Order::query()->where('payment_reference', $reference)->firstOrFail();

        if ($order->payment_status === 'paid') {
            $request->session()->forget('cart');

            return redirect()->route('checkout.complete', ['orderNumber' => $order->order_number]);
        }

        try {
            $transaction = $paystack->verifyTransaction($reference);
        } catch (\RuntimeException $exception) {
            return redirect()->route('checkout.create')->withErrors(['payment' => $exception->getMessage()]);
        }

        if (! $paystack->confirmPayment($order, $transaction)) {
            $paymentStatus = $transaction['status'] ?? 'unknown';
            $message = in_array($paymentStatus, ['ongoing', 'pending', 'processing'], true)
                ? 'Paystack is still waiting to confirm this transfer. Your order is unpaid for now; please do not send the money again. Wait for confirmation, then contact us with order reference '.$order->order_number.' if it remains pending.'
                : 'Paystack did not confirm this payment. Your order is still unpaid. If you already sent money, please contact us with order reference '.$order->order_number.' before trying again.';

            return redirect()->route('checkout.create')->withErrors(['payment' => $message]);
        }

        $request->session()->forget('cart');

        return redirect()->route('checkout.complete', ['orderNumber' => $order->order_number]);
    }

    public function paystackWebhook(Request $request, PaystackService $paystack)
    {
        if (! $paystack->verifyWebhook($request)) {
            return response('Invalid signature', 401);
        }

        $event = $request->json()->all();
        if (($event['event'] ?? null) !== 'charge.success') {
            return response()->noContent();
        }

        $transaction = $event['data'] ?? [];
        $reference = $transaction['reference'] ?? null;
        if (! is_string($reference) || $reference === '') {
            return response()->noContent();
        }

        $order = Order::query()->where('payment_reference', $reference)->first();
        if (! $order) {
            return response()->noContent();
        }

        if (! $paystack->confirmPayment($order, $transaction)) {
            return response('Payment details did not match the order', 400);
        }

        return response()->noContent();
    }

    public function checkoutComplete(string $orderNumber)
    {
        $order = Order::query()->where('order_number', $orderNumber)->firstOrFail();
        abort_unless($order->payment_status === 'paid', 404);

        return view('shop.complete', ['orderNumber' => $order->order_number]);
    }

    public function logout(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->put('cart', $cart);
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}

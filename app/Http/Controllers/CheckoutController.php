<?php

namespace App\Http\Controllers;

use App\Actions\CreateOrderAction;
use App\Actions\EnsureOrderDownloadsAction;
use App\Mail\AdminOrderCreated;
use App\Mail\CustomerOrderPending;
use App\Actions\SubscribeToNewsletterAction;
use App\Actions\VerifySifaloPayOrderAction;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Services\SifaloPayClient;
use App\Support\AdminNotifier;
use App\Support\Honeypot;
use App\Support\ReferralTracker;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(Product $product): View
    {
        abort_unless($product->is_published, 404);

        return view('products.checkout', ['product' => $product]);
    }

    public function store(Request $request, Product $product, CreateOrderAction $createOrder, SifaloPayClient $sifaloPay, SubscribeToNewsletterAction $subscribeToNewsletter): RedirectResponse
    {
        abort_unless($product->is_published, 404);

        if (Honeypot::triggered($request)) {
            return Honeypot::redirect();
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'organization_name' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['required', 'in:manual,sifalopay'],
            'newsletter_opt_in' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($data['payment_method'] === 'sifalopay' && ! $sifaloPay->configured()) {
            return back()
                ->withInput()
                ->with('status', 'Sifalopay is ready in the site, but API keys still need to be configured.');
        }

        $order = $createOrder->execute($product, [
            ...$data,
            'source_url' => $request->headers->get('referer') ?: $request->fullUrl(),
            'referral_profile' => app(ReferralTracker::class)->current($request),
        ]);

        $order->load(['customer', 'items.product', 'lead']);

        Mail::to(Setting::string('site.email', config('mail.from.address')))
            ->queue(new AdminOrderCreated($order));
        app(AdminNotifier::class)->newLead($order->lead);

        if ($request->boolean('newsletter_opt_in')) {
            $subscribeToNewsletter->execute($data, 'checkout');
        }

        if ($data['payment_method'] === 'sifalopay') {
            return $this->redirectToSifaloPay($order, $sifaloPay);
        }

        Mail::to($order->customer->email)->queue(new CustomerOrderPending($order));

        return redirect()->route('checkout.thank-you', $order);
    }

    public function thankYou(Order $order, EnsureOrderDownloadsAction $ensureDownloads): View
    {
        $order = $ensureDownloads->execute($order);
        $order->load(['customer', 'items.product', 'downloads.productFile']);

        return view('products.thank-you', [
            'order' => $order,
            'paymentInstructions' => Setting::string(
                'payments.manual_instructions',
                'Send payment using the agreed manual method, then share your order number for confirmation.',
            ),
        ]);
    }

    public function status(Order $order, EnsureOrderDownloadsAction $ensureDownloads): JsonResponse
    {
        $order = $ensureDownloads->execute($order);
        $order->loadCount('downloads');

        return response()->json([
            'payment_status' => $order->payment_status,
            'fulfillment_status' => $order->fulfillment_status,
            'is_paid' => $order->payment_status === 'paid',
            'has_downloads' => $order->downloads_count > 0,
            'redirect_url' => route('checkout.thank-you', $order),
        ]);
    }

    public function uploadProof(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'payment_reference' => ['required', 'string', 'max:255'],
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf,webp', 'max:5120'],
        ]);

        $file = $request->file('payment_proof');
        $path = $file->store('payment-proofs', 'public');

        if ($order->payment_proof_path) {
            Storage::disk('public')->delete($order->payment_proof_path);
        }

        $order->update([
            'payment_method' => 'manual',
            'payment_proof_path' => $path,
            'payment_proof_original_name' => $file->getClientOriginalName(),
            'payment_reference' => $data['payment_reference'] ?? null,
            'payment_submitted_at' => now(),
        ]);
        app(AdminNotifier::class)->paymentProofSubmitted($order->refresh());

        return back()->with('status', 'Payment proof uploaded. We will review and confirm the order.');
    }

    public function startSifaloPay(Order $order, SifaloPayClient $sifaloPay): RedirectResponse
    {
        if (! $sifaloPay->configured()) {
            return back()->with('status', 'Sifalopay is ready in the site, but API keys still need to be configured.');
        }

        return $this->redirectToSifaloPay($order, $sifaloPay);
    }

    public function sifaloPayReturn(Request $request, VerifySifaloPayOrderAction $verifySifaloPay): RedirectResponse
    {
        $order = Order::where('order_number', $request->query('order_id'))->firstOrFail();
        $order = $verifySifaloPay->execute($order, $request->query('sid'));
        $verification = $order->sifalopay_response ?? [];
        $status = $order->sifalopay_status;

        if ($order->payment_status === 'paid') {
            return redirect()->route('checkout.thank-you', $order)
                ->with('status', 'Payment confirmed. Your download links have been sent to your email.');
        }

        return redirect()->route('checkout.thank-you', $order)
            ->with('status', 'We checked Sifalopay. Current payment status: '.($status ?: ($verification['code'] ?? null) ?: 'pending'));
    }

    private function redirectToSifaloPay(Order $order, SifaloPayClient $sifaloPay): RedirectResponse
    {
        $returnUrl = route('checkout.sifalopay.return', ['order_id' => $order->order_number]);
        $response = $sifaloPay->checkout($order, $returnUrl);

        $order->update([
            'payment_method' => 'sifalopay',
            'sifalopay_key' => $response['key'],
            'sifalopay_token' => $response['token'],
            'sifalopay_status' => 'initiated',
            'sifalopay_response' => $response,
        ]);

        return redirect()->away($sifaloPay->checkoutRedirectUrl($response['key'], $response['token']));
    }

}

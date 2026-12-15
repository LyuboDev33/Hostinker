<?php

namespace App\Listeners;

use App\Models\UserHosting;
use App\Services\Admin\SSHService;
use Illuminate\Support\Facades\Log;
use Laravel\Cashier\Events\WebhookHandled;
use RuntimeException;

class StripeEventListener
{
    /**
     * Create the event listener.
     */
    public function __construct(
        protected SSHService $sshService
    ) {}

    /**
     * Handle the event.
     *
     * @param WebhookHandled $event
     * @return void
     */
    public function handle(WebhookHandled $event): void
    {
        $payload = $event->payload;


        $subscription = $payload['data']['object'] ?? [];

        if (($subscription['object'] ?? null) !== 'subscription') {
            return;
        }

        $hosting = UserHosting::query()
            ->with('vps')
            ->where('stripe_subscription_id', $subscription['id'])
            ->first();

        if (! $hosting) {
            return;
        }

        Log::info($payload['type']);

        switch ($payload['type']) {

            case 'customer.subscription.deleted':
                $this->subscriptionCancelled($hosting);
                break;
        }

        /** This method always stays here to update the database status based on the payload from Stripe */
        /**                   Do not remove this method from here                                      */
        $this->updateHostingStatus($hosting, $subscription);
    }

    /**
     * Synchronize the hosting status based on
     * the current Stripe subscription status.
     *
     * @param UserHosting $hosting
     * @param array $subscription
     * @return void
     */
    private function updateHostingStatus(UserHosting $hosting, array $subscription): void
    {
        $status = $subscription['status'];

        if ($status === 'active' && (!empty($subscription['cancel_at']) || !empty($subscription['cancel_at_period_end']))) {
            $status = 'cancellation_requested';
        }

        $hosting->update([
            'status' => $status,
        ]);


        Log::info('Hosting status updated', [
            // 'hosting_id' => $hosting->id,
            // 'stripe_subscription_id' => $hosting->stripe_subscription_id,
            'status' => $status,
            'subscription' => $subscription
        ]);
    }

    /**
     * Stop the container after subscription cancellation.
     *
     * @param UserHosting $hosting
     * @return void
     */
    private function subscriptionCancelled(UserHosting $hosting): void
    {
        if (! $hosting->vps || ! $hosting->container_name) {
            throw new RuntimeException(
                "Missing VPS or container for hosting #{$hosting->id}."
            );
        }

        $ssh = $this->sshService->ssh($hosting->vps);

        try {

            $output = $ssh->exec('lxc stop ' . escapeshellarg($hosting->container_name));

            if ($ssh->getExitStatus() !== 0) {
                Log::info('Failed to stop the container.', [
                    'error' => $output,
                ]);
            }

            Log::info('Hosting container stopped successfully', [
                'hosting_id' => $hosting->id,
                'vps_id' => $hosting->vps_id,
                'container_name' => $hosting->container_name,
                'stripe_subscription_id' => $hosting->stripe_subscription_id,
            ]);
        } finally {

            $ssh->disconnect();
        }
    }
}

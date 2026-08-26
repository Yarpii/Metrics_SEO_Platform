<?php
namespace App\Controllers;

use App\Core\BaseController;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Models\Plan;
use App\Models\UserSubscription;
use Carbon\Carbon;

class PlansController extends BaseController
{
    /** Toon alle actieve plannen */
    public function index(Request $request, Response $response): Response
    {
        $plans = Plan::where('is_active', 1)->get();
        return $this->render($response, 'plans/index.php', [
            'title' => 'Premium Plans',
            'plans' => $plans
        ]);
    }

    /** Bevestigingspagina */
    public function showSubscribePage(Request $request, Response $response, array $args): Response
    {
        if (empty($_SESSION['user'])) {
            return $this->redirect($response, '/login');
        }

        $planId = (int)$args['id'];
        $plan = Plan::find($planId);

        if (!$plan || !$plan->is_active) {
            return $response->withStatus(404)->write('Plan not found');
        }

        return $this->render($response, 'plans/subscribe.php', [
            'title' => 'Confirm Subscription',
            'plan'  => $plan
        ]);
    }

    /** Verwerk bevestiging */
    public function subscribeAction(Request $request, Response $response): Response
    {
        if (empty($_SESSION['user'])) {
            return $this->redirect($response, '/login');
        }

        $data = $request->getParsedBody();
        $planId = (int)($data['plan_id'] ?? 0);
        $userId = $_SESSION['user']['id'];

        $plan = Plan::find($planId);
        if (!$plan || !$plan->is_active) {
            return $response->withStatus(404)->write('Plan not found');
        }

        // Controleer of er al een actief abonnement is
        $active = UserSubscription::where('user_id', $userId)
            ->where('status', 'active')
            ->first();

        if ($active) {
            return $this->render($response, 'plans/error.php', [
                'title' => 'Already Subscribed',
                'error' => 'You already have an active subscription.'
            ]);
        }

        // ✅ Gebruik Carbon voor tijd
        UserSubscription::create([
            'user_id'   => $userId,
            'plan_id'   => $planId,
            'started_at'=> Carbon::now(),
            'expires_at'=> Carbon::now()->addDays(30),
            'status'    => 'active'
        ]);

        return $this->render($response, 'plans/success.php', [
            'title' => 'Subscription Activated',
            'plan'  => $plan
        ]);
    }
}

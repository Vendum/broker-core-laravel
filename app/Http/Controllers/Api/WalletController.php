<?php

namespace App\Http\Controllers\Api;

use App\Application\Actions\Wallet\ExchangeMoneyAction;
use App\Domain\ValueObjects\Currency;
use App\Domain\ValueObjects\Money;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WalletController extends Controller
{
    public function exchange(Request $request, ExchangeMoneyAction $action)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer',
            'amount' => 'required|numeric|min:0.01',
            'from_currency' => 'required|string|size:3',
            'to_currency' => 'required|string|size:3',
            'idempotency_key' => 'required|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $amountInCents = (int) ($request->amount * 100);

            $moneyFrom = new Money(
                $amountInCents,
                new Currency($request->from_currency)
            );

            $targetCurrency = new Currency($request->to_currency);

            $action->execute(
                $request->user_id,
                $moneyFrom,
                $targetCurrency,
                $request->idempotency_key
            );

            return response()->json(['status' => 'success', 'message' => 'Exchange completed']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 400);
        }
    }
}

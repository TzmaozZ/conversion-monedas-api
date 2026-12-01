<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CurrencyController extends Controller
{
    public function rate()
    {
        return response()->json([
            'exchange_rate' => 950,
        ], 200);
    }

    public function convert(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|integer|gt:0|max:100000000',
        ], [
            'amount.required' => 'El campo amount es obligatorio.',
            'amount.numeric' => 'El monto debe ser numérico.',
            'amount.integer' => 'El monto debe corresponder a un número entero de pesos chilenos.',
            'amount.gt' => 'El monto debe ser mayor a cero.',
            'amount.max' => 'El monto no puede superar los $100.000.000 CLP.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first('amount'),
            ], 422);
        }

        $rate = 950;
        $amountClp = (int) $request->input('amount');
        $amountUsd = round($amountClp / $rate, 2);

        return response()->json([
            'success' => true,
            'amount_clp' => $amountClp,
            'amount_usd' => $amountUsd,
            'exchange_rate' => $rate,
        ], 200);
    }
}
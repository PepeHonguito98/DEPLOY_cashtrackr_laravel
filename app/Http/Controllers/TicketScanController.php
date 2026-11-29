<?php

namespace App\Http\Controllers;

use App\Ai\Agents\TicketScanner;
use App\Models\Expense;
use App\Models\Budget;
use Illuminate\Http\Request;
use Laravel\Ai\Files\Image;

class TicketScanController extends Controller
{
    // Hacemos el store
    public function store(Request $request, Budget $budget)
    {

        $data = $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ]);

        set_time_limit(300); // Aumenta el tiempo máximo de ejecución a 5 minutos

        $response = (new TicketScanner())->
        prompt(
            'Lee el ticket de venta a partir de la imagen y extrae la información estructurada.',
            attachments: [Image::fromUpload($request->file('image'))],
            provider: 'openrouter',
            model: 'nvidia/nemotron-3.5-super-vl:free',
            // model: 'inclusionai/ling-3.2-flash:free',
            timeout: 120
        );


        if(empty($response['items'])) {
            return response()->json([
                'success' => false,
                'message' => 'No se encontraron items en el ticket.',
                'data' => $response->toArray(),
            ], 422);
        }

        return response()->json(
            $this->createExpenses(
                $budget,
                $response['store'],
                $response['category'],
                $response['items']
            )
        );
    }

    private function createExpenses(Budget $budget, string $store, string $category, array $items): array
    {
        $created = [];

        foreach ($items as $item) {
            $expense = Expense::create([
                'budget_id' => $budget->id,
                'name' => $store . ' - ' . $item['name'],
                'amount' => $item['price'],
                'category' => $budget->isGeneral() ? $category : null,
            ]);

            $cat = $expense->category ? $expense->category->label() : 'Sin categoría';
            $created[] = "- {$expense->name}: \${$expense->amount} ({$cat})";
        }

        $total = array_sum(array_column($items, 'price'));

        return [
            'success' => true,
            'message' => "Se registraron " . count($created) . " gastos del ticket:\n" .
                implode("\n", $created) .
                "\nTotal: \${$total}",
        ];
    }
}

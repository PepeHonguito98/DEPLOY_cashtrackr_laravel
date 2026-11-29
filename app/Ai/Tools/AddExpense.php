<?php

namespace App\Ai\Tools;
use App\Models\Expense;
use App\ExpenseCategory;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

use Illuminate\Support\Facades\Log;

class AddExpense implements Tool
{

    public function __construct(
        public int $budgetId,
        public bool $hasCategory
    )
    {
    }

    /**
     * Get the description of the tool's purpose.
     */
    public function description(): Stringable|string
    {

        if ($this->hasCategory) {
            return 'Agrega un gasto con categoría. Requiere nombre, cantidad y que se especifique la categoría del gasto, o que des sugiere la categoría más apropiada según el nombre del gasto. Por ejemplo: "Uber" → transportation, "Pizza" → food, "Netflix" → subscriptions, "Dentista" → health, "Pintura" → home.';
        } else {
            return 'Agrega un gasto sin categoría. Requiere nombre y cantidad del gasto.';
        }
    }


    public function handle(Request $request): Stringable|string
    {
        Log::info('AddExpense ejecutado', [
            'budget_id' => $this->budgetId,
            'name' => $request['name'] ?? null,
            'amount' => $request['amount'] ?? null,
        ]);


        $name = $request['name'] ?? null;
        $amount = $request['amount'] ?? null;

        if (!$name || !$amount) {
            return '[EXPENSE_ERROR] Se necesita un nombre y un monto para agregar el gasto.';
        }

        $data = [
            'budget_id' => $this->budgetId,
            'name' => $name,
            'amount' => $amount,
        ];

        if ($this->hasCategory && ($request['category'] ?? null)) {
            $category = $request['category'];

            // Si ya recibimos un Enum, obtenemos su valor.
            $categoryValue = $category instanceof ExpenseCategory
                ? $category->value
                : $category;

            // Validamos el valor.
            $categoryEnum = ExpenseCategory::tryFrom($categoryValue);

            if (!$categoryEnum) {
                return '[EXPENSE_ERROR] La categoría no es válida.';
            }

            // Guardamos el valor de texto en la base de datos.
            $data['category'] = $categoryEnum->value;
        }

        $expense = Expense::create($data);

        $cat = $category ?? null;
        if ($cat) {
            $cat = $cat instanceof ExpenseCategory
                ? $cat
                : ExpenseCategory::tryFrom($cat);
        }

        return "[EXPENSE_CREATED] Gasto agregado exitosamente: {$expense->name} por \${$expense->amount}" . ($cat ? " ({$cat->value})" : "");
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'name' => $schema->string()->description('Nombre del gasto (ej: Cemento, Uber, Renta)')->required(),
            'amount' => $schema->number()->description('Monto del gasto en número (ej: 30, 100.50)')->required(),
            'category' => $schema->string()->description('Categoría del gasto. Valores permitidos: food, transportation, health, entertainment, subscriptions, beauty, clothing, home, education, pets, other'),
        ];
    }
}
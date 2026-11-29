<?php

namespace App\Ai\Tools;

use App\Models\Expense;
use App\Models\Category;
use App\ExpenseCategory;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class SearchExpenses implements Tool
{

    public function __construct(public int $budgetId)
    {
    }

    /**
     * Get the description of the tool's purpose.
     */
    public function description(): Stringable|string
    {
        return 'Buscar gastos en el presupuesto, por nombre, monto o categoría. Permite filtrar y obtener información detallada de los gastos existentes. Puede traer todos los gastos que coincidan con los criterios de búsqueda.';
    }

    /**
     * Execute the tool.
     */
    public function handle(Request $request): Stringable|string
    {
        $query = Expense::where('budget_id', $this->budgetId);

        if ($request['name'] ?? null) {
            $query->where('name', 'ilike', '%' . $request['name'] . '%');
        }

        if ($request['category'] ?? null) {
            $query->where('category', 'ilike', '%' . $request['category'] . '%');
        }

        $expenses = $query->get(['name', 'amount', 'category', 'created_at']);

        if ($expenses->isEmpty()) {
            return 'No se encontraron gastos con esos criterios.';
        }

        $total = $expenses->sum('amount');

        return "Gastos encontrados ({$expenses->count()}):\n" .
        $expenses->map(function ($e) {
        $cat = $e->category
            ? ExpenseCategory::tryFrom($e->category)?->label() ?? 'Sin categoría'
            : 'Sin categoría';
            return "- {$e->name}: \${$e->amount} ({$cat})";
        })->implode("\n") .
        "\n\nTotal: \${$total}";
    }

    /**
     * Get the tool's schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'name' => $schema->string()->description('Nombre del gasto a buscar, ej. "Uber", "Pizza", "Netflix".'),
            'category' => $schema->string()->description('Categoría del gasto a buscar, ej. "food", "transportation", "health".')
        ];
    }
}

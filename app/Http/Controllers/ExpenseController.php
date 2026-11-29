<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Budget;
use App\Http\Requests\ExpenseRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Routing\Attributes\Controllers\Middleware;

#[Middleware('auth')]
#[Middleware('verified')]
class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ExpenseRequest $request, Budget $budget)
    {
        Gate::authorize('create', [Expense::class, $budget]);

        $expense = $budget->expenses()->create($request->validated());
        return redirect()->route('budgets.show', $budget->id)->with('success', 'Gasto agregado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Expense $expense)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Expense $expense)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    #[Authorize('update', 'expense')]
    public function update(ExpenseRequest $request, Budget $budget, Expense $expense)
    {
        $expense->update($request->validated());
        return redirect()
            ->route('budgets.show', $budget)
            ->with('success', 'Gasto actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    #[Authorize('delete', 'expense')]
    public function destroy(Budget $budget, Expense $expense)
    {
        $expense->delete();
        return redirect()
        ->route('budgets.show', $budget)
        ->with('success', 'Gasto eliminado correctamente');
    }
}

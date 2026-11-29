import type { Expense } from "./expense";

type BudgetType = "general" | "goal";

export interface Budget {
    id: number;
    name: string;
    amount: string;
    created_at: string;
    updated_at: string;
    type: BudgetType;
    expenses: Expense[];
}

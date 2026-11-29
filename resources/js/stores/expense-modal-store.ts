import { Budget } from "@/types/budget";
import { Category } from "@/types/category";
import { create } from "zustand";
import type { Expense } from "@/types/expense";
import { devtools } from "zustand/middleware";

type ExpenseModalStore = {
    open: boolean;
    budget: Budget | null;
    expense: Expense | null;
    categories: Category[];
    openCreateModal: () => void;
    openEditModal: (expense: Expense) => void;
    closeCreateModal: () => void;
    setBudget: (budget: Budget | null) => void;
    setCategories: (categories: Category[]) => void;
};

export const useExpenseModalStore = create<ExpenseModalStore>()(
    devtools((set) => ({
        open: false,
        budget: null,
        categories: [],
        expense: null,
        openCreateModal: () => set({ open: true, expense: null }),
        openEditModal: (expense: Expense) => set({ open: true, expense }),
        closeCreateModal: () => set({ open: false, expense: null }),
        setBudget: (budget: Budget | null) => set({ budget }),
        setCategories: (categories: Category[]) => set({ categories }),
    })),
);

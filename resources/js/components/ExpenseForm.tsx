import React from "react";
import { useForm } from "@inertiajs/react";
import { useExpenseModalStore } from "@/stores/expense-modal-store";
import Ziggy from "@/ziggy";
import { route } from "ziggy-js";
import InputError from "./InputError";
import { DialogTitle } from "@headlessui/react";

export default function ExpenseForm() {
    // Capturamos el presupuesto y las categorías desde el store
    const budget = useExpenseModalStore((state) => state.budget);
    const expense = useExpenseModalStore((state) => state.expense);
    const categories = useExpenseModalStore((state) => state.categories);

    const isEditting = !!expense;

    const closeCreateModal = useExpenseModalStore(
        (state) => state.closeCreateModal,
    );

    const { data, setData, post, put, errors, reset, processing } = useForm({
        name: expense?.name ?? "",
        amount: expense?.amount ?? "",
        category: expense?.category ?? "",
    });

    if (!budget) return null;

    const submit = (e: React.SubmitEvent<HTMLFormElement>) => {
        e.preventDefault();

        console.log(data);
        if (isEditting && expense) {
            put(
                route("expenses.update", {
                    budget: budget.id,
                    expense: expense.id,
                }),
                {
                    onSuccess: () => {
                        reset();
                        closeCreateModal();
                    },
                    preserveScroll: true,
                },
            );
        } else {
            post(route("expenses.store", budget.id), {
                onSuccess: () => {
                    reset();
                    closeCreateModal();
                },
                preserveScroll: true,
            });
        }
    };

    return (
        <>
            <DialogTitle
                as="h3"
                className="text-4xl font-black mt-10 text-center"
            >
                {isEditting ? "Editar Gasto" : "Nuevo Gasto"}
            </DialogTitle>

            <div className="p-10 flex justify-center">
                <form
                    onSubmit={submit}
                    className="flex flex-col space-y-3 w-full"
                >
                    <div className="space-y-3">
                        <label
                            htmlFor="name"
                            className="block text-xl font-bold"
                        >
                            Nombre Gasto
                        </label>
                        <input
                            id="name"
                            type="text"
                            placeholder="Nombre del gasto"
                            className="w-full border border-gray-300 p-3 rounded-lg"
                            value={data.name}
                            onChange={(e) => setData("name", e.target.value)}
                        />
                        {errors.name && <InputError>{errors.name}</InputError>}
                    </div>

                    <div className="space-y-3">
                        <label
                            htmlFor="amount"
                            className="block text-xl font-bold"
                        >
                            Cantidad Gasto
                        </label>
                        <input
                            id="amount"
                            type="number"
                            placeholder="Cantidad"
                            className="w-full border border-gray-300 p-3 rounded-lg"
                            value={data.amount}
                            onChange={(e) => setData("amount", e.target.value)}
                        />
                        {errors.amount && (
                            <InputError>{errors.amount}</InputError>
                        )}
                    </div>

                    {budget.type === "general" && (
                        <div className="space-y-3">
                            <label
                                htmlFor="category"
                                className="block text-xl font-bold"
                            >
                                Categoría Gasto
                            </label>
                            <select
                                name="category"
                                id="category"
                                className="w-full border border-gray-300 p-3 rounded-lg"
                                value={data.category}
                                onChange={(e) =>
                                    setData("category", e.target.value)
                                }
                            >
                                <option value="">Selecciona Categoría</option>
                                {categories.map((category) => (
                                    <option
                                        key={category.value}
                                        value={category.value}
                                    >
                                        {category.label}
                                    </option>
                                ))}
                            </select>
                            {errors.category && (
                                <InputError>{errors.category}</InputError>
                            )}
                        </div>
                    )}

                    <button
                        type="submit"
                        className={`${processing ? "opacity-60 cursor-not-allowed" : " hover:bg-purple-800 cursor-pointer"} bg-purple-950 mt-5 w-full p-3 rounded-lg text-white font-bold  text-xl `}
                        disabled={processing}
                    >
                        {processing
                            ? "Guardando..."
                            : isEditting
                              ? "Editar Gasto"
                              : "Agregar Gasto"}
                    </button>
                </form>
            </div>
        </>
    );
}

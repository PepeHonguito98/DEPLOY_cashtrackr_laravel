import { useState, useRef } from "react";
import { useChat } from "@ai-sdk/react";
import { DefaultChatTransport } from "ai";
import { toast } from "react-toastify";
import { router } from "@inertiajs/react";

type Props = {
    budgetId: number;
    name?: string | null;
};

export default function CashTrackrAgent({ budgetId, name }: Props) {
    // Estado para manejar el input del usuario en el chat.
    const [input, setInput] = useState("");
    const [isScanning, setIsScanning] = useState(false);

    // Referencia al input de archivo para subir imágenes.
    const fileInputRef = useRef<HTMLInputElement | null>(null);

    // Configuración del chat con el agente de CashTrackr
    const { sendMessage, messages, setMessages, status } = useChat({
        transport: new DefaultChatTransport({
            api: `/dashboard/budgets/${budgetId}/chat`,
        }),
        onFinish: ({ message }) => {
            // Verificamos si se ha creado un gasto usando la herramienta AddExpense y si ha finalizado correctamente.
            // const expenseCreated = message.parts.some((part) => {
            //     return (
            //         part.type === "text" &&
            //         part.text.includes("[EXPENSE_CREATED]")
            //     );
            // });

            // Verificamos si se ha creado un gasto usando la herramienta AddExpense y si ha finalizado correctamente.
            const expenseCreated = message.parts.some((part) => {
                const isAddExpenseTool = part.type === "tool-AddExpense";
                const finished =
                    "state" in part && part.state === "output-available";

                return isAddExpenseTool && finished;
            });

            if (expenseCreated) {
                console.log("Expense was created successfully.");
                toast.success("Gasto agregado exitosamente.");
                router.reload({ only: ["budget", "expenses"] });
            }
        },
    });

    // Maneja la subida de imágenes desde el input de archivo.
    const handleImageUpload = async (
        e: React.ChangeEvent<HTMLInputElement>,
    ) => {
        setIsScanning(true);
        const file = e.target.files?.[0];
        if (file) {
            // Aquí puedes manejar la subida de la imagen, por ejemplo, enviándola al servidor.
            console.log("Imagen seleccionada:", file);

            setMessages((prev) => [
                ...prev,
                {
                    id: crypto.randomUUID(),
                    role: "user" as const,
                    content: `Ticket de compra subido`,
                    parts: [
                        {
                            type: "text" as const,
                            text: `Imagen subida: ${file.name}`,
                        },
                    ],
                },
            ]);

            try {
                // El csrfToken se obtiene del meta tag para proteger la solicitud POST contra CSRF.
                const csrfToken =
                    document
                        .querySelector<HTMLMetaElement>(
                            'meta[name="csrf-token"]',
                        )
                        ?.getAttribute("content") ?? "";

                // El formData se utiliza para enviar el archivo al servidor.
                const formData = new FormData();
                formData.append("image", file);

                const response = await fetch(
                    `/dashboard/budgets/${budgetId}/scan-ticket`,
                    {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": csrfToken,
                            Accept: "application/json",
                        },
                        credentials: "same-origin",
                        body: formData,
                    },
                );

                const data = await response.json();

                setMessages((prev) => [
                    ...prev,
                    {
                        id: crypto.randomUUID(),
                        role: "assistant" as const,
                        content: data.message,
                        parts: [
                            {
                                type: "text" as const,
                                text: data.message,
                            },
                        ],
                    },
                ]);

                if (data.success) {
                    toast.success("Ticket escaneado correctamente");
                }

                const result = await response.text();

                // console.log("Estado HTTP:", response.status);
                // console.log("Respuesta Laravel:", result);

                if (!response.ok) {
                    throw new Error(`Error ${response.status}: ${result}`);
                }
            } catch (error) {
                console.error("Error sending message:", error);
                setMessages((prev) => [
                    ...prev,
                    {
                        id: crypto.randomUUID(),
                        role: "user" as const,
                        content: `Error al enviar el archivo`,
                        parts: [
                            {
                                type: "text" as const,
                                text: `Error al enviar el archivo`,
                            },
                        ],
                    },
                ]);
            } finally {
                setIsScanning(false);
                console.log("Intento de envío de imagen finalizado.");
                if (fileInputRef.current) {
                    fileInputRef.current.value = "";
                }
            }
        }
    };

    const isBusy =
        status === "streaming" || status === "submitted" || isScanning;

    return (
        <section className="p-10 lg:px-5 shadow-lg mt-10">
            <h2 className="text-3xl font-bold">
                Pregunta sobre tu Presupuesto, añade gastos y más.
            </h2>
            <div className="space-y-3 mb-4 mt-8">
                {messages.map((m) => (
                    <div
                        key={m.id}
                        className={`p-3 border rounded-lg max-w-[80%] lg:max-w-[60%] ${
                            m.role === "user"
                                ? "bg-amber-500 text-white ml-auto"
                                : "bg-gray-100 mr-auto"
                        }`}
                    >
                        {m.parts.map((part, i) => {
                            if (part.type !== "text") return null;

                            const text = part.text
                                .replace("[EXPENSE_CREATED]", "")
                                .trim();

                            if (!text) return null;

                            return (
                                <p className="text-xl" key={i}>
                                    <strong>
                                        {m.role === "user"
                                            ? (name ?? "Tú")
                                            : "Agente"}
                                        :
                                    </strong>{" "}
                                    {text}
                                </p>
                            );
                        })}
                    </div>
                ))}

                {isScanning && (
                    <div className="bg-gray-100 mr-auto max-w-[80%] lg:max-w-[60%] p-3 rounded-lg ">
                        <p className="text-xl">
                            <strong>IA: </strong>
                            Escaneando imagen...
                        </p>
                    </div>
                )}
            </div>

            <form
                onSubmit={(e) => {
                    e.preventDefault();

                    if (input.trim() !== "") {
                        sendMessage({ text: input });
                        setInput("");
                    }
                }}
                className="flex flex-col gap-2"
            >
                <textarea
                    value={input}
                    onChange={(e) => setInput(e.target.value)}
                    placeholder="Consulta dudas sobre tu Presupuesto o Agrega Gastos"
                    className="w-full border border-gray-300 p-3 rounded-lg text-xl"
                    disabled={isBusy}
                />
                <div className="flex gap-2">
                    <button
                        type="submit"
                        className="flex-1 mt-5 bg-purple-950 hover:bg-purple-800 p-3 rounded-lg text-white font-bold text-xl cursor-pointer disabled:opacity-20"
                        disabled={isBusy || !input.trim()}
                    >
                        {isBusy ? "Enviando..." : "Consultar"}
                    </button>
                    <button
                        type="button"
                        onClick={() => fileInputRef.current?.click()}
                        className="mt-5 bg-amber-500 hover:bg-amber-500 p-3 rounded-lg text-white font-bold text-xl cursor-pointer disabled:opacity-20"
                        disabled={isBusy}
                    >
                        {isBusy ? "Subiendo..." : "Subir Ticket"}
                    </button>
                </div>
                <input
                    type="file"
                    accept="image/*"
                    className="hidden"
                    ref={fileInputRef}
                    onChange={(e) => handleImageUpload(e)}
                />
            </form>
        </section>
    );
}

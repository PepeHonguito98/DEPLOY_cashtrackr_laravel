type Props = {
    label: string;
    amount?: number;
};

export default function AmountDisplay({ label, amount }: Props) {
    return (
        <p className="text-2xl font-bold text-purple-950">
            {label}:{" "}
            <span className="text-3xl font-bold text-amber-500">
                ${amount?.toFixed(2) ?? "0.00"}
            </span>
        </p>
    );
}

export default function InputError({
    children,
}: {
    children?: React.ReactNode;
}) {
    if (!children) return null;
    return <p className="text-red-600 text-sm">{children}</p>;
}

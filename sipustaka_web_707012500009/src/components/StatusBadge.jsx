export default function StatusBadge({ status }) {
  const style =
    status === "Dikembalikan"
      ? "bg-emerald-100 text-emerald-800"
      : "bg-amber-100 text-amber-800";

  return (
    <span className={`text-xs font-medium px-2.5 py-0.5 rounded-sm ${style}`}>{status}</span>
  );
}

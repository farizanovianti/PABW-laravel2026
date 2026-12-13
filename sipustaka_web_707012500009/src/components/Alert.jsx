export default function Alert({ type = "error", children }) {
  const styles = {
    error: "text-red-800 bg-red-50 border-red-200",
    success: "text-emerald-800 bg-emerald-50 border-emerald-200",
  };

  return (
    <div className={`p-4 mb-4 text-sm rounded-lg border ${styles[type]}`} role="alert">
      {type === "error" && <span className="font-medium">Error: </span>}
      {children}
    </div>
  );
}

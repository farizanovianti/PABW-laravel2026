export default function Spinner({ text = "Memuat data..." }) {
  return (
    <div className="py-16 text-center">
      <div className="inline-block w-8 h-8 border-4 border-primary-600 border-t-transparent rounded-full animate-spin"></div>
      <p className="mt-4 text-gray-500">{text}</p>
    </div>
  );
}

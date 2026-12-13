import { useEffect, useState } from "react";
import { Link, useNavigate, useParams } from "react-router-dom";
import { apiRequest } from "../api/client";
import Alert from "../components/Alert";
import BookCover from "../components/BookCover";
import Spinner from "../components/Spinner";
import StatusBadge from "../components/StatusBadge";
import { formatDate, today } from "../utils/format";

export default function LoanDetailPage() {
  const { id } = useParams();
  const navigate = useNavigate();
  const [loan, setLoan] = useState(null);
  const [book, setBook] = useState(null);
  const [loading, setLoading] = useState(true);
  const [processing, setProcessing] = useState(false);
  const [error, setError] = useState("");
  const [message, setMessage] = useState("");

  useEffect(() => {
    async function loadLoan() {
      try {
        const data = await apiRequest(`/loans/${id}`);
        setLoan(data);
        const bookData = await apiRequest(`/books/${data.book_id}`).catch(() => null);
        setBook(bookData);
      } catch (err) {
        setError(err.message);
      } finally {
        setLoading(false);
      }
    }
    loadLoan();
  }, [id]);

  async function handleReturn() {
    setError("");
    setProcessing(true);
    try {
      const updated = await apiRequest(`/loans/${id}`, {
        method: "PATCH",
        body: JSON.stringify({ status: "Dikembalikan", tanggal_kembali: today() }),
      });
      setLoan(updated);
      setMessage("Buku berhasil dikembalikan.");
    } catch (err) {
      setError(err.message);
    } finally {
      setProcessing(false);
    }
  }

  async function handleDelete() {
    if (!window.confirm("Hapus data peminjaman ini?")) return;
    setError("");
    setProcessing(true);
    try {
      const data = await apiRequest(`/loans/${id}`, { method: "DELETE" });
      navigate("/loans", { state: { message: data.message } });
    } catch (err) {
      setError(err.message);
      setProcessing(false);
    }
  }

  if (loading) return <Spinner text="Memuat peminjaman..." />;

  if (!loan) {
    return (
      <div className="max-w-2xl mx-auto my-12 p-8 bg-white rounded-xl border border-gray-200 shadow-sm text-center">
        <Alert>{error || "Loan tidak ditemukan"}</Alert>
        <Link to="/loans" className="text-primary-600 hover:underline font-medium">
          ← Kembali ke Peminjaman Saya
        </Link>
      </div>
    );
  }

  return (
    <section className="max-w-3xl mx-auto bg-white rounded-2xl shadow-xs border border-gray-100 p-6 lg:p-10">
      <Link to="/loans" className="inline-flex text-sm font-medium text-gray-500 hover:text-primary-600 mb-6">
        ← Kembali ke Peminjaman Saya
      </Link>

      {message && <Alert type="success">{message}</Alert>}
      {error && <Alert>{error}</Alert>}

      <div className="grid gap-6 sm:grid-cols-[160px_1fr]">
        {book && <BookCover book={book} className="w-full aspect-[3/4] rounded-lg border border-gray-200" />}
        <div>
          <p className="text-sm text-gray-500">Detail Peminjaman #{loan.id}</p>
          <h1 className="mb-4 text-2xl font-extrabold text-gray-900">
            {book?.judul || `Buku #${loan.book_id}`}
          </h1>
          <dl className="divide-y divide-gray-100 border-y border-gray-100 mb-6 text-sm">
            <div className="grid grid-cols-3 py-2.5">
              <dt className="text-gray-500">Tanggal Pinjam</dt>
              <dd className="col-span-2 font-medium text-gray-900">{formatDate(loan.tanggal_pinjam)}</dd>
            </div>
            <div className="grid grid-cols-3 py-2.5">
              <dt className="text-gray-500">Tanggal Kembali</dt>
              <dd className="col-span-2 font-medium text-gray-900">{formatDate(loan.tanggal_kembali)}</dd>
            </div>
            <div className="grid grid-cols-3 py-2.5">
              <dt className="text-gray-500">Status</dt>
              <dd className="col-span-2">
                <StatusBadge status={loan.status} />
              </dd>
            </div>
          </dl>
          <div className="flex flex-wrap gap-3">
            {loan.status === "Dipinjam" && (
              <button
                onClick={handleReturn}
                disabled={processing}
                className="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 disabled:opacity-50 cursor-pointer"
              >
                Tandai Dikembalikan
              </button>
            )}
            <button
              onClick={handleDelete}
              disabled={processing}
              className="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-4 py-2 disabled:opacity-50 cursor-pointer"
            >
              Hapus Peminjaman
            </button>
          </div>
        </div>
      </div>
    </section>
  );
}

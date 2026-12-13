import { useEffect, useState } from "react";
import { Link, useLocation } from "react-router-dom";
import { apiRequest } from "../api/client";
import { useAuth } from "../auth/AuthContext";
import Alert from "../components/Alert";
import Spinner from "../components/Spinner";
import StatusBadge from "../components/StatusBadge";
import { formatDate, today } from "../utils/format";

export default function LoansPage() {
  const { user } = useAuth();
  const location = useLocation();
  const [loans, setLoans] = useState([]);
  const [books, setBooks] = useState({});
  const [loading, setLoading] = useState(true);
  const [processingId, setProcessingId] = useState(null);
  const [error, setError] = useState("");
  const [message, setMessage] = useState(location.state?.message || "");

  useEffect(() => {
    async function loadLoans() {
      try {
        const [loanData, bookData] = await Promise.all([
          apiRequest("/loans"),
          apiRequest("/books"),
        ]);
        const bookMap = {};
        bookData.forEach((book) => {
          bookMap[book.id] = book;
        });
        setBooks(bookMap);
        setLoans(loanData);
      } catch (err) {
        setError(err.message);
      } finally {
        setLoading(false);
      }
    }
    loadLoans();
  }, []);

  const myLoans = loans.filter((loan) => Number(loan.user_id) === Number(user?.id));

  async function handleReturn(loan) {
    setError("");
    setMessage("");
    setProcessingId(loan.id);
    try {
      const updated = await apiRequest(`/loans/${loan.id}`, {
        method: "PATCH",
        body: JSON.stringify({ status: "Dikembalikan", tanggal_kembali: today() }),
      });
      setLoans((current) => current.map((item) => (item.id === loan.id ? updated : item)));
      setMessage("Status peminjaman berhasil diubah menjadi Dikembalikan.");
    } catch (err) {
      setError(err.message);
    } finally {
      setProcessingId(null);
    }
  }

  async function handleDelete(loan) {
    if (!window.confirm("Hapus data peminjaman ini?")) return;
    setError("");
    setMessage("");
    setProcessingId(loan.id);
    try {
      const data = await apiRequest(`/loans/${loan.id}`, { method: "DELETE" });
      setLoans((current) => current.filter((item) => item.id !== loan.id));
      setMessage(data.message);
    } catch (err) {
      setError(err.message);
    } finally {
      setProcessingId(null);
    }
  }

  if (loading) return <Spinner text="Memuat peminjaman..." />;

  return (
    <section className="bg-white rounded-2xl shadow-xs border border-gray-100 p-6 lg:p-10">
      <div className="mb-6">
        <h1 className="text-3xl font-extrabold tracking-tight text-gray-900">Peminjaman Saya</h1>
        <p className="mt-1 text-gray-500">
          Daftar buku yang Anda pinjam. Pinjam buku baru melalui halaman detail buku di katalog.
        </p>
      </div>

      {message && <Alert type="success">{message}</Alert>}
      {error && <Alert>{error}</Alert>}

      {myLoans.length === 0 ? (
        <div className="text-center py-16 bg-gray-50 rounded-xl border border-dashed border-gray-300">
          <h3 className="text-lg font-medium text-gray-900">Belum ada peminjaman</h3>
          <p className="mt-1 text-sm text-gray-500">Pilih buku di katalog untuk mulai meminjam.</p>
          <Link
            to="/"
            className="mt-6 inline-flex text-white bg-primary-700 hover:bg-primary-800 font-medium rounded-lg text-sm px-4 py-2"
          >
            Lihat Katalog
          </Link>
        </div>
      ) : (
        <div className="overflow-x-auto rounded-lg border border-gray-200">
          <table className="w-full text-sm text-left text-gray-600">
            <thead className="text-xs text-gray-700 uppercase bg-gray-50">
              <tr>
                <th className="px-4 py-3">Buku</th>
                <th className="px-4 py-3">Tanggal Pinjam</th>
                <th className="px-4 py-3">Tanggal Kembali</th>
                <th className="px-4 py-3">Status</th>
                <th className="px-4 py-3 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody>
              {myLoans.map((loan) => (
                <tr key={loan.id} className="border-t border-gray-100">
                  <td className="px-4 py-3 font-medium text-gray-900">
                    <Link to={`/books/${loan.book_id}`} className="hover:text-primary-700 hover:underline">
                      {books[loan.book_id]?.judul || `Buku #${loan.book_id}`}
                    </Link>
                  </td>
                  <td className="px-4 py-3">{formatDate(loan.tanggal_pinjam)}</td>
                  <td className="px-4 py-3">{formatDate(loan.tanggal_kembali)}</td>
                  <td className="px-4 py-3">
                    <StatusBadge status={loan.status} />
                  </td>
                  <td className="px-4 py-3">
                    <div className="flex justify-end gap-2">
                      <Link
                        to={`/loans/${loan.id}`}
                        className="text-gray-900 bg-white border border-gray-300 hover:bg-gray-100 font-medium rounded-lg text-xs px-3 py-1.5"
                      >
                        Detail
                      </Link>
                      {loan.status === "Dipinjam" && (
                        <button
                          onClick={() => handleReturn(loan)}
                          disabled={processingId === loan.id}
                          className="text-white bg-primary-700 hover:bg-primary-800 font-medium rounded-lg text-xs px-3 py-1.5 disabled:opacity-50 cursor-pointer"
                        >
                          Kembalikan
                        </button>
                      )}
                      <button
                        onClick={() => handleDelete(loan)}
                        disabled={processingId === loan.id}
                        className="text-white bg-red-600 hover:bg-red-700 font-medium rounded-lg text-xs px-3 py-1.5 disabled:opacity-50 cursor-pointer"
                      >
                        Hapus
                      </button>
                    </div>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      )}
    </section>
  );
}

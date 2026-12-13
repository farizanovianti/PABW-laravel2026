import { useEffect, useState } from "react";
import { Link, useNavigate, useParams } from "react-router-dom";
import { apiRequest } from "../api/client";
import { useAuth } from "../auth/AuthContext";
import Alert from "../components/Alert";
import BookCover from "../components/BookCover";
import Spinner from "../components/Spinner";
import { today } from "../utils/format";

const inputClass =
  "bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5";

export default function BookDetailPage() {
  const { id } = useParams();
  const navigate = useNavigate();
  const { token } = useAuth();
  const [book, setBook] = useState(null);
  const [loan, setLoan] = useState({ tanggal_pinjam: today(), tanggal_kembali: "" });
  const [loading, setLoading] = useState(true);
  const [deleting, setDeleting] = useState(false);
  const [borrowing, setBorrowing] = useState(false);
  const [error, setError] = useState("");

  useEffect(() => {
    async function loadBook() {
      try {
        const data = await apiRequest(`/books/${id}`);
        setBook(data);
      } catch (err) {
        setError(err.message);
      } finally {
        setLoading(false);
      }
    }
    loadBook();
  }, [id]);

  async function handleDelete() {
    const confirmed = window.confirm(
      "Hapus buku ini beserta sampul dan data peminjamannya? Tindakan ini tidak dapat dibatalkan.",
    );
    if (!confirmed) return;

    setError("");
    setDeleting(true);
    try {
      await apiRequest(`/books/${id}`, { method: "DELETE" });
      navigate("/");
    } catch (err) {
      setError(err.message);
    } finally {
      setDeleting(false);
    }
  }

  async function handleBorrow(event) {
    event.preventDefault();
    setError("");
    setBorrowing(true);
    try {
      await apiRequest("/loans", {
        method: "POST",
        body: JSON.stringify({
          book_id: book.id,
          tanggal_pinjam: loan.tanggal_pinjam,
          tanggal_kembali: loan.tanggal_kembali || null,
          status: "Dipinjam",
        }),
      });
      navigate("/loans", {
        state: { message: `Buku "${book.judul}" berhasil dipinjam.` },
      });
    } catch (err) {
      setError(err.message);
    } finally {
      setBorrowing(false);
    }
  }

  if (loading) return <Spinner text="Memuat buku..." />;

  if (!book) {
    return (
      <div className="max-w-2xl mx-auto my-12 p-8 bg-white rounded-xl border border-gray-200 shadow-sm text-center">
        <Alert>{error || "Buku tidak ditemukan"}</Alert>
        <Link to="/" className="text-primary-600 hover:underline font-medium">
          ← Kembali ke katalog
        </Link>
      </div>
    );
  }

  const details = [
    ["Penulis", book.penulis],
    ["Penerbit", book.penerbit],
    ["Tahun Terbit", book.tahun_terbit],
    ["Stok", book.stok],
    ["File Sampul", book.file_name || "Belum ada sampul"],
  ];

  return (
    <section className="bg-white rounded-2xl shadow-xs border border-gray-100 p-6 lg:p-10">
      <Link to="/" className="inline-flex text-sm font-medium text-gray-500 hover:text-primary-600 mb-6">
        ← Kembali ke Katalog
      </Link>

      {error && <Alert>{error}</Alert>}

      <div className="grid gap-8 md:grid-cols-[260px_1fr]">
        <div>
          <BookCover book={book} className="w-full aspect-[3/4] rounded-lg border border-gray-200" />
          {book.cover_url && (
            <a
              href={book.cover_url}
              target="_blank"
              rel="noreferrer"
              className="mt-3 inline-block text-sm text-primary-600 hover:underline"
            >
              Buka sampul ukuran penuh
            </a>
          )}
        </div>

        <div>
          <h1 className="mb-4 text-3xl font-extrabold leading-tight text-gray-900 lg:text-4xl">
            {book.judul}
          </h1>

          <dl className="divide-y divide-gray-100 border-y border-gray-100 mb-6">
            {details.map(([label, value]) => (
              <div key={label} className="grid grid-cols-3 py-2.5 text-sm">
                <dt className="text-gray-500">{label}</dt>
                <dd className="col-span-2 font-medium text-gray-900">{value}</dd>
              </div>
            ))}
          </dl>

          {token && (
            <>
              <div className="flex flex-wrap gap-3 mb-8">
                <Link
                  to={`/books/${id}/edit`}
                  className="inline-flex items-center text-gray-900 bg-white border border-gray-300 hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-4 py-2 transition-colors"
                >
                  Edit Buku
                </Link>
                <button
                  onClick={handleDelete}
                  disabled={deleting}
                  className="inline-flex items-center text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-4 py-2 transition-colors cursor-pointer disabled:opacity-50"
                >
                  {deleting ? "Menghapus..." : "Hapus Buku"}
                </button>
              </div>

              <form onSubmit={handleBorrow} className="p-5 bg-gray-50 rounded-xl border border-gray-200">
                <h2 className="mb-4 text-base font-semibold text-gray-900">Pinjam Buku Ini</h2>
                <div className="grid gap-4 sm:grid-cols-2">
                  <div>
                    <label htmlFor="tanggal_pinjam" className="block mb-2 text-sm font-medium text-gray-900">
                      Tanggal Pinjam
                    </label>
                    <input
                      type="date"
                      id="tanggal_pinjam"
                      value={loan.tanggal_pinjam}
                      onChange={(e) => setLoan({ ...loan, tanggal_pinjam: e.target.value })}
                      className={inputClass}
                      required
                    />
                  </div>
                  <div>
                    <label htmlFor="tanggal_kembali" className="block mb-2 text-sm font-medium text-gray-900">
                      Rencana Kembali (opsional)
                    </label>
                    <input
                      type="date"
                      id="tanggal_kembali"
                      value={loan.tanggal_kembali}
                      min={loan.tanggal_pinjam}
                      onChange={(e) => setLoan({ ...loan, tanggal_kembali: e.target.value })}
                      className={inputClass}
                    />
                  </div>
                </div>
                <button
                  type="submit"
                  disabled={borrowing}
                  className="mt-4 text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 transition-colors disabled:opacity-50 cursor-pointer"
                >
                  {borrowing ? "Memproses..." : "Pinjam Sekarang"}
                </button>
              </form>
            </>
          )}

          {!token && (
            <p className="text-sm text-gray-500">
              <Link to="/login" className="font-medium text-primary-600 hover:underline">
                Login
              </Link>{" "}
              untuk meminjam, mengubah, atau menghapus buku.
            </p>
          )}
        </div>
      </div>
    </section>
  );
}

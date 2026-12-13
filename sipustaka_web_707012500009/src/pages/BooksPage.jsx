import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import { apiRequest } from "../api/client";
import { useAuth } from "../auth/AuthContext";
import Alert from "../components/Alert";
import BookCover from "../components/BookCover";

export default function BooksPage() {
  const { token } = useAuth();
  const [books, setBooks] = useState([]);
  const [keyword, setKeyword] = useState("");
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    async function loadBooks() {
      try {
        const data = await apiRequest("/books");
        setBooks(data);
      } catch (err) {
        setError(err.message);
      } finally {
        setLoading(false);
      }
    }
    loadBooks();
  }, []);

  const search = keyword.toLowerCase();
  const filteredBooks = books.filter(
    (book) =>
      book.judul.toLowerCase().includes(search) ||
      book.penulis.toLowerCase().includes(search),
  );

  return (
    <section className="bg-white rounded-2xl shadow-xs border border-gray-100 overflow-hidden">
      <div className="py-8 px-4 mx-auto max-w-screen-xl lg:py-12 lg:px-6">
        <div className="mx-auto max-w-screen-sm text-center mb-8">
          <h2 className="mb-4 text-3xl lg:text-4xl tracking-tight font-extrabold text-gray-900">
            Katalog Buku
          </h2>
          <p className="font-light text-gray-500 sm:text-lg">
            Koleksi buku perpustakaan yang diambil langsung dari REST API SiPustaka.
          </p>
          <div className="mt-6 flex flex-col sm:flex-row gap-3 justify-center">
            <input
              type="search"
              value={keyword}
              onChange={(e) => setKeyword(e.target.value)}
              placeholder="Cari judul atau penulis..."
              className="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full sm:w-72 p-2.5"
            />
            {token && (
              <Link
                to="/books/new"
                className="inline-flex items-center justify-center gap-2 text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 transition-colors"
              >
                + Tambah Buku
              </Link>
            )}
          </div>
        </div>

        {error && <Alert>{error}</Alert>}

        {loading ? (
          <div className="grid gap-6 grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
            {[1, 2, 3, 4].map((n) => (
              <div key={n} className="rounded-lg border border-gray-200 animate-pulse">
                <div className="aspect-[3/4] bg-gray-200 rounded-t-lg"></div>
                <div className="p-4 space-y-2">
                  <div className="h-5 bg-gray-200 rounded-sm"></div>
                  <div className="h-4 w-2/3 bg-gray-200 rounded-sm"></div>
                </div>
              </div>
            ))}
          </div>
        ) : filteredBooks.length === 0 ? (
          <div className="text-center py-16 bg-gray-50 rounded-xl border border-dashed border-gray-300">
            <h3 className="text-lg font-medium text-gray-900">
              {books.length === 0 ? "Belum ada buku" : "Buku tidak ditemukan"}
            </h3>
            <p className="mt-1 text-sm text-gray-500">
              {books.length === 0
                ? "Tambahkan buku pertama ke katalog SiPustaka."
                : "Coba kata kunci lain."}
            </p>
          </div>
        ) : (
          <div className="grid gap-6 grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
            {filteredBooks.map((book) => (
              <Link
                key={book.id}
                to={`/books/${book.id}`}
                className="group bg-white rounded-lg border border-gray-200 shadow-xs hover:shadow-md transition-shadow overflow-hidden flex flex-col"
              >
                <BookCover book={book} className="w-full aspect-[3/4] rounded-t-lg" />
                <div className="p-4 flex flex-col flex-1">
                  <h3 className="font-bold text-gray-900 group-hover:text-primary-700 line-clamp-2">
                    {book.judul}
                  </h3>
                  <p className="text-sm text-gray-500 mt-1">{book.penulis}</p>
                  <p className="text-xs text-gray-400 mt-1">
                    {book.penerbit} · {book.tahun_terbit}
                  </p>
                  <span
                    className={`mt-3 self-start text-xs font-medium px-2.5 py-0.5 rounded-sm ${
                      Number(book.stok) > 0
                        ? "bg-primary-100 text-primary-800"
                        : "bg-red-100 text-red-800"
                    }`}
                  >
                    Stok: {book.stok}
                  </span>
                </div>
              </Link>
            ))}
          </div>
        )}
      </div>
    </section>
  );
}

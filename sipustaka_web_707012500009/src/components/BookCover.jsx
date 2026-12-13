export default function BookCover({ book, className = "" }) {
  if (book.cover_url) {
    return (
      <img
        src={`${book.cover_url}?v=${encodeURIComponent(book.updated_at || "")}`}
        alt={`Sampul ${book.judul}`}
        className={`object-cover bg-gray-100 ${className}`}
      />
    );
  }

  return (
    <div
      className={`flex flex-col items-center justify-center bg-linear-to-br from-primary-600 to-primary-800 text-white p-4 text-center ${className}`}
    >
      <svg className="w-10 h-10 mb-2 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path
          strokeLinecap="round"
          strokeLinejoin="round"
          strokeWidth="1.5"
          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
        />
      </svg>
      <span className="text-sm font-semibold line-clamp-3">{book.judul}</span>
    </div>
  );
}

import { useEffect, useState } from "react";
import { Link, useNavigate, useParams } from "react-router-dom";
import { apiRequest } from "../api/client";
import Alert from "../components/Alert";
import Spinner from "../components/Spinner";

const MAX_FILE_SIZE = 2 * 1024 * 1024;

const inputClass =
  "bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5";

const emptyForm = {
  judul: "",
  penulis: "",
  penerbit: "",
  tahun_terbit: "",
  stok: "",
};

export default function BookFormPage() {
  const { id } = useParams();
  const navigate = useNavigate();
  const isEdit = Boolean(id);

  const [form, setForm] = useState(emptyForm);
  const [file, setFile] = useState(null);
  const [preview, setPreview] = useState("");
  const [currentCover, setCurrentCover] = useState(null);
  const [removeFile, setRemoveFile] = useState(false);
  const [loading, setLoading] = useState(isEdit);
  const [submitting, setSubmitting] = useState(false);
  const [error, setError] = useState("");

  useEffect(() => {
    if (!isEdit) return;
    async function loadBook() {
      try {
        const data = await apiRequest(`/books/${id}`);
        setForm({
          judul: data.judul,
          penulis: data.penulis,
          penerbit: data.penerbit,
          tahun_terbit: data.tahun_terbit,
          stok: data.stok,
        });
        if (data.cover_url) {
          setCurrentCover({
            url: `${data.cover_url}?v=${encodeURIComponent(data.updated_at || "")}`,
            name: data.file_name,
          });
        }
      } catch (err) {
        setError(err.message);
      } finally {
        setLoading(false);
      }
    }
    loadBook();
  }, [id, isEdit]);

  function handleChange(event) {
    setForm((current) => ({
      ...current,
      [event.target.name]: event.target.value,
    }));
  }

  function handleFileChange(event) {
    const selected = event.target.files[0] || null;
    if (preview) URL.revokeObjectURL(preview);
    setPreview("");

    if (selected && selected.size > MAX_FILE_SIZE) {
      setError("Ukuran sampul maksimal 2 MB.");
      event.target.value = "";
      setFile(null);
      return;
    }

    setError("");
    setFile(selected);
    if (selected) {
      setPreview(URL.createObjectURL(selected));
      setRemoveFile(false);
    }
  }

  async function handleSubmit(event) {
    event.preventDefault();
    setError("");
    setSubmitting(true);

    const formData = new FormData();
    Object.entries(form).forEach(([key, value]) => formData.append(key, value));
    if (file) formData.append("file", file);

    if (isEdit) {
      formData.append("_method", "PATCH");
      if (!file && removeFile) formData.append("remove_file", "1");
    }

    try {
      const data = await apiRequest(isEdit ? `/books/${id}` : "/books", {
        method: "POST",
        body: formData,
      });
      navigate(`/books/${data.id ?? id}`);
    } catch (err) {
      setError(err.message);
    } finally {
      setSubmitting(false);
    }
  }

  if (loading) return <Spinner text="Memuat form..." />;

  const shownCover = preview || (!removeFile && currentCover?.url);

  return (
    <section className="max-w-3xl mx-auto my-6 p-6 sm:p-8 bg-white border border-gray-200 rounded-xl shadow-xs">
      <div className="mb-6">
        <Link
          to={isEdit ? `/books/${id}` : "/"}
          className="inline-flex text-sm font-medium text-gray-500 hover:text-primary-600"
        >
          ← Batal & Kembali
        </Link>
        <h1 className="mt-3 text-2xl font-bold tracking-tight text-gray-900">
          {isEdit ? "Edit Buku" : "Tambah Buku Baru"}
        </h1>
        <p className="mt-1 text-sm text-gray-500">
          {isEdit
            ? "Perbarui data dan sampul buku."
            : "Masukkan data buku baru ke katalog SiPustaka."}
        </p>
      </div>

      {error && <Alert>{error}</Alert>}

      <form onSubmit={handleSubmit} className="grid gap-6 md:grid-cols-[1fr_200px]">
        <div className="space-y-5">
          <div>
            <label htmlFor="judul" className="block mb-2 text-sm font-medium text-gray-900">
              Judul Buku
            </label>
            <input
              id="judul"
              name="judul"
              value={form.judul}
              onChange={handleChange}
              maxLength={255}
              placeholder="Misal: Laskar Pelangi"
              className={inputClass}
              required
            />
          </div>
          <div className="grid gap-5 sm:grid-cols-2">
            <div>
              <label htmlFor="penulis" className="block mb-2 text-sm font-medium text-gray-900">
                Penulis
              </label>
              <input
                id="penulis"
                name="penulis"
                value={form.penulis}
                onChange={handleChange}
                maxLength={255}
                className={inputClass}
                required
              />
            </div>
            <div>
              <label htmlFor="penerbit" className="block mb-2 text-sm font-medium text-gray-900">
                Penerbit
              </label>
              <input
                id="penerbit"
                name="penerbit"
                value={form.penerbit}
                onChange={handleChange}
                maxLength={255}
                className={inputClass}
                required
              />
            </div>
            <div>
              <label htmlFor="tahun_terbit" className="block mb-2 text-sm font-medium text-gray-900">
                Tahun Terbit
              </label>
              <input
                id="tahun_terbit"
                name="tahun_terbit"
                type="number"
                value={form.tahun_terbit}
                onChange={handleChange}
                placeholder="2005"
                className={inputClass}
                required
              />
            </div>
            <div>
              <label htmlFor="stok" className="block mb-2 text-sm font-medium text-gray-900">
                Stok
              </label>
              <input
                id="stok"
                name="stok"
                type="number"
                min="0"
                value={form.stok}
                onChange={handleChange}
                placeholder="10"
                className={inputClass}
                required
              />
            </div>
          </div>
          <div>
            <label htmlFor="file" className="block mb-2 text-sm font-medium text-gray-900">
              Sampul Buku (opsional, maks. 2 MB)
            </label>
            <input
              id="file"
              name="file"
              type="file"
              accept=".jpg,.jpeg,.png"
              onChange={handleFileChange}
              className={inputClass}
            />
            <p className="mt-1 text-xs text-gray-500">Format jpg, jpeg, atau png.</p>
            {isEdit && currentCover && !file && (
              <label className="mt-3 flex items-center gap-2 text-sm text-gray-700">
                <input
                  type="checkbox"
                  checked={removeFile}
                  onChange={(e) => setRemoveFile(e.target.checked)}
                />
                Hapus sampul saat ini ({currentCover.name})
              </label>
            )}
          </div>
        </div>

        <div>
          <p className="mb-2 text-sm font-medium text-gray-900">Pratinjau Sampul</p>
          {shownCover ? (
            <img
              src={shownCover}
              alt="Pratinjau sampul"
              className="w-full aspect-[3/4] object-cover rounded-lg border border-gray-200"
            />
          ) : (
            <div className="w-full aspect-[3/4] rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center text-sm text-gray-400 text-center p-4">
              Belum ada sampul
            </div>
          )}
          {preview && <p className="mt-2 text-xs text-gray-500 break-all">{file.name}</p>}
        </div>

        <div className="md:col-span-2">
          <button
            type="submit"
            disabled={submitting}
            className="w-full text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-3 text-center transition-colors disabled:opacity-50 cursor-pointer"
          >
            {submitting ? "Menyimpan..." : isEdit ? "Simpan Perubahan" : "Simpan Buku"}
          </button>
        </div>
      </form>
    </section>
  );
}

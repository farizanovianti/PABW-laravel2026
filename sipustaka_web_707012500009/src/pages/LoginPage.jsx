import { useState } from "react";
import { Link, useLocation, useNavigate } from "react-router-dom";
import { apiRequest } from "../api/client";
import { useAuth } from "../auth/AuthContext";
import Alert from "../components/Alert";

const inputClass =
  "bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5";

export default function LoginPage() {
  const navigate = useNavigate();
  const location = useLocation();
  const { login } = useAuth();
  const [form, setForm] = useState({ email: "", password: "" });
  const [error, setError] = useState("");
  const [submitting, setSubmitting] = useState(false);

  function handleChange(event) {
    setForm((current) => ({
      ...current,
      [event.target.name]: event.target.value,
    }));
  }

  async function handleSubmit(event) {
    event.preventDefault();
    setError("");
    setSubmitting(true);

    try {
      const data = await apiRequest("/auth/login", {
        method: "POST",
        body: JSON.stringify(form),
      });
      login(data.access_token, data.user);
      navigate(location.state?.from || "/", { replace: true });
    } catch (err) {
      setError(err.message);
    } finally {
      setSubmitting(false);
    }
  }

  return (
    <section className="max-w-md mx-auto my-10 p-6 sm:p-8 bg-white border border-gray-200 rounded-xl shadow-xs">
      <div className="text-center mb-6">
        <h1 className="text-2xl font-bold tracking-tight text-gray-900">Login ke SiPustaka</h1>
        <p className="mt-1 text-sm text-gray-500">
          Masuk untuk mengelola buku dan peminjaman Anda.
        </p>
      </div>

      {location.state?.message && !error && <Alert type="success">{location.state.message}</Alert>}
      {error && <Alert>{error}</Alert>}

      <form onSubmit={handleSubmit} className="space-y-4">
        <div>
          <label htmlFor="email" className="block mb-2 text-sm font-medium text-gray-900">
            Alamat Email
          </label>
          <input
            type="email"
            id="email"
            name="email"
            value={form.email}
            onChange={handleChange}
            placeholder="nama@email.com"
            className={inputClass}
            required
          />
        </div>
        <div>
          <label htmlFor="password" className="block mb-2 text-sm font-medium text-gray-900">
            Kata Sandi
          </label>
          <input
            type="password"
            id="password"
            name="password"
            value={form.password}
            onChange={handleChange}
            placeholder="••••••••"
            className={inputClass}
            required
          />
        </div>
        <button
          type="submit"
          disabled={submitting}
          className="w-full text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center transition-colors disabled:opacity-50 cursor-pointer"
        >
          {submitting ? "Memeriksa akun..." : "Masuk sekarang"}
        </button>
      </form>

      <p className="mt-6 text-sm text-center text-gray-500">
        Belum memiliki akun?{" "}
        <Link to="/register" className="font-medium text-primary-600 hover:underline">
          Daftar di sini
        </Link>
      </p>
    </section>
  );
}

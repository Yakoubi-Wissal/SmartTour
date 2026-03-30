"use client";

import { useState } from "react";
import { register } from "../services/api";
import { useRouter } from "next/navigation";
import Navbar from "../navbar/nav";

export default function SignupPage() {
  const [formData, setFormData] = useState({
    email: "",
    password: "",
    nom: "",
    prenom: "",
    role: "touriste", // "touriste" or "guide"
  });
  const [error, setError] = useState("");
  const router = useRouter();

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    try {
      await register(formData);
      router.push("/login");
    } catch (err) {
      setError("Erreur lors de l'inscription. L'email est peut-être déjà utilisé.");
    }
  };

  return (
    <>
      <Navbar />
      <div className="flex items-center justify-center min-h-screen bg-gray-50 py-12">
        <form onSubmit={handleSubmit} className="w-full max-w-lg p-10 bg-white rounded-2xl shadow-xl border border-gray-100">
          <h1 className="text-3xl font-extrabold text-center mb-8 text-gray-900 tracking-tight">Créer un compte</h1>

          <div className="grid grid-cols-2 gap-6 mb-6">
            <div>
              <label className="block text-sm font-semibold text-gray-700 mb-2">Prénom</label>
              <input
                type="text"
                value={formData.prenom}
                onChange={(e) => setFormData({ ...formData, prenom: e.target.value })}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:outline-none focus:bg-white bg-gray-50 transition"
                required
              />
            </div>
            <div>
              <label className="block text-sm font-semibold text-gray-700 mb-2">Nom</label>
              <input
                type="text"
                value={formData.nom}
                onChange={(e) => setFormData({ ...formData, nom: e.target.value })}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:outline-none focus:bg-white bg-gray-50 transition"
                required
              />
            </div>
          </div>

          <div className="mb-6">
            <label className="block text-sm font-semibold text-gray-700 mb-2">Email</label>
            <input
              type="email"
              value={formData.email}
              onChange={(e) => setFormData({ ...formData, email: e.target.value })}
              className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:outline-none focus:bg-white bg-gray-50 transition"
              required
            />
          </div>

          <div className="mb-6">
            <label className="block text-sm font-semibold text-gray-700 mb-2">Mot de passe</label>
            <input
              type="password"
              value={formData.password}
              onChange={(e) => setFormData({ ...formData, password: e.target.value })}
              className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:outline-none focus:bg-white bg-gray-50 transition"
              required
            />
          </div>

          <div className="mb-8">
            <label className="block text-sm font-semibold text-gray-700 mb-2">Vous êtes ?</label>
            <select
              value={formData.role}
              onChange={(e) => setFormData({ ...formData, role: e.target.value })}
              className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:outline-none focus:bg-white bg-gray-50 transition appearance-none cursor-pointer"
            >
              <option value="touriste">Touriste</option>
              <option value="guide">Guide</option>
            </select>
          </div>

          {formData.role === "guide" && (
            <div className="mb-8">
              <label className="block text-sm font-semibold text-gray-700 mb-2">Biographie (pour nos visiteurs)</label>
              <textarea
                value={(formData as any).biographie || ""}
                onChange={(e) => setFormData({ ...formData, biographie: e.target.value } as any)}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:outline-none focus:bg-white bg-gray-50 transition"
                rows={3}
                placeholder="Décrivez votre expérience..."
                required
              />
            </div>
          )}

          {error && <p className="text-red-500 text-sm mb-6 font-semibold bg-red-50 p-4 rounded-xl border border-red-100">{error}</p>}

          <button
            type="submit"
            className="w-full bg-blue-600 text-white font-extrabold py-4 rounded-xl hover:bg-blue-700 hover:shadow-lg transform active:scale-[0.98] transition-all text-lg"
          >
            S'inscrire
          </button>
        </form>
      </div>
    </>
  );
}

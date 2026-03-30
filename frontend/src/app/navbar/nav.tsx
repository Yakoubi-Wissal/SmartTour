"use client";

import Link from "next/link";
import { useAuth } from "../context/AuthContext";
import { useRouter } from "next/navigation";

export default function Navbar() {
  const { user, logoutUser } = useAuth();
  const router = useRouter();

  const handleLogout = () => {
    logoutUser();
    router.push("/");
  };

  return (
    <nav className="bg-white shadow-md border-b border-gray-100">
      <div className="container mx-auto px-6 py-4 flex justify-between items-center">
        <Link href="/" className="text-3xl font-extrabold text-blue-600 tracking-tight">
          Smart<span className="text-gray-900">Tour</span>
        </Link>
        <div className="hidden md:flex items-center space-x-8">
          <Link href="/" className="text-gray-700 hover:text-blue-600 font-semibold transition">
            Accueil
          </Link>
          <Link href="/guides" className="text-gray-700 hover:text-blue-600 font-semibold transition">
            Nos Guides
          </Link>
          <Link href="/contact" className="text-gray-700 hover:text-blue-600 font-semibold transition">
            Contact
          </Link>
        </div>
        <div className="flex items-center space-x-4">
          {user ? (
            <div className="flex items-center space-x-4">
              <span className="text-gray-700 font-medium">{user.email}</span>
              <button
                onClick={handleLogout}
                className="bg-red-50 text-red-600 px-5 py-2 rounded-lg font-bold hover:bg-red-100 transition"
              >
                Déconnexion
              </button>
            </div>
          ) : (
            <>
              <Link
                href="/login"
                className="text-gray-700 font-bold hover:text-blue-600 transition"
              >
                Connexion
              </Link>
              <Link
                href="/signup"
                className="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-blue-700 shadow-md transition"
              >
                Inscription
              </Link>
            </>
          )}
        </div>
      </div>
    </nav>
  );
}

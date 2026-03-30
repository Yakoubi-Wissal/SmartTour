"use client";

import { useEffect, useState } from "react";
import Navbar from "../navbar/nav";
import { getTouriste } from "../services/api"; // Need to add this to api.ts
import { useAuth } from "../context/AuthContext";
import Image from "next/image";

export default function ProfilePage() {
  const { user, token } = useAuth();
  const [profile, setProfile] = useState<any>(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    if (token && user?.id) {
        // Mocking for now as we don't have getTouriste fully implemented with id
        setLoading(false);
    } else {
        setLoading(false);
    }
  }, [token, user]);

  if (!token) return <div>Veuillez vous connecter.</div>;
  if (loading) return <div>Chargement...</div>;

  return (
    <>
      <Navbar />
      <div className="container mx-auto px-4 py-12">
        <div className="max-w-4xl mx-auto bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
          <div className="bg-gradient-to-r from-blue-600 to-indigo-700 h-48 relative">
            <div className="absolute -bottom-16 left-12 w-32 h-32 rounded-full border-4 border-white overflow-hidden shadow-xl bg-gray-200">
              <Image
                src={profile?.photoDeProfil || "https://api.dicebear.com/7.x/avataaars/svg?seed=Felix"}
                alt="Profile"
                fill
                className="object-cover"
              />
            </div>
          </div>
          <div className="pt-20 px-12 pb-12">
            <h1 className="text-4xl font-extrabold text-gray-900 mb-2">
              {profile?.prenom || "Utilisateur"} {profile?.nom || "SmartTour"}
            </h1>
            <p className="text-lg text-gray-500 font-medium mb-8 flex items-center">
              <svg className="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
              {user?.email}
            </p>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-8 border-t border-gray-100 pt-10">
              <div className="bg-blue-50 p-8 rounded-2xl border border-blue-100">
                <h2 className="text-2xl font-bold text-blue-900 mb-6 flex items-center">
                  <svg className="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                  Mes Réservations
                </h2>
                <ul className="space-y-4">
                  {profile?.reservations?.length > 0 ? (
                    profile.reservations.map((res: any) => (
                      <li key={res.id} className="bg-white p-5 rounded-xl shadow-sm border border-blue-200 flex justify-between items-center transform hover:scale-[1.02] transition-all cursor-pointer">
                        <span className="font-bold text-gray-800">Tour #{res.id}</span>
                        <span className="bg-green-100 text-green-700 px-4 py-1.5 rounded-full text-sm font-extrabold border border-green-200 uppercase tracking-wider">
                          Confirmé
                        </span>
                      </li>
                    ))
                  ) : (
                    <li className="text-blue-400 font-medium italic">Aucune réservation pour le moment.</li>
                  )}
                </ul>
              </div>

              <div className="bg-indigo-50 p-8 rounded-2xl border border-indigo-100">
                <h2 className="text-2xl font-bold text-indigo-900 mb-6 flex items-center">
                  <svg className="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                  Modifier mes infos
                </h2>
                <form className="space-y-6">
                  <div>
                    <label className="block text-sm font-bold text-indigo-700 mb-2 uppercase tracking-wide">Nom complet</label>
                    <input type="text" className="w-full px-5 py-3.5 rounded-xl border border-indigo-200 focus:ring-2 focus:ring-indigo-500 focus:outline-none focus:bg-white bg-white/50 transition shadow-inner" placeholder="Votre nom" />
                  </div>
                  <button className="w-full bg-indigo-600 text-white font-extrabold py-4 rounded-xl hover:bg-indigo-700 hover:shadow-lg transform active:scale-[0.98] transition-all uppercase tracking-widest text-sm">
                    Mettre à jour
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </>
  );
}

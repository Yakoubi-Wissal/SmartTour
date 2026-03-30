"use client";

import Navbar from "./navbar/nav";
import Link from "next/link";
import Image from "next/image";
import { useEffect, useState } from "react";
import { getTours } from "./services/api";

export default function Home() {
  const [tours, setTours] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    getTours()
      .then((data) => {
        console.log("Tours data:", data);
        setTours(data);
        setLoading(false);
      })
      .catch((err) => {
        console.error("Error fetching tours:", err);
        setLoading(false);
      });
  }, []);

  if (loading) {
      return (
          <div className="flex items-center justify-center min-h-screen">
              <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
          </div>
      );
  }

  return (
    <>
      <Navbar />

      <div className="container mx-auto px-4 py-12">
        <h1 className="text-5xl font-extrabold text-center mb-16 text-gray-900 tracking-tight">
          Découvrez la <span className="text-blue-600">Tunisie</span>
        </h1>

        {tours.length === 0 ? (
            <p className="text-center text-gray-500 text-xl italic">Aucun tour disponible pour le moment.</p>
        ) : (
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
              {tours.map((tour) => (
                <Link
                  key={tour.id}
                  href={`/tours/${tour.id}`}
                  className="group bg-white rounded-2xl shadow-md overflow-hidden transition-all duration-300 hover:shadow-2xl hover:-translate-y-2 border border-gray-100"
                >
                  <div className="relative aspect-[16/10] bg-gray-200">
                    <Image
                      src={tour.images?.[0] || "https://images.unsplash.com/photo-1518173946687-a4c8a9833d8e?auto=format&fit=crop&w=800&q=80"}
                      alt={tour.titre}
                      fill
                      sizes="(max-width: 768px) 100vw, (max-width: 1200px) 50vw, 33vw"
                      className="object-cover transition-transform duration-500 group-hover:scale-110"
                      onError={(e) => {
                        const target = e.target as HTMLImageElement;
                        target.src = "https://images.unsplash.com/photo-1518173946687-a4c8a9833d8e?auto=format&fit=crop&w=800&q=80";
                      }}
                    />
                    <div className="absolute top-4 right-4 bg-white/90 backdrop-blur px-4 py-1.5 rounded-full text-blue-600 font-bold shadow-sm">
                      {tour.prix} DT
                    </div>
                  </div>
                  <div className="p-8">
                    <div className="flex items-center space-x-2 text-sm text-blue-500 font-bold uppercase tracking-wider mb-3">
                        <svg className="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                          <path fillRule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clipRule="evenodd" />
                        </svg>
                        <span>{tour.ville}</span>
                    </div>
                    <h2 className="text-2xl font-bold mb-3 text-gray-800 group-hover:text-blue-600 transition-colors leading-tight">{tour.titre}</h2>
                    <p className="text-gray-500 mb-6 line-clamp-2 leading-relaxed">{tour.description}</p>
                    <div className="flex items-center justify-between pt-6 border-t border-gray-50">
                      <div className="flex items-center space-x-1">
                          <span className="text-yellow-400">
                              <svg className="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                              </svg>
                          </span>
                          <span className="text-gray-900 font-bold">{tour.noteMoyenne}</span>
                          <span className="text-gray-400 text-sm font-medium">(12 avis)</span>
                      </div>
                      <span className="text-blue-600 font-extrabold group-hover:translate-x-1 transition-transform">
                          →
                      </span>
                    </div>
                  </div>
                </Link>
              ))}
            </div>
        )}
      </div>
    </>
  );
}

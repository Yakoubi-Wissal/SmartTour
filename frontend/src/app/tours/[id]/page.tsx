"use client";

import { useEffect, useState } from "react";
import { useParams } from "next/navigation";
import Image from "next/image";
import Navbar from "../../navbar/nav";
import { getTour, bookTour } from "../../services/api";
import { useAuth } from "../../context/AuthContext";

export default function TourDetail() {
  const { id } = useParams();
  const [tour, setTour] = useState<any>(null);
  const [loading, setLoading] = useState(true);
  const { token } = useAuth();
  const [bookingStatus, setBookingStatus] = useState<string | null>(null);

  useEffect(() => {
    if (id) {
      getTour(id as string)
        .then((data) => {
          setTour(data);
          setLoading(false);
        })
        .catch((err) => {
          console.error(err);
          setLoading(false);
        });
    }
  }, [id]);

  const handleBooking = async () => {
    if (!token) {
      alert("Veuillez vous connecter pour réserver.");
      return;
    }
    try {
      await bookTour(tour.id);
      setBookingStatus("Réservation réussie !");
    } catch (err) {
      console.error(err);
      setBookingStatus("Erreur lors de la réservation.");
    }
  };

  if (loading) return <div>Chargement...</div>;
  if (!tour) return <div>Tour non trouvé.</div>;

  return (
    <>
      <Navbar />
      <div className="container mx-auto px-4 py-8">
        <div className="bg-white rounded-2xl shadow-xl overflow-hidden">
          <div className="relative h-[400px] bg-gray-200">
            <Image
              src={tour.images?.[0] || "https://images.unsplash.com/photo-1518173946687-a4c8a9833d8e?auto=format&fit=crop&w=800&q=80"}
              alt={tour.titre}
              fill
              priority
              sizes="100vw"
              className="object-cover"
              onError={(e) => {
                const target = e.target as HTMLImageElement;
                target.src = "https://images.unsplash.com/photo-1518173946687-a4c8a9833d8e?auto=format&fit=crop&w=800&q=80";
              }}
            />
          </div>
          <div className="p-8">
            <div className="flex justify-between items-start mb-6">
              <div>
                <h1 className="text-4xl font-bold text-gray-900 mb-2">{tour.titre}</h1>
                <p className="text-xl text-blue-600 font-medium">{tour.ville}</p>
              </div>
              <div className="text-right">
                <p className="text-3xl font-bold text-gray-900">{tour.prix} DT</p>
                <p className="text-gray-500">par personne</p>
              </div>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
              <div className="md:col-span-2">
                <h2 className="text-2xl font-bold mb-4">Description</h2>
                <p className="text-gray-600 leading-relaxed mb-6">{tour.description}</p>

                <h2 className="text-2xl font-bold mb-4">Avis</h2>
                {/* Reviews list would go here */}
                <p className="text-gray-500 italic">Aucun avis pour le moment.</p>
              </div>

              <div className="bg-gray-50 p-6 rounded-xl border border-gray-100">
                <h3 className="text-xl font-bold mb-4">Réserver ce tour</h3>
                <div className="mb-4">
                  <span className="text-yellow-500 font-bold">★ {tour.noteMoyenne}</span>
                  <span className="text-gray-400 ml-2">(12 avis)</span>
                </div>
                <button
                  onClick={handleBooking}
                  className="w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition"
                >
                  Réserver maintenant
                </button>
                {bookingStatus && (
                  <p className={`mt-4 text-center font-medium ${bookingStatus.includes("réussie") ? "text-green-600" : "text-red-600"}`}>
                    {bookingStatus}
                  </p>
                )}
              </div>
            </div>
          </div>
        </div>
      </div>
    </>
  );
}

"use client";

import { useEffect, useState } from "react";
import Navbar from "../navbar/nav";
import { getMessages, sendMessage } from "../services/api";
import { useAuth } from "../context/AuthContext";

export default function ChatPage() {
  const [messages, setMessages] = useState<any[]>([]);
  const [newMessage, setNewMessage] = useState("");
  const { user, token } = useAuth();
  const [loading, setLoading] = useState(true);

  const fetchMessages = async () => {
    try {
      const data = await getMessages();
      setMessages(data);
      setLoading(false);
    } catch (err) {
      console.error(err);
      setLoading(false);
    }
  };

  useEffect(() => {
    if (token) {
      fetchMessages();
      const interval = setInterval(fetchMessages, 5000); // Polling every 5 seconds
      return () => clearInterval(interval);
    } else {
      setLoading(false);
    }
  }, [token]);

  const handleSend = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!newMessage.trim()) return;
    try {
      // Mock receiver ID (1 corresponds to guide in fixtures)
      await sendMessage(1, newMessage);
      setNewMessage("");
      fetchMessages();
    } catch (err) {
      console.error(err);
    }
  };

  if (!token) return <div>Veuillez vous connecter pour voir vos messages.</div>;
  if (loading) return <div>Chargement...</div>;

  return (
    <>
      <Navbar />
      <div className="container mx-auto px-4 py-12">
        <div className="max-w-4xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden flex flex-col h-[700px] border border-gray-100">
          <div className="bg-blue-600 p-6 flex items-center justify-between">
            <h1 className="text-2xl font-extrabold text-white tracking-tight">Messagerie</h1>
            <div className="flex items-center text-blue-100 font-medium space-x-2">
              <span className="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
              <span>En ligne</span>
            </div>
          </div>
          <div className="flex-1 overflow-y-auto p-8 space-y-6 bg-gray-50/50">
            {messages.length === 0 ? (
              <div className="flex flex-col items-center justify-center h-full text-gray-400 space-y-4">
                <svg className="w-16 h-16 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                </svg>
                <p className="text-lg font-medium">Aucun message pour le moment.</p>
              </div>
            ) : (
              messages.map((msg, idx) => (
                <div
                  key={msg.id || idx}
                  className={`flex ${msg.utilisateur1?.email === user?.email ? "justify-end" : "justify-start"}`}
                >
                  <div
                    className={`max-w-md p-5 rounded-2xl shadow-sm border ${
                      msg.utilisateur1?.email === user?.email
                        ? "bg-blue-600 text-white rounded-br-none border-blue-500"
                        : "bg-white text-gray-800 rounded-bl-none border-gray-200"
                    }`}
                  >
                    <p className="text-sm font-semibold mb-1 opacity-70">
                      {msg.utilisateur1?.nom || (msg.utilisateur1?.email === user?.email ? "Vous" : "Guide")}
                    </p>
                    <p className="text-lg leading-relaxed">{msg.contenu}</p>
                    <p className={`text-[10px] mt-2 font-medium ${msg.utilisateur1?.email === user?.email ? "text-blue-200" : "text-gray-400"}`}>
                      {new Date(msg.date_envoi || msg.dateEnvoi).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}
                    </p>
                  </div>
                </div>
              ))
            )}
          </div>
          <form onSubmit={handleSend} className="p-6 bg-white border-t border-gray-100 flex items-center space-x-4">
            <input
              type="text"
              value={newMessage}
              onChange={(e) => setNewMessage(e.target.value)}
              className="flex-1 px-6 py-4 rounded-full border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:outline-none focus:bg-white transition text-lg"
              placeholder="Écrivez un message..."
            />
            <button
              type="submit"
              className="bg-blue-600 text-white p-4 rounded-full hover:bg-blue-700 hover:shadow-lg transform active:scale-95 transition-all"
            >
              <svg className="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
              </svg>
            </button>
          </form>
        </div>
      </div>
    </>
  );
}

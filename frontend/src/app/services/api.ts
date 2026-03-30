import api from "./api_client";

export const login = async (data: any) => {
  const response = await api.post("/login_check", data);
  if (response.data.token) {
    localStorage.setItem("token", response.data.token);
  }
  return response.data;
};

export const logout = () => {
  localStorage.removeItem("token");
};

export const register = async (data: any) => {
  const endpoint = data.role === "guide" ? "/guides" : "/touristes";
  const { role, ...payload } = data;
  const response = await api.post(endpoint, payload);
  return response.data;
};

export const getTours = async () => {
  const response = await api.get("/tours");
  return response.data["hydra:member"] || response.data["member"] || response.data;
};

export const getTour = async (id: string | number) => {
  const response = await api.get(`/tours/${id}`);
  return response.data;
};

export const bookTour = async (tourId: number) => {
  const response = await api.post("/reservations", {
    tour: `/api/tours/${tourId}`,
    dateReservation: new Date().toISOString(),
    statu: "En attente"
  });
  return response.data;
};

export const getMessages = async () => {
  const response = await api.get("/messages");
  return response.data["hydra:member"] || response.data;
};

export const sendMessage = async (receiverId: number, content: string) => {
  const response = await api.post("/messages", {
    contenu: content,
    dateEnvoi: new Date().toISOString(),
    utilisateur2: `/api/utilisateurs/${receiverId}`
  });
  return response.data;
};

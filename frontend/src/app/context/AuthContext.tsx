"use client";

import React, { createContext, useContext, useState, useEffect } from 'react';

const AuthContext = createContext<any>(null);

function parseJwt(token: string) {
    try {
        return JSON.parse(atob(token.split('.')[1]));
    } catch (e) {
        return null;
    }
}

export const AuthProvider = ({ children }: { children: React.ReactNode }) => {
  const [user, setUser] = useState<any>(null);
  const [token, setToken] = useState<string | null>(null);

  useEffect(() => {
    const savedToken = localStorage.getItem('token');
    if (savedToken) {
      setToken(savedToken);
      const decoded = parseJwt(savedToken);
      if (decoded) {
        setUser({ email: decoded.username || decoded.email, roles: decoded.roles });
      }
    }
  }, []);

  const loginUser = (newToken: string) => {
    setToken(newToken);
    const decoded = parseJwt(newToken);
    if (decoded) {
        setUser({ email: decoded.username || decoded.email, roles: decoded.roles });
    }
    localStorage.setItem('token', newToken);
  };

  const logoutUser = () => {
    setToken(null);
    setUser(null);
    localStorage.removeItem('token');
  };

  return (
    <AuthContext.Provider value={{ user, token, loginUser, logoutUser }}>
      {children}
    </AuthContext.Provider>
  );
};

export const useAuth = () => useContext(AuthContext);

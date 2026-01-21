import axios from 'axios';

const API_BASE = import.meta.env.VITE_API_BASE || 'http://127.0.0.1:8000/api';

const instance = axios.create({
  baseURL: API_BASE,
  headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
  },
});

export function setAuthToken(token) {
  if (token) {
    instance.defaults.headers.common['Authorization'] = `Bearer ${token}`;
    localStorage.setItem('api_token', token);
  } else {
    delete instance.defaults.headers.common['Authorization'];
    localStorage.removeItem('api_token');
  }
}

export function loadTokenFromStorage() {
  const token = localStorage.getItem('api_token');
  if (token) {
    setAuthToken(token);
    return token;
  }
  return null;
}

export default instance;
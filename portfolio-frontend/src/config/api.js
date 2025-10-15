// API Configuration
const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api';

export const API_ENDPOINTS = {
  PROJECTS: `${API_BASE_URL}/projects`,
  SKILLS: `${API_BASE_URL}/skills`,
  CONTACT: `${API_BASE_URL}/contact`,
};

export default API_BASE_URL;

import axios from 'axios';

// Axios dùng chung để gọi API backend Laravel
const api = axios.create({
    baseURL: import.meta.env.VITE_API_URL,
    headers: {
        Accept: 'application/json',
    },
});

export default api;

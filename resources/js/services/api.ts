import axios from 'axios';

// Read CSRF token from meta tag in your <head>
const csrfToken = document
  .querySelector('meta[name="csrf-token"]')
  ?.getAttribute('content');

const api = axios.create({
  baseURL: 'https://globaltradeu.com/api', // Laravel API
  headers: {
    'Content-Type': 'application/json',
    'X-CSRF-TOKEN': csrfToken ?? '', // Attach CSRF
    'X-Requested-With': 'XMLHttpRequest', // Laravel expects this
  },
});

export default api;
